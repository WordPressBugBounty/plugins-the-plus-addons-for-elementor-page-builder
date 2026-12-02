<?php
declare(strict_types=1);
if (!defined('ABSPATH')) { exit; }

wp_register_ability('tpae/tpae-cookie-notice', [
    'label' => __('Cookie Notice', 'tpebl'),
    'description' => __('Adds the The Plus "Cookie Notice" widget (tp-cookie-notice) to an Elementor container. A first-party consent banner (bar, corner box or modal) with Notify or Opt-in mode. It stores the visitor choice in a cookie and exposes it to scripts; it is not a legal compliance guarantee.', 'tpebl'),
    'category' => 'tpae',
    'input_schema' => ['type' => 'object', 'properties' => [
        'post_id' => ['type' => 'integer', 'description' => 'Elementor page/post ID'],
        'parent_id' => ['type' => 'string', 'description' => 'Target Elementor container ID'],
        'position' => ['type' => 'integer', 'description' => 'Insert position. Use -1 to append.', 'default' => -1],
        'layout' => ['type' => 'string', 'enum' => ['bar-bottom', 'bar-top', 'box-left', 'box-right', 'modal'], 'description' => 'Banner layout'],
        'mode' => ['type' => 'string', 'enum' => ['notify', 'optin'], 'description' => 'Notify = informational with one Accept button. Opt-in = Accept and Decline buttons.'],
        'title' => ['type' => 'string', 'description' => 'Banner heading text'],
        'message' => ['type' => 'string', 'description' => 'Banner message (HTML allowed)'],
        'accept_text' => ['type' => 'string', 'description' => 'Accept button label'],
        'decline_text' => ['type' => 'string', 'description' => 'Decline button label (Opt-in mode only)'],
        'cookie_name' => ['type' => 'string', 'description' => 'Name of the first-party cookie that stores the choice (always prefixed with tp_)'],
        'expire_days' => ['type' => 'integer', 'description' => 'Days before the choice expires. 0 = session cookie.'],
        'settings' => ['type' => 'object', 'description' => 'Raw Elementor/The Plus control settings to merge into the widget at creation time. Use control keys from sprout/get-theplus-widget-schema.'],
        ],
        'required' => ['post_id', 'parent_id'], 'additionalProperties' => false],
    'output_schema' => ['type' => 'object', 'properties' => ['element_id' => ['type' => 'string'], 'widget_type' => ['type' => 'string'], 'post_id' => ['type' => 'integer']]],
    'execute_callback' => 'tpae_mcp_add_theplus_cookie_notice_ability',
    'permission_callback' => 'tpae_mcp_add_theplus_cookie_notice_permission',
    'meta' => ['show_in_rest' => true, 'mcp' => ['public' => true, 'type' => 'tool']],
]);

function tpae_mcp_add_theplus_cookie_notice_permission(?array $input = null): bool {
    if (!current_user_can('edit_posts')) { return false; }
    $post_id = absint($input['post_id'] ?? 0);
    if ($post_id > 0 && !current_user_can('edit_post', $post_id)) { return false; }
    return true;
}

function tpae_mcp_add_theplus_cookie_notice_ability(array $input) {
    if (!tpae_mcp_has_elementor()) { return new WP_Error('elementor_missing', __('Elementor must be active.', 'tpebl')); }
    $widget_type = 'tp-cookie-notice';
    if (!tpae_mcp_has_registered_widget($widget_type)) { return new WP_Error('widget_missing', __('The Plus Cookie Notice widget is not registered.', 'tpebl')); }
    $post_id = absint($input['post_id'] ?? 0);
    $parent_id = sanitize_text_field((string)($input['parent_id'] ?? ''));
    $position = intval($input['position'] ?? -1);
    if ($post_id <= 0 || $parent_id === '') { return new WP_Error('missing_params', __('post_id and parent_id are required.', 'tpebl')); }
    $post = get_post($post_id);
    if (!$post instanceof WP_Post) { return new WP_Error('invalid_post', __('Target post was not found.', 'tpebl')); }
    $page_data = tpae_mcp_get_elementor_page_data($post_id);
    if (is_wp_error($page_data)) { return $page_data; }
    $settings = [];
    if (!empty($input['layout'])) { $settings['layout'] = sanitize_key((string)$input['layout']); }
    if (!empty($input['mode'])) { $settings['mode'] = sanitize_key((string)$input['mode']); }
    if (!empty($input['title'])) { $settings['title'] = sanitize_text_field((string)$input['title']); }
    if (!empty($input['message'])) { $settings['message'] = wp_kses_post((string)$input['message']); }
    if (!empty($input['accept_text'])) { $settings['accept_text'] = sanitize_text_field((string)$input['accept_text']); }
    if (!empty($input['decline_text'])) { $settings['decline_text'] = sanitize_text_field((string)$input['decline_text']); }
    if (!empty($input['cookie_name'])) {
        $cookie_name = sanitize_key((string)$input['cookie_name']);
        // The widget always namespaces the cookie with tp_, so store the name it will really use.
        $settings['cookie_name'] = 0 === strpos($cookie_name, 'tp_') ? $cookie_name : 'tp_' . $cookie_name;
    }
    if (isset($input['expire_days'])) { $settings['expire_days'] = max(0, intval($input['expire_days'])); }
    $settings = tpae_mcp_merge_widget_settings($settings, $input['settings'] ?? []);

    $widget = ['id' => tpae_mcp_generate_elementor_element_id(), 'elType' => 'widget', 'widgetType' => $widget_type, 'isInner' => false, 'settings' => $settings, 'elements' => []];
    if (!tpae_mcp_insert_elementor_element($page_data, $parent_id, $widget, $position)) { return new WP_Error('parent_not_found', __('Parent container not found.', 'tpebl')); }
    $save_result = tpae_mcp_save_elementor_page_data($post_id, $page_data);
    if (is_wp_error($save_result)) { return $save_result; }
    return ['element_id' => $widget['id'], 'widget_type' => $widget_type, 'post_id' => $post_id];
}
