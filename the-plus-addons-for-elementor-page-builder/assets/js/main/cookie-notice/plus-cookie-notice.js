/* The Plus Addons - Cookie Notice */
(function ($) {
	'use strict';

	var EVENT_NAME = 'tp:cookie-consent';
	var FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])';

	/*
	 * Public state other scripts can read:
	 *   window.tpCookieConsent.status    -> 'accepted' | 'declined' | null
	 *   window.tpCookieConsent.timestamp -> ms since epoch of the choice, or null
	 * Listen for changes with:
	 *   document.addEventListener('tp:cookie-consent', function (e) { e.detail.status });
	 */
	window.tpCookieConsent = window.tpCookieConsent || { status: null, timestamp: null };

	/*
	 * For scripts that load after the page-load announcement (lazy loaders, tag managers):
	 *   window.tpCookieConsent.on(function (detail) { detail.status });
	 * The callback runs at once if a choice is already known, and again on every later change.
	 */
	window.tpCookieConsent.on = function (callback) {
		if (typeof callback !== 'function') {
			return;
		}
		if (window.tpCookieConsent.status) {
			callback({ status: window.tpCookieConsent.status, timestamp: window.tpCookieConsent.timestamp });
		}
		document.addEventListener(EVENT_NAME, function (e) {
			callback(e.detail);
		});
	};

	function readCookie(name) {
		var parts = document.cookie ? document.cookie.split('; ') : [];
		for (var i = 0; i < parts.length; i++) {
			var idx = parts[i].indexOf('=');
			if (idx > -1 && parts[i].substring(0, idx) === name) {
				return decodeURIComponent(parts[i].substring(idx + 1));
			}
		}
		return null;
	}

	function writeCookie(name, value, days) {
		var cookie = name + '=' + encodeURIComponent(value) + '; path=/; SameSite=Lax';
		if (days > 0) {
			cookie += '; max-age=' + Math.round(days * 86400);
		}
		if (window.location.protocol === 'https:') {
			cookie += '; Secure';
		}
		document.cookie = cookie;
	}

	function parseStored(raw) {
		// Stored as "<status>|<timestamp>".
		if (!raw) {
			return null;
		}
		var bits = raw.split('|');
		if (bits[0] !== 'accepted' && bits[0] !== 'declined') {
			return null;
		}
		return { status: bits[0], timestamp: parseInt(bits[1], 10) || null };
	}

	/*
	 * Site owners gate their own scripts with:
	 *   <script type="text/plain" data-tp-consent="accepted" src="..."></script>
	 * They are switched on once the visitor accepts.
	 */
	function activateScripts() {
		var nodes = document.querySelectorAll('script[type="text/plain"][data-tp-consent="accepted"]');
		Array.prototype.forEach.call(nodes, function (node) {
			if (node.getAttribute('data-tp-consent-done')) {
				return;
			}
			node.setAttribute('data-tp-consent-done', '1');
			var s = document.createElement('script');
			Array.prototype.forEach.call(node.attributes, function (attr) {
				if (attr.name !== 'type' && attr.name !== 'data-tp-consent' && attr.name !== 'data-tp-consent-done') {
					s.setAttribute(attr.name, attr.value);
				}
			});
			if (!node.hasAttribute('async')) {
				s.async = false; // keep the owner's script order.
			}
			s.text = node.text;
			node.parentNode.insertBefore(s, node);
			node.parentNode.removeChild(node);
		});
	}

	function announce(status, timestamp) {
		window.tpCookieConsent.status = status;
		window.tpCookieConsent.timestamp = timestamp;

		// WP Consent API, when that plugin is active.
		if (typeof window.wp_set_consent === 'function') {
			try {
				var value = status === 'accepted' ? 'allow' : 'deny';
				['preferences', 'statistics', 'statistics-anonymous', 'marketing'].forEach(function (category) {
					window.wp_set_consent(category, value);
				});
			} catch (e) {
				// Never let a third-party hook break the banner.
			}
		}

		var detail = { status: status, timestamp: timestamp };
		try {
			document.dispatchEvent(new CustomEvent(EVENT_NAME, { detail: detail }));
		} catch (e) {
			var legacy = document.createEvent('CustomEvent');
			legacy.initCustomEvent(EVENT_NAME, false, false, detail);
			document.dispatchEvent(legacy);
		}

		if (status === 'accepted') {
			activateScripts();
		}
	}

	var WidgetCookieNoticeHandler = function ($scope) {
		var $wrap = $scope.find('.tp-cookie-notice').first();
		if (!$wrap.length) {
			return;
		}

		var wrap = $wrap[0];
		var $box = $wrap.find('.tp-cn-box');
		var $reopen = $scope.find('.tp-cn-reopen');
		var isEditor = typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode();
		var config = {};

		try {
			config = JSON.parse($wrap.attr('data-tp-cn') || '{}');
		} catch (e) {
			config = {};
		}

		var isModal = config.layout === 'modal';
		var lastFocus = null;

		// In the editor the banner is shown inline and no cookie is ever read or written.
		if (isEditor) {
			return;
		}

		/*
		 * A transformed, filtered or contained ancestor (an entrance animation, a hover effect, a
		 * parallax section) becomes the containing block of position:fixed, so the banner would
		 * stick to that ancestor instead of the viewport. Move the whole widget element straight
		 * under <body>, inside a wrapper that carries the same "elementor elementor-{post}" classes
		 * so every {{WRAPPER}} style selector keeps matching.
		 */
		function portalToBody() {
			var widgetEl = $scope[0];
			var doc = $scope.closest('[data-elementor-id]');
			if (!widgetEl || !doc.length || widgetEl.parentNode === document.body) {
				return;
			}
			var postId = String(doc.attr('data-elementor-id')).replace(/[^0-9]/g, '');
			if (!postId) {
				return;
			}
			var host = document.querySelector('.tp-cn-portal[data-tp-cn-post="' + postId + '"]');
			if (!host) {
				host = document.createElement('div');
				host.className = 'elementor elementor-' + postId + ' tp-cn-portal';
				host.setAttribute('data-tp-cn-post', postId);
				document.body.appendChild(host);
			}
			host.appendChild(widgetEl);
		}

		function show() {
			lastFocus = document.activeElement;
			wrap.removeAttribute('hidden');
			$wrap.addClass('tp-cn-visible');
			$reopen.attr('hidden', 'hidden');
			if (isModal) {
				document.body.classList.add('tp-cn-modal-open');
			}
			// Only the modal takes focus; bars and corner boxes must not steal it from the page.
			if (isModal && $box.length) {
				$box[0].focus({ preventScroll: true });
			}
		}

		function hide(returnFocus) {
			wrap.setAttribute('hidden', 'hidden');
			$wrap.removeClass('tp-cn-visible');
			document.body.classList.remove('tp-cn-modal-open');
			if ($reopen.length) {
				$reopen.removeAttr('hidden');
			}
			if (returnFocus && lastFocus && typeof lastFocus.focus === 'function' && document.body.contains(lastFocus)) {
				lastFocus.focus({ preventScroll: true });
			}
		}

		function choose(status) {
			var ts = Date.now();
			writeCookie(config.cookie, status + '|' + ts, config.days);
			announce(status, ts);
			unbindScroll();
			hide(true);
		}

		var scrollBound = false;
		function onScroll() {
			var doc = document.documentElement;
			var max = doc.scrollHeight - window.innerHeight;
			if (max <= 0) {
				return;
			}
			if ((window.pageYOffset / max) * 100 >= (config.scrollDist || 30)) {
				choose('accepted');
			}
		}
		function bindScroll() {
			if (!scrollBound) {
				window.addEventListener('scroll', onScroll, { passive: true });
				scrollBound = true;
			}
		}
		function unbindScroll() {
			if (scrollBound) {
				window.removeEventListener('scroll', onScroll);
				scrollBound = false;
			}
		}

		// Keyboard: ESC hides the banner for this page view only (nothing is stored); Tab is trapped in the modal.
		$wrap.on('keydown', function (e) {
			if (e.key === 'Escape' || e.keyCode === 27) {
				e.preventDefault();
				unbindScroll();
				hide(true);
				return;
			}
			if (isModal && (e.key === 'Tab' || e.keyCode === 9)) {
				var items = $box.find(FOCUSABLE).filter(':visible');
				if (!items.length) {
					e.preventDefault();
					return;
				}
				var first = items[0];
				var last = items[items.length - 1];
				if (e.shiftKey && (document.activeElement === first || document.activeElement === $box[0])) {
					e.preventDefault();
					last.focus();
				} else if (!e.shiftKey && document.activeElement === last) {
					e.preventDefault();
					first.focus();
				}
			}
		});

		$wrap.on('click', '[data-tp-cn-action="accept"]', function () {
			choose('accepted');
		});
		$wrap.on('click', '[data-tp-cn-action="decline"]', function () {
			choose('declined');
		});
		// Re-opening is a deliberate action, so scroll-accept is not re-armed (the page is already scrolled).
		$reopen.on('click', function () {
			show();
		});

		// Keep Tab and Escape working in the modal after a click on the dimmed overlay.
		$wrap.on('mousedown', function (e) {
			if (isModal && $box.length && !$(e.target).closest('.tp-cn-box').length) {
				e.preventDefault();
				$box[0].focus({ preventScroll: true });
			}
		});

		portalToBody();

		/*
		 * WP Consent API: with no consent type declared, wp_has_consent() answers "true" for every
		 * category even after Decline. In opt-in mode this banner is the consent manager, so declare it.
		 * Done in JS (not PHP) so it also works on cached pages.
		 */
		if (config.mode === 'optin' && !window.wp_consent_type) {
			window.wp_consent_type = 'optin';
			try {
				document.dispatchEvent(new CustomEvent('wp_consent_type_defined'));
			} catch (e) {
				// Never let a third-party hook break the banner.
			}
		}

		// Start-up: honour a stored choice, otherwise show after the delay.
		var stored = parseStored(readCookie(config.cookie));
		if (stored) {
			// Returning visitor: announce the stored choice too, so listeners and WP Consent API stay in sync.
			announce(stored.status, stored.timestamp);
			$reopen.removeAttr('hidden');
			return;
		}

		// No teardown hook: on the frontend the widget is never destroyed, and the editor returns early above.
		window.setTimeout(function () {
			show();
			if (config.scroll === 'yes') {
				bindScroll();
			}
		}, Math.max(0, (config.delay || 0)) * 1000);
	};

	$(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction('frontend/element_ready/tp-cookie-notice.default', WidgetCookieNoticeHandler);
	});
})(jQuery);
