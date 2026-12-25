(function ($, fw) {
	fw.options.register('border', {
		getValue: function (optionDescriptor) {
			var value = {width: '', style: 'none', color: '', radius: ''};

			$(optionDescriptor.el).find('[data-key]').each(function () {
				value[$(this).attr('data-key')] = this.value;
			});

			return {value: value, optionDescriptor: optionDescriptor};
		}
	});
})(jQuery, fw);
