(function ($, fw) {
	fw.options.register('button-group', {
		getValue: function (optionDescriptor) {
			return {
				value: $(optionDescriptor.el).find('input:checked').val(),
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw);
