(function ($, fw, fwEvents) {
	var selector = 'input.fw-option-type-numeric';

	/**
	 * Digits with at most one decimal point: 1246.98. Also what is typed until then: '', '-', '1246.', '.9'
	 * Separators are not accepted, because 1,250 and 1.250,5 can be read in more ways.
	 */
	function isValid(text, $input) {
		var isInteger = $input.attr('data-integer') === '1',
			isNegative = $input.attr('data-negative') === '1';

		return (isInteger ? /^-?\d*$/ : /^-?\d*\.?\d*$/).test(text) && (isNegative || text.charAt(0) !== '-');
	}

	/**
	 * Half away from zero, like round() from php. It works with text because 1.005 * 100 is 100.49999999999999
	 *
	 * @param {string} text '1250.55'
	 * @param {number} maxDecimals
	 */
	function round(text, maxDecimals) {
		var parts = text.match(/^(-?)(\d*)\.(\d+)$/),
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
	 * The user finished typing. Until then the decimals are not limited, to not lose the ones needed to round the number.
	 */
	function finish(input) {
		var maxDecimals = parseInt($(input).attr('data-decimals'), 10) || 0,
			text = maxDecimals ? round(input.value, maxDecimals) : input.value;

		// '007.' -> '7', '.5' -> '0.5', '-' -> ''
		text = text.replace(/\.$/, '').replace(/^(-?)0+(?=\d)/, '$1').replace(/^-$/, '')
			.replace(/^(-?)\./, function (match, sign) {
				return sign + '0.';
			});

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
	 * Undo what was typed, pasted or dropped if the text is not a number. It is not corrected,
	 * because without the commas 1,5 would silently become 15.
	 */
	function check(input) {
		var $input = $(input),
			previous = $input.data('fw-numeric'),
			text = input.value.trim(); // copied from a table or from an email

		if (isValid(text, $input)) {
			if (text !== input.value) {
				input.value = text;
			}
			return;
		}

		input.value = previous ? previous.value : '';

		if (previous) {
			input.setSelectionRange(previous.start, previous.end);
		}

		input.setCustomValidity($input.attr('data-error'));
		input.reportValidity();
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
					check(this);
				}
			})
			.on('compositionend', function () {
				check(this);
			})
			.on('keydown blur', function () {
				// hide the message, it must not stop the form from being submitted
				this.setCustomValidity('');
			})
			.on('change blur', function () {
				finish(this);
			});
	});

	fw.options.register('numeric', {
		getValue: function (optionDescriptor) {
			var $input = $(optionDescriptor.el).find(selector),
				maxDecimals = parseInt($input.attr('data-decimals'), 10) || 0,
				value = $input.val();

			value = parseFloat(maxDecimals ? round(value, maxDecimals) : value);

			return {
				value: isNaN(value) ? '' : value,
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw, fwEvents);
