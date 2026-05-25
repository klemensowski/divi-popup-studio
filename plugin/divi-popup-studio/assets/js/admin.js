(function () {
	'use strict';

	function parseRgba(value) {
		var raw = String(value || '');
		var hex = raw.match(/^#([0-9a-f]{6})$/i);
		var match = raw.match(/rgba\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(0|1|0?\.\d+)\s*\)/i);

		if (hex) {
			var rgb = hexToRgb(raw);
			rgb.alpha = 1;
			return rgb;
		}

		if (!match) {
			return { red: 0, green: 0, blue: 0, alpha: 0.72 };
		}

		return {
			red: Math.max(0, Math.min(255, parseInt(match[1], 10) || 0)),
			green: Math.max(0, Math.min(255, parseInt(match[2], 10) || 0)),
			blue: Math.max(0, Math.min(255, parseInt(match[3], 10) || 0)),
			alpha: Math.max(0, Math.min(1, parseFloat(match[4]) || 0))
		};
	}

	function componentToHex(component) {
		var hex = component.toString(16);
		return hex.length === 1 ? '0' + hex : hex;
	}

	function rgbToHex(color) {
		return '#' + componentToHex(color.red) + componentToHex(color.green) + componentToHex(color.blue);
	}

	function hexToRgb(hex) {
		var normalized = String(hex || '').replace('#', '');
		var value = parseInt(normalized, 16);

		return {
			red: (value >> 16) & 255,
			green: (value >> 8) & 255,
			blue: value & 255
		};
	}

	function formatAlpha(alpha) {
		return String(Math.round(alpha * 100) / 100).replace(/\.0$/, '');
	}

	function initRgbaControl(field) {
		var valueInput = field.querySelector('[data-dps-rgba-value]');
		var colorInput = field.querySelector('[data-dps-rgba-color]');
		var alphaInput = field.querySelector('[data-dps-rgba-alpha]');
		var label = field.querySelector('[data-dps-rgba-label]');

		if (!valueInput || !colorInput || !alphaInput || !label) {
			return;
		}

		var initial = parseRgba(valueInput.value);
		colorInput.value = rgbToHex(initial);
		alphaInput.value = initial.alpha;

		function update() {
			var color = hexToRgb(colorInput.value);
			var rgba = 'rgba(' + color.red + ', ' + color.green + ', ' + color.blue + ', ' + formatAlpha(parseFloat(alphaInput.value) || 0) + ')';
			valueInput.value = rgba;
			label.textContent = rgba;
		}

		colorInput.addEventListener('input', update);
		alphaInput.addEventListener('input', update);
		update();
	}

	function init() {
		Array.prototype.forEach.call(document.querySelectorAll('.dps-rgba-field'), initRgbaControl);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
