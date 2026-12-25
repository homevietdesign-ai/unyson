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
