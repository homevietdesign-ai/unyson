(function () {
	var dialog, links, current;

	function show(index) {
		var img = dialog.querySelector('img');

		current = (index + links.length) % links.length;

		img.src = links[current].href;
		img.alt = links[current].querySelector('img').alt;
		dialog.querySelector('figcaption').textContent = links[current].getAttribute('data-caption');
	}

	function createDialog(l10n) {
		dialog = document.createElement('dialog');
		dialog.className = 'fw-lightbox';
		dialog.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>';

		[
			['prev', '\u2039', function () { show(current - 1); }],
			['next', '\u203A', function () { show(current + 1); }],
			['close', '\u00D7', function () { dialog.close(); }]
		].forEach(function (data) {
			var button = document.createElement('button');

			button.type = 'button';
			button.className = 'fw-lightbox-' + data[0];
			button.textContent = data[1];
			button.setAttribute('aria-label', l10n[data[0]]);
			button.addEventListener('click', data[2]);
			dialog.appendChild(button);
		});

		dialog.addEventListener('click', function (e) {
			if (e.target.tagName === 'FIGURE' || e.target === dialog) {
				dialog.close();
			}
		});

		dialog.addEventListener('keydown', function (e) {
			if (links.length > 1 && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
				show(current + (e.key === 'ArrowLeft' ? -1 : 1));
			}
		});

		document.body.appendChild(dialog);
	}

	document.addEventListener('click', function (e) {
		var link = e.target.closest && e.target.closest('.fw-gallery[data-lightbox] a');

		// old browsers and ctrl+click just open the image
		if (!link || !window.HTMLDialogElement || e.ctrlKey || e.metaKey || e.shiftKey) {
			return;
		}

		e.preventDefault();

		var gallery = link.closest('.fw-gallery');

		if (!dialog) {
			createDialog(JSON.parse(gallery.getAttribute('data-l10n')));
		}

		links = Array.prototype.slice.call(gallery.querySelectorAll('.fw-gallery-item a'));

		dialog.querySelector('.fw-lightbox-prev').hidden = links.length < 2;
		dialog.querySelector('.fw-lightbox-next').hidden = links.length < 2;

		show(links.indexOf(link));
		dialog.showModal();
	});
})();
