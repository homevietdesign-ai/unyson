(function () {
	function start(el) {
		var end = parseInt(el.getAttribute('data-timestamp'), 10) * 1000,
			parts = el.querySelector('.fw-countdown-parts'),
			expired = el.querySelector('.fw-countdown-expired'),
			timer;

		function update() {
			var left = Math.max(0, Math.floor((end - Date.now()) / 1000)),
				values = {
					days: Math.floor(left / 86400),
					hours: Math.floor(left % 86400 / 3600),
					minutes: Math.floor(left % 3600 / 60),
					seconds: left % 60
				};

			parts.querySelectorAll('[data-part]').forEach(function (part) {
				var value = String(values[part.getAttribute('data-part')]);

				part.textContent = value.length < 2 ? '0' + value : value;
			});

			if (expired) { // the html may come from page cache
				parts.hidden = !left;
				expired.hidden = !!left;
			}

			if (!left) {
				clearInterval(timer);
			}
		}

		timer = setInterval(update, 1000);
		update();
	}

	function init() {
		document.querySelectorAll('.fw-countdown').forEach(start);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
