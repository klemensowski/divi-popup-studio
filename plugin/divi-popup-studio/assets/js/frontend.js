(function () {
	'use strict';

	var defaults = (window.DPSSettings && window.DPSSettings.defaults) || {};
	var popups = [];
	var activePopup = null;
	var pendingQueue = [];
	var cookiePrefix = 'dps_popup_seen_';

	function bool(value) {
		return value === true || value === 'on' || value === '1';
	}

	function getCookie(name) {
		var cookies = document.cookie ? document.cookie.split('; ') : [];
		var prefix = name + '=';
		var index;

		for (index = 0; index < cookies.length; index += 1) {
			if (cookies[index].indexOf(prefix) === 0) {
				return decodeURIComponent(cookies[index].slice(prefix.length));
			}
		}

		return '';
	}

	function setCookie(name, value, days) {
		var cookie = name + '=' + encodeURIComponent(value) + '; Path=/; SameSite=Lax';

		if (days) {
			cookie += '; Max-Age=' + Math.round(days * 24 * 60 * 60);
		}

		if (window.location.protocol === 'https:') {
			cookie += '; Secure';
		}

		document.cookie = cookie;
	}

	function getCookieName(popup) {
		return cookiePrefix + String(popup.config.id || '').replace(/[^A-Za-z0-9_-]/g, '_');
	}

	function getFrequencyDays(frequency) {
		var durations = {
			once: 3650,
			daily: 1,
			weekly: 7,
			monthly: 30,
			local: 3650
		};

		return durations[frequency] || 0;
	}

	function hasSeen(popup) {
		if (popup.config.frequency === 'always') {
			return false;
		}

		return getCookie(getCookieName(popup)) === '1';
	}

	function markSeen(popup) {
		if (popup.config.frequency === 'always') {
			return;
		}

		setCookie(getCookieName(popup), '1', getFrequencyDays(popup.config.frequency));
	}

	function normalizeColor(color) {
		return color && color !== 'transparent' ? color : defaults.overlay_color || '#000000';
	}

	function normalizeEasing(easing) {
		var easings = {
			ease_in: 'cubic-bezier(0.4, 0, 1, 1)',
			ease_out: 'cubic-bezier(0, 0, 0.2, 1)',
			ease_in_out: 'cubic-bezier(0.4, 0, 0.2, 1)'
		};

		return easings[easing] || easings.ease_out;
	}

	function normalizeShadow(shadow) {
		var shadows = {
			none: 'none',
			soft: '0 18px 48px rgba(0, 0, 0, 0.22)',
			medium: '0 24px 70px rgba(0, 0, 0, 0.32)',
			strong: '0 34px 110px rgba(0, 0, 0, 0.44)'
		};

		return shadows[shadow] || shadows.soft;
	}

	function createPopup(source) {
		var config;
		try {
			config = JSON.parse(source.getAttribute('data-dps-popup') || '{}');
		} catch (error) {
			return null;
		}

		var section = source.firstElementChild;
		if (!section || !config.id) {
			return null;
		}

		var scrim = document.createElement('div');
		var contentPanel = document.createElement('div');
		var body = document.createElement('div');
		var close = document.createElement('button');
		var animation = defaults.animation || 'fade_in';

		source.classList.add('dps-overlay');
		source.setAttribute('data-dps-id', config.id);
		source.setAttribute('data-animation', animation);
		source.style.setProperty('--dps-overlay-color', normalizeColor(config.overlayColor));
		source.style.setProperty('--dps-overlay-opacity', defaults.overlay_opacity || '1');
		source.style.setProperty('--dps-duration', (defaults.duration || '420') + 'ms');
		source.style.setProperty('--dps-easing', normalizeEasing(defaults.easing));
		source.style.setProperty('--dps-shadow', normalizeShadow(defaults.popup_shadow));
		source.style.setProperty('--dps-radius', (parseInt(defaults.popup_radius, 10) || 0) + 'px');

		scrim.className = 'dps-overlay__scrim';
		contentPanel.className = 'dps-overlay__dialog';
		contentPanel.setAttribute('role', 'document');
		contentPanel.setAttribute('tabindex', '-1');
		body.className = 'dps-overlay__body';
		close.className = 'dps-overlay__close';
		close.type = 'button';
		close.setAttribute('aria-label', 'Close popup');
		close.innerHTML = '&times;';

		body.appendChild(section);
		contentPanel.appendChild(body);
		if (bool(defaults.show_close_button)) {
			contentPanel.appendChild(close);
		}
		source.appendChild(scrim);
		source.appendChild(contentPanel);

		if (source.parentNode !== document.body) {
			document.body.appendChild(source);
		}

		var popup = {
			config: config,
			source: source,
			overlay: source,
			dialog: contentPanel,
			close: close,
			hasTriggered: false
		};

		close.addEventListener('click', function () {
			closePopup(popup);
		});

		scrim.addEventListener('click', function () {
			if (bool(defaults.close_on_overlay)) {
				closePopup(popup);
			}
		});

		return popup;
	}

	function requestOpen(popup) {
		if (!popup || popup.hasTriggered || hasSeen(popup)) {
			return;
		}

		popup.hasTriggered = true;
		pendingQueue.push(popup);
		pendingQueue.sort(function (a, b) {
			return (parseInt(a.config.priority, 10) || 10) - (parseInt(b.config.priority, 10) || 10);
		});
		openNext();
	}

	function openNext() {
		var popup = pendingQueue.shift();
		if (!popup) {
			return;
		}

		if (activePopup && bool(defaults.one_at_a_time)) {
			closePopup(activePopup);
		}

		openPopup(popup);
	}

	function openPopup(popup) {
		activePopup = popup;
		markSeen(popup);

		if (bool(defaults.scroll_lock)) {
			document.body.classList.add('dps-popup-open');
		}

		popup.overlay.setAttribute('open', '');

		window.requestAnimationFrame(function () {
			popup.overlay.classList.add('is-open');
			popup.dialog.focus({ preventScroll: true });
			window.dispatchEvent(new Event('resize'));
		});
	}

	function closePopup(popup) {
		if (!popup) {
			return;
		}

		popup.overlay.classList.remove('is-open');
		if (activePopup === popup) {
			activePopup = null;
		}

		window.setTimeout(function () {
			popup.overlay.removeAttribute('open');
			if (!activePopup) {
				document.body.classList.remove('dps-popup-open');
			}
			openNext();
		}, parseInt(defaults.duration, 10) || 420);
	}

	function setupTrigger(popup) {
		var trigger = popup.config.trigger || 'page_load';
		var delay = Math.max(0, Number(popup.config.delay) || 0) * 1000;

		if (trigger === 'page_load' || trigger === 'time_delay') {
			window.setTimeout(function () {
				requestOpen(popup);
			}, delay);
		}

		if (trigger === 'scroll') {
			window.addEventListener('scroll', function onScroll() {
				var doc = document.documentElement;
				var max = Math.max(1, doc.scrollHeight - window.innerHeight);
				var percent = (window.scrollY / max) * 100;
				if (percent >= (Number(popup.config.scrollPercent) || 50)) {
					window.removeEventListener('scroll', onScroll);
					requestOpen(popup);
				}
			}, { passive: true });
		}

		if (trigger === 'exit_intent') {
			document.addEventListener('mouseleave', function onExit(event) {
				if (event.clientY <= 0) {
					document.removeEventListener('mouseleave', onExit);
					requestOpen(popup);
				}
			});
		}

		if (trigger === 'manual' && popup.config.manualSelector) {
			document.addEventListener('click', function (event) {
				var target;
				try {
					target = event.target.closest(popup.config.manualSelector);
				} catch (error) {
					target = null;
				}

				if (target) {
					event.preventDefault();
					requestOpen(popup);
				}
			});
		}
	}

	function setupKeyboard() {
		document.addEventListener('keydown', function (event) {
			if (document.querySelector('.mfp-wrap.mfp-ready, .mfp-wrap.mfp-removing')) {
				return;
			}

			if (event.key === 'Escape' && activePopup && bool(defaults.close_on_escape)) {
				closePopup(activePopup);
			}
		});
	}

	function init() {
		var sources = Array.prototype.slice.call(document.querySelectorAll('.dps-popup-source[data-dps-popup]'));
		popups = sources.map(createPopup).filter(Boolean);
		popups.forEach(setupTrigger);
		setupKeyboard();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
