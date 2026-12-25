(function ($, fw, fwEvents) {
	var optionClass = '.fw-option-type-sortable-checkboxes';

	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find(optionClass + ':not(.initialized)').addClass('initialized').each(function () {
			var $list = $(this);

			function changed() {
				$list.find('input[type="checkbox"]').first().trigger('change');
			}

			$list.sortable({
				axis: 'y',
				items: '> li',
				handle: '.fw-option-sortable-handle',
				update: changed
			});

			$list.on('click', '.fw-option-sortable-up, .fw-option-sortable-down', function () {
				var $item = $(this).closest('li');

				if ($(this).hasClass('fw-option-sortable-up')) {
					$item.prev().before($item);
				} else {
					$item.next().after($item);
				}

				$(this).trigger('focus');
				changed();
			});
		});
	});

	fw.options.register('sortable-checkboxes', {
		getValue: function (optionDescriptor) {
			var value = {};

			$(optionDescriptor.el).find('input[data-choice]').each(function () {
				value[$(this).attr('data-choice')] = this.checked;
			});

			return {value: value, optionDescriptor: optionDescriptor};
		}
	});
})(jQuery, fw, fwEvents);
