(function ($, _, fwe) {
	'use strict';

	var YT_REGEX = /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;

	// The same as in get_items() from php
	function linkThumb(url) {
		var m = url.match(YT_REGEX);
		return m ? 'https://i.ytimg.com/vi/' + m[1] + '/hqdefault.jpg' : '';
	}

	function normalizeLink(raw) {
		var u;
		try {
			u = new URL($.trim(raw));
		} catch (e) {
			return '';
		}
		return (u.protocol === 'http:' || u.protocol === 'https:') ? u.href : '';
	}

	function mediaHtml(type, thumb, url, name) {
		if (thumb) {
			return '<img src="' + _.escape(thumb) + '" alt="' + _.escape(name) + '"/>';
		}
		if (type === 'image') {
			return '<img src="' + _.escape(url) + '" alt="' + _.escape(name) + '"/>';
		}
		if (type === 'link') {
			return '<span class="fw-mg-host">' + _.escape(name) + '</span>';
		}
		return '<video src="' + _.escape(url) + '#t=0.5" preload="metadata" muted playsinline></video>';
	}

	// The html must be the same as in views/view.php
	function itemHtml(d) {
		var isLink     = d.type === 'link',
			label      = isLink ? d.url : d.name,
			hasPoster  = !!d.allowPoster && d.type !== 'image',
			posterId   = parseInt(d.posterId, 10) || 0,
			texts      = d.texts || {},
			badge      = '',
			posterAttr = '',
			posterUi   = '';

		if (d.type !== 'image') {
			badge = '<span class="fw-mg-badge dashicons ' + (isLink ? 'dashicons-admin-links' : 'dashicons-controls-play') + '"></span>';
		}

		if (hasPoster) {
			posterAttr = ' data-poster="' + posterId + '"' +
				' data-default-thumb="' + _.escape(d.defaultThumb || '') + '"' +
				' data-src="' + _.escape(d.url) + '"' +
				' data-name="' + _.escape(d.name) + '"';

			posterUi = '<div class="fw-mg-poster">' +
				'<button type="button" class="button button-small fw-mg-poster-set">' + _.escape(posterId ? texts.poster_change : texts.poster_set) + '</button>' +
				'<a href="#" class="fw-mg-poster-remove">' + _.escape(texts.poster_remove || '') + '</a>' +
				(isLink ? '' : '<span class="fw-mg-poster-missing">' + _.escape(texts.poster_missing || '') + '</span>') +
				'</div>';
		}

		return '<li class="fw-mg-item fw-mg-' + _.escape(d.type) + (hasPoster && posterId ? ' fw-mg-has-poster' : '') + '" ' +
			(isLink ? 'data-url="' + _.escape(d.url) + '"' : 'data-attid="' + parseInt(d.id, 10) + '"') + posterAttr + '>' +
			'<span class="fw-mg-thumb">' + mediaHtml(d.type, d.thumb, d.url, d.name) + badge + '</span>' +
			'<div class="fw-mg-fields">' +
				'<span class="fw-mg-name" title="' + _.escape(label) + '">' + _.escape(label) + '</span>' +
				'<textarea class="fw-mg-caption" rows="3" maxlength="' + parseInt(d.captionMax || 500, 10) + '"' +
					' placeholder="' + _.escape(d.captionPlaceholder || '') + '">' + _.escape(d.caption || '') + '</textarea>' +
				posterUi +
			'</div>' +
			'<a href="#" class="fw-mg-remove dashicons dashicons-no-alt" title="' + _.escape(d.removeText || '') + '"></a>' +
			'</li>';
	}

	function attachmentToData(att) {
		var type  = att.get('type'), // 'image' | 'video' | 'audio'
			thumb = '',
			sizes, poster;

		if (type === 'image') {
			sizes = att.get('sizes');
			thumb = sizes ? (sizes.thumbnail || sizes.medium || sizes.full).url : att.get('url');
		} else {
			// the featured image of the video, not the default WordPress icon
			poster = att.get('thumb') || att.get('image');
			if (poster && poster.src && poster.src.indexOf('/wp-includes/') === -1) {
				thumb = poster.src;
			}
		}

		return {
			id: att.id,
			type: type,
			url: att.get('url'),
			thumb: thumb,
			defaultThumb: thumb,
			name: att.get('filename') || ''
		};
	}

	function collectRows($list) {
		return $list.children('.fw-mg-item').map(function () {
			var $li = $(this),
				caption = $li.find('.fw-mg-caption').val() || '',
				row = $li.is('[data-url]')
					? { url: $li.attr('data-url'), caption: caption }
					: { id: parseInt($li.attr('data-attid'), 10), caption: caption };

			if ($li.is('[data-poster]')) {
				row.poster = parseInt($li.attr('data-poster'), 10) || 0;
			}

			return row;
		}).get();
	}

	function collectIds($list) {
		return _.compact(_.pluck(collectRows($list), 'id'));
	}

	function getValueForRows(rows) {
		return {
			value: rows.map(function (r) {
				var v = r.url
					? { type: 'link', attachment_id: 0, url: r.url, caption: r.caption }
					: { attachment_id: r.id, caption: r.caption };

				if (typeof r.poster !== 'undefined') {
					v.poster_id = r.poster;
				}

				return v;
			})
		};
	}

	function triggerChange($el, rows) {
		if (window.fw && fw.options && fw.options.trigger && fw.options.trigger.changeForEl) {
			fw.options.trigger.changeForEl($el, getValueForRows(rows));
		}
	}

	var init = function () {
		var $wrap      = $(this),
			$input     = $wrap.find('> input[type="hidden"]'),
			$list      = $wrap.find('> .fw-mg-items'),
			$btnAdd    = $wrap.find('.fw-mg-add'),
			$btnClear  = $wrap.find('.fw-mg-clear'),
			$count     = $wrap.find('.fw-mg-count'),
			$linkInput = $wrap.find('.fw-mg-link-input'),
			$linkAdd   = $wrap.find('.fw-mg-link-add'),
			$linkError = $wrap.find('.fw-mg-link-error'),
			texts      = $wrap.data('texts') || {},
			types      = $wrap.data('media-types') || ['image', 'video'],
			captionMax = parseInt($wrap.data('caption-max'), 10) || 500,
			allowPoster = String($wrap.data('allow-poster')) === '1',
			frame      = null,
			posterFrame = null,
			$posterLi   = null;

		function newItemData(data) {
			data.removeText         = texts.remove;
			data.captionPlaceholder = texts.caption_placeholder;
			data.captionMax         = captionMax;
			data.caption            = '';
			data.allowPoster        = allowPoster;
			data.posterId           = 0;
			data.texts              = texts;
			return data;
		}

		function sync() {
			var rows = collectRows($list),
				hasAttachments = _.some(rows, function (r) { return !!r.id; });

			$input.val(JSON.stringify(rows)).trigger('change');
			$wrap.toggleClass('empty', !rows.length);
			$btnAdd.text(hasAttachments ? texts.button_edit : texts.button_add);
			$count.text(texts.count.replace('%d', rows.length));

			triggerChange($wrap, rows);
		}

		/* ---------------- Media Library ---------------- */

		function openFrame() {
			if (!frame) {
				frame = wp.media({
					title: texts.modal_title,
					button: { text: texts.modal_button },
					library: { type: types },
					multiple: 'add'
				});

				frame.on('ready', function () {
					frame.modal.$el.addClass('fw-option-type-media-gallery-modal');
				});

				frame.on('open', function () {
					var selection = frame.state().get('selection');

					selection.reset();
					collectIds($list).forEach(function (id) {
						var att = wp.media.attachment(id);
						att.fetch();
						selection.add(att);
					});
				});

				// The links and the files that are still selected keep their place, the new files are added at the end
				frame.on('select', function () {
					var selection   = frame.state().get('selection'),
						selectedIds = selection.pluck('id'),
						currentIds  = collectIds($list);

					$list.children('.fw-mg-item[data-attid]').each(function () {
						if (selectedIds.indexOf(parseInt($(this).attr('data-attid'), 10)) === -1) {
							$(this).remove();
						}
					});

					selection.each(function (att) {
						if (currentIds.indexOf(att.id) !== -1) { return; }
						if (types.indexOf(att.get('type')) === -1) { return; } // e.g. an uploaded pdf

						$list.append(itemHtml(newItemData(attachmentToData(att))));
					});

					sync();
				});
			}

			frame.open();
		}

		function addLink() {
			var url = normalizeLink($linkInput.val()),
				exists;

			$linkError.text('');

			if (!url) {
				$linkError.text(texts.link_invalid);
				$linkInput.trigger('focus');
				return;
			}

			exists = _.some(collectRows($list), function (r) { return r.url === url; });
			if (exists) {
				$linkError.text(texts.link_duplicate);
				return;
			}

			$list.append(itemHtml(newItemData({
				type: 'link',
				url: url,
				thumb: linkThumb(url),
				defaultThumb: linkThumb(url),
				name: new URL(url).hostname
			})));

			$linkInput.val('');
			sync();
		}

		$linkAdd.on('click', function (e) {
			e.preventDefault();
			addLink();
		});

		// Enter must not submit the form
		$linkInput.on('keydown', function (e) {
			if (e.which === 13) {
				e.preventDefault();
				e.stopPropagation();
				addLink();
			}
		}).on('input', function () {
			$linkError.text('');
		});

		$btnAdd.on('click', function (e) {
			e.preventDefault();
			openFrame();
		});

		$btnClear.on('click', function (e) {
			e.preventDefault();
			$list.empty();
			sync();
		});

		$list.on('click', '.fw-mg-remove', function (e) {
			e.preventDefault();
			$(this).closest('.fw-mg-item').remove();
			sync();
		});

		function setPoster($li, posterId, posterUrl) {
			var type = $li.is('[data-url]') ? 'link' : ($li.hasClass('fw-mg-audio') ? 'audio' : 'video'),
				thumb = posterId ? posterUrl : ($li.attr('data-default-thumb') || ''),
				$thumb = $li.find('> .fw-mg-thumb');

			$li.attr('data-poster', posterId).toggleClass('fw-mg-has-poster', !!posterId);
			$thumb.children('img, video, .fw-mg-host').remove();
			$thumb.prepend(mediaHtml(type, thumb, $li.attr('data-src'), $li.attr('data-name') || ''));
			$li.find('.fw-mg-poster-set').text(posterId ? texts.poster_change : texts.poster_set);

			sync();
		}

		function openPosterFrame($li) {
			$posterLi = $li;

			if (!posterFrame) {
				posterFrame = wp.media({
					title: texts.poster_modal_title,
					button: { text: texts.poster_modal_button },
					library: { type: 'image' },
					multiple: false
				});

				posterFrame.on('open', function () {
					var selection = posterFrame.state().get('selection'),
						current   = $posterLi ? parseInt($posterLi.attr('data-poster'), 10) : 0,
						att;

					selection.reset();
					if (current) {
						att = wp.media.attachment(current);
						att.fetch();
						selection.add(att);
					}
				});

				posterFrame.on('select', function () {
					var att = posterFrame.state().get('selection').first(),
						sizes, url;

					if (!att || !$posterLi || att.get('type') !== 'image') {
						return;
					}

					sizes = att.get('sizes');
					url   = sizes ? (sizes.thumbnail || sizes.medium || sizes.full).url : att.get('url');

					setPoster($posterLi, att.id, url);
				});
			}

			posterFrame.open();
		}

		$list.on('click', '.fw-mg-poster-set', function (e) {
			e.preventDefault();
			openPosterFrame($(this).closest('.fw-mg-item'));
		});

		$list.on('click', '.fw-mg-poster-remove', function (e) {
			e.preventDefault();
			setPoster($(this).closest('.fw-mg-item'), 0, '');
		});

		// The value is always up to date, even if the form is saved right after typing
		$list.on('input', '.fw-mg-caption', function () {
			$input.val(JSON.stringify(collectRows($list)));
		}).on('change', '.fw-mg-caption', sync);

		$list.sortable({
			items: '> .fw-mg-item',
			placeholder: 'fw-mg-placeholder',
			forcePlaceholderSize: true,
			axis: 'y',
			tolerance: 'pointer',
			// this replaces the default list, so the inputs must be listed too
			cancel: 'a, input, textarea, button, select, option',
			update: sync
		});
	};

	fwe.on('fw:options:init', function (data) {
		data.$elements
			.find('.fw-option-type-media-gallery:not(.fw-option-initialized)')
			.each(init)
			.addClass('fw-option-initialized');
	});

	if (window.fw && fw.options && typeof fw.options.register === 'function') {
		fw.options.register('media-gallery', {
			startListeningForChanges: $.noop,
			getValue: function (optionDescriptor) {
				var value = getValueForRows(collectRows($(optionDescriptor.el).find('.fw-mg-items')));
				value.optionDescriptor = optionDescriptor;
				return value;
			}
		});
	}

})(jQuery, _, fwEvents);
