(function () {
	'use strict';
	var header = document.querySelector('.tcca-header');
	if (!header) return;

	function syncScrollState() {
		if ((window.scrollY || window.pageYOffset || 0) > 4) {
			header.classList.add('is-scrolled');
		} else {
			header.classList.remove('is-scrolled');
		}
	}
	syncScrollState();
	window.addEventListener('scroll', syncScrollState, { passive: true });

	var btn = header.querySelector('.tcca-hamburger');
	var drawer = header.querySelector('.tcca-mobile-menu');
	if (!btn || !drawer) return;

	function close() {
		header.classList.remove('is-menu-open');
		btn.setAttribute('aria-expanded', 'false');
		drawer.setAttribute('aria-hidden', 'true');
	}
	function open() {
		header.classList.add('is-menu-open');
		btn.setAttribute('aria-expanded', 'true');
		drawer.setAttribute('aria-hidden', 'false');
	}

	btn.addEventListener('click', function (e) {
		e.preventDefault();
		if (header.classList.contains('is-menu-open')) close(); else open();
	});

	drawer.addEventListener('click', function (e) {
		var t = e.target;
		if (t && t.tagName === 'A') close();
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && header.classList.contains('is-menu-open')) close();
	});

	var mq = window.matchMedia('(min-width: 1024px)');
	(mq.addEventListener ? mq.addEventListener.bind(mq, 'change') : mq.addListener.bind(mq))(function (ev) {
		if (ev.matches) close();
	});
})();
