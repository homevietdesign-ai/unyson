(function ($, fw, fwEvents) {
	var selector = 'input.fw-option-type-numeric';

	/**
	 * '1234567.5' -> '1,234,567.5'
	 */
	function format(text, $input) {
		var sign = $input.attr('data-negative') === '1' && /^\s*-/.test(text) ? '-' : '',
			isInteger = $input.attr('data-integer') === '1',
			maxDecimals = parseInt($input.attr('data-decimals'), 10) || 0,
			integer, decimals, dot;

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

		decimals = text.slice(dot + 1).replace(/\./g, '');

		return sign + (integer || '0') + '.' + (maxDecimals ? decimals.slice(0, maxDecimals) : decimals);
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
			.on('change compositionend', function () {
				update(this);
			});
	});

	fw.options.register('numeric', {
		getValue: function (optionDescriptor) {
			var value = parseFloat($(optionDescriptor.el).find(selector).val().replace(/,/g, ''));

			return {
				value: isNaN(value) ? '' : value,
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw, fwEvents);
