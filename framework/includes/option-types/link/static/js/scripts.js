(function ($, fw) {
	fw.options.register('link', {
		getValue: function (optionDescriptor) {
			var $el = $(optionDescriptor.el);

			return {
				value: {
					url: $el.find('.fw-option-link-url').val(),
					text: $el.find('.fw-option-link-text').val() || '',
					target: $el.find('input[name$="[target]"]').prop('checked') ? '_blank' : '_self',
					nofollow: $el.find('input[name$="[nofollow]"]').prop('checked')
				},
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw);
