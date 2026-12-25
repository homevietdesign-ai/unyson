/**
 * The "Admin Name" option from the popup of every Page Builder element.
 *
 * The name is displayed only in the builder. It's saved in the item, next to 'atts' (not inside them),
 * so it's not sent to the shortcode view and can't have the same id as a shortcode option.
 */
var fwPageBuilderAdminName = (function (data) {
	var key = data.key;

	return {
		enabled: !!data.option,

		label: data.option ? data.option.label : '',

		/**
		 * @returns {Object} Only the name, without the shortcode options
		 */
		getNameValues: function (model) {
			var values = {};

			values[key] = model.get(key) || '';

			return values;
		},

		setName: function (model, values) {
			model.set(key, jQuery.trim(values[key]));
		},

		/**
		 * @param {Array|Object} options Shortcode options
		 * @returns {Array|Object} Options for the popup
		 */
		addOption: function (options) {
			if (!data.option) {
				return options;
			}

			var option = {};
			option[key] = data.option;

			return _.isArray(options) || _.isEmpty(options)
				? [option].concat(options && options.length ? options : [])
				: _.extend(option, options);
		},

		/**
		 * @returns {Object|undefined} Values for the popup
		 */
		getModalValues: function (model) {
			var values = model.get('atts'), name = {};

			if (!data.option || !model.get(key)) {
				// The popup needs empty values to know that it was never saved
				return values;
			}

			name[key] = model.get(key);

			return _.extend({}, values, name);
		},

		/**
		 * Save the popup values in the item
		 */
		setModalValues: function (model, values) {
			var attributes = {atts: values};

			if (data.option && values && _.has(values, key)) {
				attributes.atts = _.omit(values, key);
				attributes[key] = jQuery.trim(values[key]);
			}

			model.set(attributes);
		},

		/**
		 * @param {Object} model
		 * @param {String} title Html
		 * @returns {String} Html
		 */
		getTitleHtml: function (model, title) {
			var name = data.option && model.get(key);

			if (!name) {
				return title;
			}

			return '<span class="fw-pb-admin-name">' + _.escape(name) + '</span>'
				+ (title ? ' <span class="fw-pb-admin-name-type">' + title + '</span>' : '');
		}
	};
})(_fw_page_builder_admin_name);

/**
 * Items with their own script (from a theme or other plugin), that doesn't use the functions from above:
 * add a button that opens a popup only with the "Admin Name" option, and display the name in the item.
 */
fwEvents.on('fw-builder:page-builder:after-register-items', function (builder) {
	if (!fwPageBuilderAdminName.enabled) {
		return;
	}

	var proto = builder.classes.ItemView.prototype,
		defaultRender = proto.defaultRender;

	proto.defaultRender = function () {
		var result = defaultRender.apply(this, arguments);

		if (!this.hasAdminName) {
			addTo(this);
		}

		return result;
	};

	function addTo(view) {
		// Do not search in the inner items
		var $own = view.$el.find('*').not(view.$el.find('.builder-items *')),
			$controls = $own.filter('.controls').first(),
			$title = $own.filter('.column-title').first(),
			$panel = $own.filter('.panel-left').first(),
			nameHtml = fwPageBuilderAdminName.getTitleHtml(view.model, '');

		if (!$controls.length) {
			return;
		}

		jQuery('<i class="dashicons dashicons-tag fw-pb-admin-name-edit"></i>')
			.attr('data-hover-tip', fwPageBuilderAdminName.label)
			.on('click', function (e) {
				e.stopPropagation(); // do not open the options popup
				openModal(view);
			})
			.prependTo($controls);

		if (!nameHtml) {
			return;
		}

		if ($title.length) {
			$title.prepend(nameHtml, ' ');
		} else if ($panel.length) {
			$panel.append(nameHtml);
		} else {
			$controls.before(nameHtml);
		}
	}

	function openModal(view) {
		if (!view.adminNameModal) {
			view.adminNameModal = new fw.OptionsModal({
				title: fwPageBuilderAdminName.label,
				options: fwPageBuilderAdminName.addOption([]),
				size: 'small'
			});

			view.listenTo(view.adminNameModal, 'change:values', function (modal, values) {
				fwPageBuilderAdminName.setName(view.model, values);
			});
		}

		// The name could be changed by other code
		view.adminNameModal.set('values', fwPageBuilderAdminName.getNameValues(view.model), {silent: true});
		view.adminNameModal.open();
	}
});
