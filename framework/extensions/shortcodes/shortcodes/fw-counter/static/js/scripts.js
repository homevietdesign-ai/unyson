(function () {
	function animate(el) {
		var text = el.textContent, // formatted on server
			number = parseFloat(el.getAttribute('data-number')),
			decimals = parseInt(el.getAttribute('data-decimals'), 10) || 0,
			duration = parseFloat(el.getAttribute('data-duration')) * 1000,
			lang = document.documentElement.lang || undefined,
			start = null;

		function step(time) {
			start = start === null ? time : start;

			var progress = Math.min((time - start) / duration, 1);

			if (progress === 1) {
				el.textContent = text;
				return;
			}

			el.textContent = (number * (1 - Math.pow(1 - progress, 3))).toLocaleString(lang, {
				minimumFractionDigits: decimals,
				maximumFractionDigits: decimals
			});
			requestAnimationFrame(step);
		}

		requestAnimationFrame(step);
	}

	function init() {
		if (!window.IntersectionObserver || matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					observer.unobserve(entry.target);
					animate(entry.target);
				}
			});
		});

		document.querySelectorAll('.fw-counter-value').forEach(function (el) {
			if (parseFloat(el.getAttribute('data-duration')) > 0) {
				observer.observe(el);
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
