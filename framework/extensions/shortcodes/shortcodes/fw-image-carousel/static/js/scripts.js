(function () {
	function start(carousel) {
		var track = carousel.querySelector('.fw-carousel-track'),
			slides = track.children,
			dots = carousel.querySelector('.fw-carousel-dots'),
			prev = carousel.querySelector('.fw-carousel-prev'),
			next = carousel.querySelector('.fw-carousel-next'),
			autoplay = parseFloat(carousel.getAttribute('data-autoplay')) * 1000,
			reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches,
			positions = 1,
			paused = false;

		if (!slides.length) {
			return;
		}

		function slideWidth() {
			return slides.length > 1 ? slides[1].offsetLeft - slides[0].offsetLeft : track.clientWidth;
		}

		function current() {
			return Math.min(positions - 1, Math.round(Math.abs(track.scrollLeft) / slideWidth()));
		}

		function goTo(index) {
			index = (index + positions) % positions;

			track.scrollTo({
				left: slides[index].offsetLeft - slides[0].offsetLeft,
				behavior: reducedMotion ? 'auto' : 'smooth'
			});
		}

		function updateDots() {
			if (dots) {
				Array.prototype.forEach.call(dots.children, function (dot, i) {
					dot.setAttribute('aria-current', String(i === current()));
				});
			}
		}

		// how many times it can be scrolled depends on how many slides are visible
		function layout() {
			var visible = Math.max(1, Math.round(track.clientWidth / Math.abs(slideWidth())));

			positions = Math.max(1, slides.length - visible + 1);
			carousel.classList.toggle('fw-carousel-static', positions < 2);

			if (dots && dots.children.length !== positions) {
				dots.textContent = '';

				for (var i = 0; i < positions; i++) {
					var dot = document.createElement('button');

					dot.type = 'button';
					dot.setAttribute('aria-label', carousel.getAttribute('data-dot-label').replace('%d', i + 1));
					dot.addEventListener('click', goTo.bind(null, i));
					dots.appendChild(dot);
				}
			}

			updateDots();
		}

		if (prev) {
			prev.addEventListener('click', function () { goTo(current() - 1); });
			next.addEventListener('click', function () { goTo(current() + 1); });
		}

		track.addEventListener('scroll', updateDots);
		window.addEventListener('resize', layout);
		layout();

		if (autoplay > 0 && !reducedMotion) {
			['mouseenter', 'focusin', 'touchstart'].forEach(function (event) {
				carousel.addEventListener(event, function () { paused = true; }, {passive: true});
			});
			['mouseleave', 'focusout', 'touchend'].forEach(function (event) {
				carousel.addEventListener(event, function () { paused = false; });
			});

			setInterval(function () {
				if (!paused && !document.hidden) {
					goTo(current() + 1);
				}
			}, autoplay);
		}
	}

	function init() {
		document.querySelectorAll('.fw-carousel').forEach(start);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
