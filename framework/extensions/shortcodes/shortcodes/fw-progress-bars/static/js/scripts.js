(function () {
	function init() {
		if (!window.IntersectionObserver) {
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					observer.unobserve(entry.target);
					entry.target.firstElementChild.classList.remove('fw-is-waiting');
				}
			});
		});

		document.querySelectorAll('.fw-progress-bar-track').forEach(function (track) {
			track.firstElementChild.classList.add('fw-is-waiting');
			observer.observe(track);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
