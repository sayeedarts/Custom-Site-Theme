/* Custom header mobile drawer + sticky elevation. */
(function () {
	'use strict';

	var header = document.querySelector('[data-site-header]');
	var toggle = document.querySelector('[data-nav-toggle]');
	var nav = document.querySelector('[data-site-nav]');

	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	if (toggle && nav) {
		var setOpen = function (open) {
			nav.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		};

		toggle.addEventListener('click', function () {
			setOpen(!nav.classList.contains('is-open'));
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				setOpen(false);
				toggle.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (
				nav.classList.contains('is-open') &&
				!nav.contains(event.target) &&
				!toggle.contains(event.target)
			) {
				setOpen(false);
			}
		});
	}
})();
