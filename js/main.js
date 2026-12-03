/**
 * Demo Store — front-end JavaScript.
 * Mobile menu toggle only; no libraries, no tracking.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.main-navigation');

	if (!toggle || !nav) {
		return;
	}

	toggle.addEventListener('click', function () {
		var expanded = toggle.getAttribute('aria-expanded') === 'true';
		toggle.setAttribute('aria-expanded', String(!expanded));
		nav.classList.toggle('toggled');
	});
})();
