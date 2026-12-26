(function () {
	var dialog, links, current,
		reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

	function toArray(list) {
		return Array.prototype.slice.call(list);
	}

	function show(index) {
		current = (index + links.length) % links.length;

		var link = links[current],
			type = link.getAttribute('data-type'),
			src = link.getAttribute('data-src'),
			ratio = link.getAttribute('data-ratio').split('/'),
			media = document.createElement(type === 'image' ? 'img' : (type === 'video' ? 'video' : 'iframe'));

		if (type === 'image') {
			media.alt = link.getAttribute('aria-label');
		} else if (type === 'video') {
			media.controls = media.autoplay = true;
			media.setAttribute('playsinline', '');
		} else {
			media.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
			media.title = link.getAttribute('aria-label');
			media.style.aspectRatio = ratio.join('/');
			media.style.width = 'min(100%, ' + (75 * ratio[0] / ratio[1]) + 'vh)';
		}

		media.src = src;
		// replacing the previous video also stops it
		dialog.querySelector('.fw-media-lightbox-item').replaceChildren(media);
		dialog.querySelector('figcaption').textContent = link.getAttribute('data-caption');
	}

	function createDialog(l10n) {
		dialog = document.createElement('dialog');
		dialog.className = 'fw-media-lightbox';
		dialog.innerHTML = '<figure><div class="fw-media-lightbox-item"></div><figcaption></figcaption></figure>';

		[
			['prev', '\u2039', function () { show(current - 1); }],
			['next', '\u203A', function () { show(current + 1); }],
			['close', '\u00D7', function () { dialog.close(); }]
		].forEach(function (data) {
			var button = document.createElement('button');

			button.type = 'button';
			button.className = 'fw-media-lightbox-' + data[0];
			button.textContent = data[1];
			button.setAttribute('aria-label', l10n[data[0]]);
			button.addEventListener('click', data[2]);
			dialog.appendChild(button);
		});

		dialog.addEventListener('click', function (e) {
			if (e.target === dialog || e.target.matches('figure, .fw-media-lightbox-item')) {
				dialog.close();
			}
		});

		dialog.addEventListener('keydown', function (e) {
			// in a video the arrows change the time
			if (links.length > 1 && e.target.tagName !== 'VIDEO' && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
				show(current + (e.key === 'ArrowLeft' ? -1 : 1));
			}
		});

		dialog.addEventListener('close', function () {
			dialog.querySelector('.fw-media-lightbox-item').replaceChildren();
		});

		document.body.appendChild(dialog);
	}

	document.addEventListener('click', function (e) {
		var link = e.target.closest && e.target.closest('.fw-media-link:not([data-type="link"])');

		// old browsers and ctrl+click just open the link
		if (!link || !window.HTMLDialogElement || !Element.prototype.replaceChildren || e.ctrlKey || e.metaKey || e.shiftKey) {
			return;
		}

		e.preventDefault();

		var gallery = link.closest('.fw-media');

		if (!dialog) {
			createDialog(JSON.parse(gallery.getAttribute('data-l10n')));
		}

		links = toArray(gallery.querySelectorAll('.fw-media-item:not([hidden]) .fw-media-link:not([data-type="link"])'));

		dialog.querySelector('.fw-media-lightbox-prev').hidden = links.length < 2;
		dialog.querySelector('.fw-media-lightbox-next').hidden = links.length < 2;

		dialog.showModal();
		show(links.indexOf(link));
	});

	function start(gallery) {
		var list = gallery.querySelector('.fw-media-items'),
			items = toArray(list.children),
			perPage = parseInt(gallery.getAttribute('data-per-page'), 10),
			more = gallery.querySelector('.fw-media-more'),
			prev = gallery.querySelector('.fw-media-prev'),
			next = gallery.querySelector('.fw-media-next'),
			lastWidth;

		// Each item takes as many 1px rows as its height, so it goes up under the item above it
		function masonry() {
			var gap = parseFloat(getComputedStyle(list).columnGap) || 0;

			list.classList.add('fw-media-ready');

			items.map(function (item) {
				return item.offsetHeight;
			}).forEach(function (height, i) {
				items[i].style.gridRowEnd = 'span ' + Math.max(1, Math.ceil(height + gap));
			});
		}

		if (gallery.classList.contains('fw-media-masonry')) {
			if (window.ResizeObserver) {
				// also when the gallery becomes visible, e.g. in a tab
				new ResizeObserver(function () {
					if (list.offsetWidth !== lastWidth) {
						lastWidth = list.offsetWidth;
						masonry();
					}
				}).observe(list);
			}

			masonry();

			if (document.fonts) {
				document.fonts.ready.then(masonry);
			}
		}

		if (more) {
			more.addEventListener('click', function (e) {
				if (e.target.tagName !== 'BUTTON') {
					return;
				}

				var hidden = items.filter(function (item) { return item.hidden; }),
					added = hidden.slice(0, perPage);

				added.forEach(function (item) { item.hidden = false; });
				more.hidden = hidden.length <= perPage;

				if (gallery.classList.contains('fw-media-masonry')) {
					masonry();
				}

				added[0].querySelector('a').focus({preventScroll: true});
			});
		}

		if (prev) {
			var scroll = function (direction) {
				var size = items[1].offsetLeft - items[0].offsetLeft;

				list.scrollBy({left: direction * size, behavior: reducedMotion ? 'auto' : 'smooth'});
			};
			var update = function () {
				var position = Math.abs(list.scrollLeft);

				prev.disabled = position < 2;
				next.disabled = position + list.clientWidth > list.scrollWidth - 2;
			};

			prev.addEventListener('click', scroll.bind(null, -1));
			next.addEventListener('click', scroll.bind(null, 1));
			list.addEventListener('scroll', update);
			window.addEventListener('resize', update);
			update();
		}

		// A video without poster is loaded only to display its first frame
		var videos = toArray(gallery.querySelectorAll('video[data-src]'));

		if (videos.length) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						observer.unobserve(entry.target);
						entry.target.src = entry.target.getAttribute('data-src');
					}
				});
			}, {rootMargin: '300px'});

			videos.forEach(function (video) { observer.observe(video); });
		}
	}

	function init() {
		document.querySelectorAll('.fw-media').forEach(start);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
