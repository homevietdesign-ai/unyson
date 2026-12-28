(function ($, fw, fwEvents) {
	var selector = 'input.fw-option-type-numeric';

	/**
	 * Make the point the decimal separator in a complete (not partially typed) number: '1.250,5' -> '1250.5', '1,5' -> '1.5'
	 * '1,250' and '1.250' are not clear, so they are not changed. The same rules are in the php class.
	 */
	function normalize(text) {
		text = text.replace(/[^\d.,-]/g, '');

		if (/^-?\d{1,3}(\.\d{3})+,\d*$/.test(text) || (/^-?\d*,\d*$/.test(text) && !/^-?[1-9]\d{0,2},\d{3}$/.test(text))) {
			return text.replace(/\./g, '').replace(',', '.');
		}

		return text;
	}

	/**
	 * Half away from zero, like round() from php. It works with text because 1.005 * 100 is 100.49999999999999
	 *
	 * @param {string} text '1,250.55'
	 * @param {number} maxDecimals
	 */
	function round(text, maxDecimals) {
		var parts = text.replace(/,/g, '').match(/^(-?)(\d*)\.(\d+)$/),
			digits, dot;

		if (!parts || parts[3].length <= maxDecimals) {
			return text;
		}

		digits = '0' + parts[2] + parts[3].slice(0, maxDecimals);

		if (parts[3].charAt(maxDecimals) >= '5') {
			digits = digits.replace(/[0-8]9*$/, function (end) {
				return (parseInt(end.charAt(0), 10) + 1) + end.slice(1).replace(/9/g, '0');
			});
		}

		dot = digits.length - maxDecimals;

		return (/[1-9]/.test(digits) ? parts[1] : '') + digits.slice(0, dot) + (maxDecimals ? '.' + digits.slice(dot) : '');
	}

	/**
	 * '1234567.5' -> '1,234,567.5'
	 */
	function format(text, $input) {
		var sign = $input.attr('data-negative') === '1' && /^\s*-/.test(text) ? '-' : '',
			isInteger = $input.attr('data-integer') === '1',
			integer, dot;

		text = text.replace(/[^\d.]/g, '');

		// Pasted with dots as thousands separators: 1.200.000. If there is only one dot, it is clear only for integers
		if ((isInteger ? /^\d{1,3}(\.\d{3})+$/ : /^\d{1,3}(\.\d{3}){2,}$/).test(text)) {
			text = text.replace(/\./g, '');
		}

		dot = text.indexOf('.');
		integer = (dot === -1 ? text : text.slice(0, dot))
			.replace(/^0+(?=\d)/, '')
			.replace(/\B(?=(?:\d{3})+$)/g, ',');

		if (dot === -1 || isInteger) {
			return sign + integer;
		}

		return sign + (integer || '0') + '.' + text.slice(dot + 1).replace(/\./g, '');
	}

	/**
	 * The user finished typing. Until then the decimals are not limited, to not lose the ones needed to round the number.
	 */
	function finish(input) {
		var $input = $(input),
			maxDecimals = parseInt($input.attr('data-decimals'), 10) || 0;

		update(input);

		if (maxDecimals) {
			input.value = format(round(input.value, maxDecimals), $input);
		}
	}

	function paste(input, text) {
		var isInteger = $(input).attr('data-integer') === '1';

		text = normalize(text);

		// 1.250 is 1,250 in a field for integers, see format()
		if (isInteger && !/^-?\d{1,3}(\.\d{3})+$/.test(text)) {
			text = round(text, 0);
		}

		// Unlike .value, this is an user action: the browser can undo it, and triggers "input" and "change"
		if (!document.execCommand('insertText', false, text)) {
			input.setRangeText(text, input.selectionStart, input.selectionEnd, 'end');
			$(input).trigger('input');
		}
	}

	function update(input, typed) {
		var $input = $(input),
			text = input.value,
			caret = input.selectionStart,
			formatted, after, position;

		// The thousands separators are added automatically, so a typed comma is the decimal point
		if (typed === ',' && $input.attr('data-integer') !== '1' && text.indexOf('.') === -1) {
			text = text.slice(0, caret - 1) + '.' + text.slice(caret);
		}

		formatted = format(text, $input);

		if (formatted === input.value) {
			return;
		}

		// Keep the caret before the same digit
		after = text.slice(caret).replace(/,/g, '').length;
		input.value = formatted;

		if (document.activeElement === input) {
			for (position = formatted.length; position > 0 && (after > 0 || formatted.charAt(position - 1) === ','); position--) {
				if (formatted.charAt(position - 1) !== ',') {
					after--;
				}
			}

			input.setSelectionRange(position, position);
		}
	}

	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find(selector + ':not(.initialized)').addClass('initialized')
			.on('input', function (e) {
				// don't touch the text while an IME (e.g. a Vietnamese keyboard) is composing it
				if (!(e.originalEvent && e.originalEvent.isComposing)) {
					update(this, e.originalEvent && e.originalEvent.data);
				}
			})
			.on('paste', function (e) {
				var clipboard = e.originalEvent && e.originalEvent.clipboardData;

				if (clipboard && !this.readOnly && !this.disabled) {
					e.preventDefault();
					paste(this, clipboard.getData('text'));
				}
			})
			.on('compositionend', function () {
				update(this);
			})
			.on('change blur', function () {
				finish(this);
			});
	});

	fw.options.register('numeric', {
		getValue: function (optionDescriptor) {
			var $input = $(optionDescriptor.el).find(selector),
				maxDecimals = parseInt($input.attr('data-decimals'), 10) || 0,
				value = $input.val().replace(/,/g, '');

			value = parseFloat(maxDecimals ? round(value, maxDecimals) : value);

			return {
				value: isNaN(value) ? '' : value,
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw, fwEvents);
