/**
 * IIUM 2021 – light/dark switch. The initial scheme is set in <head>; this only handles clicks.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var buttons = document.querySelectorAll('.scheme-toggle');

	function current() {
		return root.getAttribute('data-scheme') === 'dark' ? 'dark' : 'light';
	}

	function sync() {
		var dark = current() === 'dark';
		for (var i = 0; i < buttons.length; i++) {
			buttons[i].setAttribute('aria-pressed', dark ? 'true' : 'false');
		}
	}

	for (var i = 0; i < buttons.length; i++) {
		buttons[i].addEventListener('click', function () {
			var next = current() === 'dark' ? 'light' : 'dark';
			root.setAttribute('data-scheme', next);
			try {
				localStorage.setItem('iium-scheme', next);
			} catch (e) {}
			sync();
		});
	}

	sync();
})();
