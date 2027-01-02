/* Custom footer back-to-top button. */
(function () {
	'use strict';

	var btn = document.querySelector('[data-back-to-top]');
	if (!btn) {
		return;
	}

	var update = function () {
		btn.classList.toggle('is-visible', window.scrollY > 360);
	};

	window.addEventListener('scroll', update, { passive: true });
	update();

	btn.addEventListener('click', function () {
		window.scrollTo({ top: 0, behavior: 'smooth' });
	});
})();
