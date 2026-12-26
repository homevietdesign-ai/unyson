(function () {
	// also triggered by touch and by the arrow keys
	document.addEventListener('input', function (e) {
		var images = e.target.closest && e.target.closest('.fw-before-after-images');

		if (images) {
			images.style.setProperty('--fw-before-after', e.target.value + '%');
		}
	});
})();
