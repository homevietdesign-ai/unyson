(function ($, fw, fwEvents) {
	var localized = window._fw_option_type_code_editor || {};

	function init(textarea) {
		var settings = $.extend(true, {}, localized.settings),
			mode = $(textarea).attr('data-mode'),
			isHtml = mode === 'text/html',
			editor;

		settings.codemirror = $.extend({}, settings.codemirror, {
			mode: isHtml ? 'htmlmixed' : mode,
			// the linter from settings is for html
			lint: false,
			gutters: [],
			autoCloseTags: isHtml,
			matchTags: isHtml ? {bothTags: true} : false
		});

		editor = wp.codeEditor.initialize(textarea, settings).codemirror;

		editor.getScrollerElement().style.minHeight = (textarea.rows * 1.5) + 'em';

		// `change` is triggered on blur, like on a simple textarea
		editor.on('change', function () {
			editor.save();
		});
		editor.on('blur', function () {
			editor.save();
			$(textarea).trigger('change');
		});
	}

	/**
	 * The popup is scaled by the css animation while it opens. An editor created at that time
	 * measures scaled sizes and draws the line numbers over the code, so wait for the real size.
	 */
	function whenNotScaled(textarea, callback) {
		var start = Date.now();

		(function check() {
			var scaled = Math.abs(textarea.getBoundingClientRect().width - textarea.offsetWidth) > 1;

			// do not wait forever if the page itself is scaled
			if (scaled && Date.now() - start < 1000) {
				window.requestAnimationFrame(check);
			} else {
				callback();
			}
		})();
	}

	/**
	 * The editor has wrong sizes if it is created while the option is hidden (inactive tab, closed box),
	 * so create it when the textarea becomes visible
	 */
	function initWhenVisible(textarea) {
		if (typeof IntersectionObserver === 'undefined') {
			return init(textarea);
		}

		var observer = new IntersectionObserver(function (entries) {
			if (_.some(entries, function (entry) { return entry.isIntersecting; })) {
				observer.disconnect();
				whenNotScaled(textarea, function () {
					if (textarea.offsetWidth) {
						init(textarea);
					} else { // hidden meanwhile
						initWhenVisible(textarea);
					}
				});
			}
		});

		observer.observe(textarea);
	}

	fwEvents.on('fw:options:init', function (data) {
		data.$elements.find('textarea.fw-option-type-code-editor:not(.initialized)').addClass('initialized').each(function () {
			// settings is false when the user disabled syntax highlighting
			if (localized.settings && window.wp && wp.codeEditor) {
				initWhenVisible(this);
			}
		});
	});

	fw.options.register('code-editor', {
		getValue: function (optionDescriptor) {
			return {
				value: $(optionDescriptor.el).find('textarea.fw-option-type-code-editor').val(),
				optionDescriptor: optionDescriptor
			};
		}
	});
})(jQuery, fw, fwEvents);
