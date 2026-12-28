(function ($, fw, fwEvents) {
	var selector = 'input.fw-option-type-numeric';

	/**
	 * Digits with at most one decimal point, without separators: 1246.98. Also what is typed until then: '', '-', '1246.', '.9'
	 */
	function isValid(text, $input) {
		var isInteger = $input.attr('data-integer') === '1',
			isNegative = $input.attr('data-negative') === '1';

		return (isInteger ? /^-?\d*$/ : /^-?\d*\.?\d*$/).test(text) && (isNegative || text.charAt(0) !== '-');
	}

	/**
	 * The comma is only the thousands separator. 1,5 and 1.250,5 are not corrected, because without the comma they are other numbers.
	 */
	function hasWrongCommas(text) {
		return text.indexOf(',') !== -1 && !/^-?[1-9]\d{0,2}(,\d{3})+(\.\d*)?$/.test(text);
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
	function format(text) {
		var parts = text.replace(/,/g, '').match(/^(-?)(\d*)(\.\d*)?$/),
			integer;

		if (!parts) {
			return text;
		}

		integer = parts[2].replace(/^0+(?=\d)/, '').replace(/\B(?=(?:\d{3})+$)/g, ',');

		return parts[1] + (parts[3] ? (integer || '0') + parts[3] : integer);
	}

	/**
	 * The user finished typing. Until then the decimals are not limited, to not lose the ones needed to round the number.
	 */
	function finish(input) {
		var maxDecimals = parseInt($(input).attr('data-decimals'), 10) || 0,
			text = format(maxDecimals ? round(input.value, maxDecimals) : input.value);

		if (text !== input.value) {
			input.value = text;
		}
	}

	/**
	 * Remember the text before it is changed by the user
	 */
	function remember(input) {
		$(input).data('fw-numeric', {
			value: input.value,
			start: input.selectionStart,
			end: input.selectionEnd
		});
	}

	/**
	 * Add the thousands separators, or undo what was typed, pasted or dropped if the result is not a number
	 *
	 * @param {HTMLInputElement} input
	 * @param {string} [inputType] https://www.w3.org/TR/input-events-1/#interface-InputEvent-Attributes
	 */
	function check(input, inputType) {
		var $input = $(input),
			text = input.value,
			previous = $input.data('fw-numeric') || {value: '', start: 0, end: 0},
			// The commas that remain after deleting or undoing are not typed by the user: ',250' from '1,250'
			isInserted = !/^(delete|history)/.test(inputType || ''),
			inserted = isInserted ? text.slice(previous.start, text.length - (previous.value.length - previous.end)) : '',
			isRefused = hasWrongCommas(inserted.trim()) || !isValid(text.replace(/,/g, '').trim(), $input)
				// The browser doesn't know about the added separators, so it can redo in a wrong place: '1,23412341234'
				|| (/^history/.test(inputType || '') && format(text) !== text),
			formatted = isRefused ? previous.value : format(text.trim()),
			after, position;

		if (formatted !== text) {
			// Keep the caret before the same digit
			after = text.slice(input.selectionStart).replace(/[,\s]/g, '').length;
			input.value = formatted;

			for (position = formatted.length; position > 0 && (after > 0 || formatted.charAt(position - 1) === ','); position--) {
				if (formatted.charAt(position - 1) !== ',') {
					after--;
				}
			}

			if (isRefused) {
				input.setSelectionRange(previous.start, previous.end);
			} else {
				input.setSelectionRange(position, position);
			}
		}

		if (isRefused) {
			input.setCustomValidity($input.attr('data-error'));
			input.reportValidity();
		} else if (!isInserted || inserted.length > 1) {
			// Deleted or pasted correctly. After a typed comma the message stays while typing, to be noticed
			input.setCustomValidity('');
		}

		// Some browsers trigger "input" again after "compositionend", without "beforeinput"
		remember(input);
	}

	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find(selector + ':not(.initialized)').addClass('initialized')
			.on('beforeinput compositionstart', function (e) {
				if (!(e.originalEvent && e.originalEvent.isComposing)) {
					remember(this);
				}
			})
			.on('input', function (e) {
				// don't touch the text while an IME (e.g. a Vietnamese keyboard) is composing it
				if (!(e.originalEvent && e.originalEvent.isComposing)) {
					check(this, e.originalEvent && e.originalEvent.inputType);
				}
			})
			.on('compositionend', function () {
				check(this);
			})
			.on('keydown blur', function (e) {
				// The message must not stop the form from being submitted
				if (e.type === 'blur' || e.key === 'Enter') {
					this.setCustomValidity('');
				}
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
