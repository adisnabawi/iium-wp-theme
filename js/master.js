/**
 * IIUM 2021 – primary navigation.
 *
 * Desktop (> 991px): hover dropdowns, nested flyouts and mega menus, plus
 * keyboard/touch support through the submenu toggle buttons.
 * Mobile (<= 991px): hamburger opens the menu; submenus are accordions.
 */
(function () {
	'use strict';

	var nav = document.getElementById('site-navigation');
	if (!nav) {
		return;
	}

	var menuToggle = nav.querySelector('.menu-toggle');
	var mobile = window.matchMedia('(max-width: 991.98px)');

	function childOf(el, className) {
		for (var i = 0; i < el.children.length; i++) {
			if (el.children[i].classList.contains(className)) {
				return el.children[i];
			}
		}
		return null;
	}

	// Keep nested flyouts on screen: open them to the left if they would overflow.
	function keepOnScreen(li) {
		if (mobile.matches || li.closest('.mega-menu')) {
			return;
		}
		var sub = childOf(li, 'sub-menu');
		if (!sub) {
			return;
		}
		sub.classList.remove('sub-menu--flip');
		if (sub.getBoundingClientRect().right > document.documentElement.clientWidth) {
			sub.classList.add('sub-menu--flip');
		}
	}

	function setOpen(li, open) {
		li.classList.toggle('is-open', open);
		var btn = childOf(li, 'submenu-toggle');
		if (btn) {
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		if (open) {
			keepOnScreen(li);
		}
	}

	// Close every open item that does not contain `keep`.
	function closeAll(keep) {
		var open = nav.querySelectorAll('.menu-item.is-open');
		for (var i = 0; i < open.length; i++) {
			if (!keep || !open[i].contains(keep)) {
				setOpen(open[i], false);
			}
		}
	}

	function setMenuOpen(open) {
		nav.classList.toggle('is-open', open);
		if (menuToggle) {
			menuToggle.classList.toggle('opened', open);
			menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		if (!open) {
			closeAll();
		}
	}

	if (menuToggle) {
		menuToggle.addEventListener('click', function () {
			setMenuOpen(!nav.classList.contains('is-open'));
		});
	}

	nav.addEventListener('click', function (e) {
		var btn = e.target.closest('.submenu-toggle');
		if (!btn) {
			return;
		}
		var li = btn.parentElement;
		var open = !li.classList.contains('is-open');
		if (open && !mobile.matches) {
			closeAll(li); // only one dropdown branch open at a time on desktop
		}
		setOpen(li, open);
	});

	// Hovering a different branch on desktop closes a branch opened by click/keyboard.
	nav.addEventListener('mouseover', function (e) {
		if (mobile.matches) {
			return;
		}
		var li = e.target.closest('.menu-item');
		if (li && nav.contains(li)) {
			closeAll(li);
			if (li.classList.contains('menu-item-has-children')) {
				keepOnScreen(li);
			}
		}
	});

	// Escape closes the innermost open submenu (then the mobile menu).
	nav.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape' && e.key !== 'Esc') {
			return;
		}
		var li = document.activeElement && document.activeElement.closest('.menu-item.is-open');
		if (!li) {
			var openItems = nav.querySelectorAll('.menu-item.is-open');
			li = openItems.length ? openItems[openItems.length - 1] : null;
		}
		if (li) {
			setOpen(li, false);
			var btn = childOf(li, 'submenu-toggle');
			if (btn) {
				btn.focus();
			}
		} else if (nav.classList.contains('is-open') && menuToggle) {
			setMenuOpen(false);
			menuToggle.focus();
		}
	});

	// Click or focus outside closes desktop dropdowns.
	function outside(e) {
		if (!nav.contains(e.target) && !mobile.matches) {
			closeAll();
		}
	}
	document.addEventListener('click', outside);
	document.addEventListener('focusin', outside);

	// Reset state when switching between mobile and desktop layouts.
	function onBreakpointChange() {
		setMenuOpen(false);
	}
	if (mobile.addEventListener) {
		mobile.addEventListener('change', onBreakpointChange);
	} else if (mobile.addListener) {
		mobile.addListener(onBreakpointChange);
	}
})();
