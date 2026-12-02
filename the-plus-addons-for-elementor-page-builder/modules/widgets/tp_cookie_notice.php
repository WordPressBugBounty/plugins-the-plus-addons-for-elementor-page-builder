<?php
/**
 * Widget Name: Cookie Notice
 * Description: Design-first cookie notice banner (bar, box or modal) with Accept/Decline and a re-open button.
 * Author: Theplus
 * Author URI: https://posimyth.com
 *
 * @package ThePlus
 */

namespace TheplusAddons\Widgets;

use TheplusAddons\Widgets\Base\Plus_Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class ThePlus_Cookie_Notice
 *
 * A notice banner only. It does not scan cookies, block scripts by itself or
 * make a site compliant with any law. It stores the visitor's choice in a
 * first-party cookie and exposes it to other scripts.
 *
 * @since 6.6.2
 */
class ThePlus_Cookie_Notice extends Plus_Widget_Base {

	/**
	 * Get Widget Name.
	 *
	 * @since 6.6.2
	 */
	public function get_name() {
		return 'tp-cookie-notice';
	}

	/**
	 * Get Widget Title.
	 *
	 * @since 6.6.2
	 */
	public function get_title() {
		return esc_html__( 'Cookie Notice', 'tpebl' );
	}

	/**
	 * Get Widget Icon.
	 *
	 * @since 6.6.2
	 */
	public function get_icon() {
		return 'theplus-i-shield tpae-editor-logo';
	}

	/**
	 * Get Widget categories.
	 *
	 * @since 6.6.2
	 */
	public function get_categories() {
		return array( 'plus-essential' );
	}

	/**
	 * Get Widget keywords.
	 *
	 * @since 6.6.2
	 */
	public function get_keywords() {
		return array( 'Tp Cookie Notice', 'Cookie', 'Cookies', 'Cookie Banner', 'Cookie Bar', 'Cookie Consent', 'Consent', 'Privacy', 'GDPR', 'CCPA', 'Notice', 'Privacy Notice', 'Accept Cookies' );
	}

	/**
	 * It is use for widget add in catch or not.
	 *
	 * The banner depends on the visitor's cookie, so it must not be cached as static output.
	 *
	 * @since 6.6.2
	 */
	public function is_dynamic_content(): bool {
		return true;
	}

