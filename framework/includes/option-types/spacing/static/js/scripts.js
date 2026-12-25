(function ($, fw, fwEvents) {
	var optionClass = '.fw-option-type-spacing';

	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find(optionClass + ':not(.initialized)').addClass('initialized').each(function () {
			var $option = $(this),
				$inputs = $option.find('input[data-side]'),
				$link = $option.find('.fw-option-spacing-link');

			function copyToAll(value) {
				$inputs.val(value);
			}

			$inputs.on('input', function () {
				if ($link.hasClass('is-linked')) {
					copyToAll(this.value);
				}
			});

			$link.on('click', function () {
				var linked = !$link.hasClass('is-linked');

				$link.toggleClass('is-linked', linked).attr('aria-pressed', String(linked));

				if (linked) {
					copyToAll($inputs.first().val());
					$inputs.first().trigger('change');
				}
			});
		});
	});

	fw.options.register('spacing', {
		getValue: function (optionDescriptor) {
			var $el = $(optionDescriptor.el),
				value = {unit: $el.find('.fw-option-unit-select').val()};

			$el.find('input[data-side]').each(function () {
				value[$(this).attr('data-side')] = this.value;
			});

			return {value: value, optionDescriptor: optionDescriptor};
		}
	});
})(jQuery, fw, fwEvents);
