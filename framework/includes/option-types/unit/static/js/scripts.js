(function ($, fw) {
	fw.options.register('unit', {
		getValue: function (optionDescriptor) {
			var $el = $(optionDescriptor.el),
				number = $el.find('.fw-option-unit-number').val();

			return {
				value: number === '' ? '' : number + $el.find('.fw-option-unit-select').val(),
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw);