	/**
	 * Register controls.
	 *
	 * @since 6.6.2
	 */
	protected function register_controls() {

		/* ---------------------------------------------------------------- Content */
		$this->start_controls_section(
			'tp_cn_content_section',
			array(
				'label' => esc_html__( 'Content', 'tpebl' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'tpebl' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bar-bottom',
				'options' => array(
					'bar-bottom' => esc_html__( 'Bar - Bottom', 'tpebl' ),
					'bar-top'    => esc_html__( 'Bar - Top', 'tpebl' ),
					'box-left'   => esc_html__( 'Box - Bottom Left', 'tpebl' ),
					'box-right'  => esc_html__( 'Box - Bottom Right', 'tpebl' ),
					'modal'      => esc_html__( 'Modal - Centered', 'tpebl' ),
				),
			)
		);
		$this->add_control(
			'mode',
			array(
				'label'       => esc_html__( 'Mode', 'tpebl' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'notify',
				'options'     => array(
					'notify' => esc_html__( 'Notify (Accept only)', 'tpebl' ),
					'optin'  => esc_html__( 'Opt-in (Accept / Decline)', 'tpebl' ),
				),
				'description' => esc_html__( 'Notify shows one Accept button. Opt-in adds a Decline button so visitors can refuse.', 'tpebl' ),
			)
		);
		$this->add_control(
			'show_title',
			array(
				'label'     => esc_html__( 'Title', 'tpebl' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => esc_html__( 'Show', 'tpebl' ),
				'label_off' => esc_html__( 'Hide', 'tpebl' ),
				'default'   => 'yes',
				'separator' => 'before',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'     => esc_html__( 'Title Text', 'tpebl' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'We use cookies', 'tpebl' ),
				'condition' => array(
					'show_title' => 'yes',
				),
				'ai'        => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'message',
			array(
				'label'   => esc_html__( 'Message', 'tpebl' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'We use cookies to improve your experience on this site. You can accept or manage your choice at any time.', 'tpebl' ),
			)
		);
		$this->add_control(
			'show_policy',
			array(
				'label'     => esc_html__( 'Policy Link', 'tpebl' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => esc_html__( 'Show', 'tpebl' ),
				'label_off' => esc_html__( 'Hide', 'tpebl' ),
				'default'   => 'yes',
				'separator' => 'before',
			)
		);
		$this->add_control(
			'policy_text',
			array(
				'label'     => esc_html__( 'Policy Link Text', 'tpebl' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Cookie Policy', 'tpebl' ),
				'condition' => array(
					'show_policy' => 'yes',
				),
				'ai'        => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'policy_link',
			array(
				'label'     => esc_html__( 'Policy Link URL', 'tpebl' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => array(
					'active' => true,
				),
				'default'   => array(
					'url' => '',
				),
				'condition' => array(
					'show_policy' => 'yes',
				),
			)
		);
		$this->add_control(
			'accept_text',
			array(
				'label'     => esc_html__( 'Accept Button Text', 'tpebl' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Accept', 'tpebl' ),
				'separator' => 'before',
				'ai'        => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'decline_text',
			array(
				'label'     => esc_html__( 'Decline Button Text', 'tpebl' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Decline', 'tpebl' ),
				'condition' => array(
					'mode' => 'optin',
				),
				'ai'        => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'compliance_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'This widget shows a notice and remembers the visitor\'s choice. It does not scan cookies, block scripts on its own or guarantee legal compliance. Check the rules that apply to your site.', 'tpebl' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				'separator'       => 'before',
			)
		);
		$this->end_controls_section();

		/* --------------------------------------------------------------- Behavior */
		$this->start_controls_section(
			'tp_cn_behavior_section',
			array(
				'label' => esc_html__( 'Behavior', 'tpebl' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'cookie_name',
			array(
				'label'       => esc_html__( 'Cookie Name', 'tpebl' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'tp_cookie_consent',
				'description' => esc_html__( 'Letters, numbers, dash and underscore only. The name always starts with "tp_".', 'tpebl' ),
				'ai'          => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'expire_days',
			array(
				'label'       => esc_html__( 'Remember Choice (Days)', 'tpebl' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 730,
				'step'        => 1,
				'default'     => 180,
				'description' => esc_html__( '0 keeps the choice for the browser session only.', 'tpebl' ),
			)
		);
		$this->add_control(
			'delay',
			array(
				'label'   => esc_html__( 'Show After (Seconds)', 'tpebl' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 60,
				'step'    => 1,
				'default' => 0,
			)
		);
		$this->add_control(
			'scroll_accept',
			array(
				'label'       => esc_html__( 'Accept On Scroll', 'tpebl' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Yes', 'tpebl' ),
				'label_off'   => esc_html__( 'No', 'tpebl' ),
				'default'     => 'no',
				'description' => esc_html__( 'Counts scrolling as acceptance. Many privacy rules do not accept this as consent, so leave it off unless you are sure it fits your case.', 'tpebl' ),
				'condition'   => array(
					'mode'    => 'notify',
					'layout!' => 'modal',
				),
			)
		);
		$this->add_control(
			'scroll_distance',
			array(
				'label'      => esc_html__( 'Scroll Distance (%)', 'tpebl' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min' => 5,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 30,
				),
				'condition'  => array(
					'mode'          => 'notify',
					'layout!'       => 'modal',
					'scroll_accept' => 'yes',
				),
			)
		);
		$this->add_control(
			'show_reopen',
			array(
				'label'     => esc_html__( 'Re-open Button', 'tpebl' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => esc_html__( 'Show', 'tpebl' ),
				'label_off' => esc_html__( 'Hide', 'tpebl' ),
				'default'   => 'yes',
				'separator' => 'before',
			)
		);
		$this->add_control(
			'reopen_text',
			array(
				'label'     => esc_html__( 'Re-open Button Text', 'tpebl' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Cookie settings', 'tpebl' ),
				'condition' => array(
					'show_reopen' => 'yes',
				),
				'ai'        => array(
					'active' => false,
				),
			)
		);
		$this->add_control(
			'reopen_position',
			array(
				'label'     => esc_html__( 'Re-open Button Position', 'tpebl' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => array(
					'left'  => esc_html__( 'Bottom Left', 'tpebl' ),
					'right' => esc_html__( 'Bottom Right', 'tpebl' ),
				),
				'condition' => array(
					'show_reopen' => 'yes',
				),
			)
		);
		$this->add_control(
			'entrance_animation',
			array(
				'label'     => esc_html__( 'Entrance Animation', 'tpebl' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'slide',
				'options'   => array(
					'none'  => esc_html__( 'None', 'tpebl' ),
					'fade'  => esc_html__( 'Fade', 'tpebl' ),
					'slide' => esc_html__( 'Slide', 'tpebl' ),
				),
				'separator' => 'before',
			)
		);
		$this->add_control(
			'backend_preview',
			array(
				'label'       => esc_html__( 'Show In Editor', 'tpebl' ),
				'type'        => Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Show', 'tpebl' ),
				'label_off'   => esc_html__( 'Hide', 'tpebl' ),
				'default'     => 'yes',
				'description' => esc_html__( 'Shows the banner inline in the editor so it never covers the page. Visitors always see the fixed banner.', 'tpebl' ),
			)
		);
		$this->end_controls_section();

		/* ------------------------------------------------------------ Style: Box */
		$this->start_controls_section(
			'tp_cn_box_style',
			array(
				'label' => esc_html__( 'Banner', 'tpebl' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'box_width',
			array(
				'label'      => esc_html__( 'Width', 'tpebl' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array(
						'min' => 240,
						'max' => 1400,
					),
					'%'  => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-box' => 'width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'layout!' => array( 'bar-bottom', 'bar-top' ),
				),
			)
		);
		$this->add_responsive_control(
			'box_padding',
			array(
				'label'      => esc_html__( 'Padding', 'tpebl' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'box_offset',
			array(
				'label'      => esc_html__( 'Offset From Edge', 'tpebl' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-layout-box-left .tp-cn-box, {{WRAPPER}} .tp-cn-layout-box-right .tp-cn-box' => 'margin: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .tp-cn-layout-bar-bottom .tp-cn-box, {{WRAPPER}} .tp-cn-layout-bar-top .tp-cn-box' => 'margin: 0 auto;',
				),
				'condition'  => array(
					'layout!' => array( 'bar-bottom', 'bar-top', 'modal' ),
				),
			)
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'box_bg',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .tp-cn-box',
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .tp-cn-box',
			)
		);
		$this->add_responsive_control(
			'box_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'tpebl' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .tp-cn-box',
			)
		);
		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.55)',
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-overlay' => 'background: {{VALUE}};',
				),
				'condition' => array(
					'layout' => 'modal',
				),
			)
		);
		$this->add_control(
			'z_index',
			array(
				'label'     => esc_html__( 'Z-Index', 'tpebl' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 2147483647,
				'default'   => 99999,
				'selectors' => array(
					'{{WRAPPER}} .tp-cookie-notice:not(.tp-cn-editor), {{WRAPPER}} .tp-cn-reopen' => 'z-index: {{VALUE}};',
				),
			)
		);
		$this->end_controls_section();

		/* ---------------------------------------------------------- Style: Text */
		$this->start_controls_section(
			'tp_cn_text_style',
			array(
				'label' => esc_html__( 'Text', 'tpebl' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'title_heading',
			array(
				'label' => esc_html__( 'Title', 'tpebl' ),
				'type'  => Controls_Manager::HEADING,
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typo',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector' => '{{WRAPPER}} .tp-cn-title',
			)
		);
		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-title' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'message_heading',
			array(
				'label'     => esc_html__( 'Message', 'tpebl' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'message_typo',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .tp-cn-message',
			)
		);
		$this->add_control(
			'message_color',
			array(
				'label'     => esc_html__( 'Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-message' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-message a, {{WRAPPER}} .tp-cn-policy' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'link_hover_color',
			array(
				'label'     => esc_html__( 'Link Hover Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-message a:hover, {{WRAPPER}} .tp-cn-policy:hover' => 'color: {{VALUE}};',
				),
			)
		);
		$this->end_controls_section();

		/* -------------------------------------------------------- Style: Buttons */
		$this->start_controls_section(
			'tp_cn_button_style',
			array(
				'label' => esc_html__( 'Buttons', 'tpebl' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'btn_typo',
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				),
				'selector' => '{{WRAPPER}} .tp-cn-btn, {{WRAPPER}} .tp-cn-reopen',
			)
		);
		$this->add_responsive_control(
			'btn_padding',
			array(
				'label'      => esc_html__( 'Padding', 'tpebl' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-btn, {{WRAPPER}} .tp-cn-reopen' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'tpebl' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tp-cn-btn, {{WRAPPER}} .tp-cn-reopen' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'accept_tabs' );
		$this->start_controls_tab(
			'accept_normal',
			array(
				'label' => esc_html__( 'Accept', 'tpebl' ),
			)
		);
		$this->add_control(
			'accept_color',
			array(
				'label'     => esc_html__( 'Text Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-accept' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'accept_bg',
			array(
				'label'     => esc_html__( 'Background', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-accept' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'accept_color_h',
			array(
				'label'     => esc_html__( 'Hover Text Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-accept:hover, {{WRAPPER}} .tp-cn-accept:focus' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'accept_bg_h',
			array(
				'label'     => esc_html__( 'Hover Background', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-accept:hover, {{WRAPPER}} .tp-cn-accept:focus' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'decline_normal',
			array(
				'label' => esc_html__( 'Decline', 'tpebl' ),
			)
		);
		$this->add_control(
			'decline_color',
			array(
				'label'     => esc_html__( 'Text Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-decline' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'decline_bg',
			array(
				'label'     => esc_html__( 'Background', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-decline' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'decline_color_h',
			array(
				'label'     => esc_html__( 'Hover Text Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-decline:hover, {{WRAPPER}} .tp-cn-decline:focus' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'decline_bg_h',
			array(
				'label'     => esc_html__( 'Hover Background', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-decline:hover, {{WRAPPER}} .tp-cn-decline:focus' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'reopen_normal',
			array(
				'label' => esc_html__( 'Re-open', 'tpebl' ),
			)
		);
		$this->add_control(
			'reopen_color',
			array(
				'label'     => esc_html__( 'Text Color', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-reopen' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'reopen_bg',
			array(
				'label'     => esc_html__( 'Background', 'tpebl' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tp-cn-reopen' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
	}

	/**
	 * Filter callback for wp_get_consent_type: declare opt-in unless another plugin already did.
	 *
	 * @since 6.6.2
	 *
	 * @param string $type Consent type declared so far.
	 * @return string
	 */
	public static function declare_consent_type( $type ) {
		return '' === (string) $type ? 'optin' : $type;
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * @since 6.6.2
	 */
	protected function render() {

		$settings = $this->get_settings_for_display();
		$id       = $this->get_id();

		$is_editor = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode();

		if ( $is_editor && 'yes' !== $settings['backend_preview'] ) {
			echo '<div class="tp-cn-editor-note">' . esc_html__( 'Cookie Notice is hidden in the editor. Turn on "Show In Editor" in the Behavior section to preview it.', 'tpebl' ) . '</div>';
			return;
		}

		$allowed_layouts = array( 'bar-bottom', 'bar-top', 'box-left', 'box-right', 'modal' );
		$layout          = in_array( $settings['layout'], $allowed_layouts, true ) ? $settings['layout'] : 'bar-bottom';
		$mode            = ( 'optin' === $settings['mode'] ) ? 'optin' : 'notify';
		$animation       = in_array( $settings['entrance_animation'], array( 'none', 'fade', 'slide' ), true ) ? $settings['entrance_animation'] : 'slide';
		$cookie_name     = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $settings['cookie_name'] );
		$cookie_name     = '' !== $cookie_name ? $cookie_name : 'tp_cookie_consent';
		// Always namespace the cookie so the visitor's choice can never overwrite a WordPress, WooCommerce or session cookie.
		$cookie_name     = 0 === strpos( $cookie_name, 'tp_' ) ? $cookie_name : 'tp_' . $cookie_name;
		$is_modal       = ( 'modal' === $layout );

		/*
		 * WP Consent API: in opt-in mode this banner is the consent manager, so declare the type
		 * for PHP checks that run after this widget (for example footer scripts). The browser side
		 * is declared by the widget script. Another consent plugin's choice is never overridden.
		 */
		if ( ! $is_editor && 'optin' === $mode && ! has_filter( 'wp_get_consent_type', array( __CLASS__, 'declare_consent_type' ) ) ) {
			add_filter( 'wp_get_consent_type', array( __CLASS__, 'declare_consent_type' ) );
		}

		$config = array(
			'cookie'     => $cookie_name,
			'days'       => max( 0, min( 730, (int) $settings['expire_days'] ) ),
			'delay'      => max( 0, min( 60, (int) $settings['delay'] ) ),
			'mode'       => $mode,
			'layout'     => $layout,
			'scroll'     => ( 'notify' === $mode && 'modal' !== $layout && 'yes' === $settings['scroll_accept'] ) ? 'yes' : 'no',
			'scrollDist' => ! empty( $settings['scroll_distance']['size'] ) ? max( 5, min( 100, (int) $settings['scroll_distance']['size'] ) ) : 30,
		);

		$classes = array(
			'tp-cookie-notice',
			'tp-cn-layout-' . $layout,
			'tp-cn-anim-' . $animation,
			'tp-cn-mode-' . $mode,
		);
		if ( $is_editor ) {
			$classes[] = 'tp-cn-editor';
		}

		$title_id = 'tp-cn-title-' . $id;
		$msg_id   = 'tp-cn-msg-' . $id;
		$show_ttl = ( 'yes' === $settings['show_title'] && '' !== trim( (string) $settings['title'] ) );

		$policy_attr = '';
		if ( 'yes' === $settings['show_policy'] && ! empty( $settings['policy_link']['url'] ) ) {
			$this->add_link_attributes( 'tp_cn_policy', $settings['policy_link'] );
			$this->add_render_attribute( 'tp_cn_policy', 'class', 'tp-cn-policy' );

			if ( ! empty( $settings['policy_link']['is_external'] ) ) {
				$this->add_render_attribute( 'tp_cn_policy', 'rel', 'noopener' );
			}
			$policy_attr = $this->get_render_attribute_string( 'tp_cn_policy' );
		}

		$wrap_attrs = array(
			'class'      => $classes,
			'data-tp-cn' => wp_json_encode( $config ),
			'role'       => 'region',
			'aria-label' => __( 'Cookie notice', 'tpebl' ),
		);
		if ( ! $is_editor ) {
			$wrap_attrs['hidden'] = 'hidden';
		}
		$this->add_render_attribute( 'tp_cn_wrap', $wrap_attrs );

		$dialog_attr = ' class="tp-cn-box" tabindex="-1"';
		if ( $is_modal ) {
			$dialog_attr .= ' role="dialog" aria-modal="true"';
		}
		$dialog_attr .= $show_ttl ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ' aria-label="' . esc_attr__( 'Cookie notice', 'tpebl' ) . '"';
		$dialog_attr .= ' aria-describedby="' . esc_attr( $msg_id ) . '"';
		?>
		<div <?php echo $this->get_render_attribute_string( 'tp_cn_wrap' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $is_modal ) { ?>
				<div class="tp-cn-overlay" aria-hidden="true"></div>
			<?php } ?>
			<div<?php echo $dialog_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="tp-cn-text">
					<?php if ( $show_ttl ) { ?>
						<div class="tp-cn-title" id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $settings['title'] ); ?></div>
					<?php } ?>
					<div class="tp-cn-message" id="<?php echo esc_attr( $msg_id ); ?>">
						<?php echo wp_kses_post( $settings['message'] ); ?>
						<?php if ( '' !== $policy_attr ) { ?>
							<a <?php echo $policy_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $settings['policy_text'] ); ?></a>
						<?php } ?>
					</div>
				</div>
				<div class="tp-cn-actions">
					<?php if ( 'optin' === $mode ) { ?>
						<button type="button" class="tp-cn-btn tp-cn-decline" data-tp-cn-action="decline"><?php echo esc_html( $settings['decline_text'] ); ?></button>
					<?php } ?>
					<button type="button" class="tp-cn-btn tp-cn-accept" data-tp-cn-action="accept"><?php echo esc_html( $settings['accept_text'] ); ?></button>
				</div>
			</div>
		</div>
		<?php if ( 'yes' === $settings['show_reopen'] ) { ?>
			<button type="button" class="tp-cn-reopen tp-cn-reopen-<?php echo esc_attr( 'right' === $settings['reopen_position'] ? 'right' : 'left' ); ?>" data-tp-cn-action="reopen" hidden><?php echo esc_html( $settings['reopen_text'] ); ?></button>
		<?php } ?>
		<?php
	}
}
