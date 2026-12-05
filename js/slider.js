/**
 * IIUM 2021 – image slider.
 *
 * Turns any Gallery block with the CSS class `iium-slider` into an accessible
 * carousel. The gallery itself is the track: a horizontal CSS scroll-snap strip,
 * so swiping works natively and it still scrolls without JavaScript. This script
 * adds autoplay (paused on hover, focus, when hidden or by the user, and off for
 * prefers-reduced-motion), a counter, a progress line and prev / pause / next.
 */
(function () {
	'use strict';

	var l10n = window.iium2021Slider || {};
	var t = function (key, fallback) {
		return l10n[key] || fallback;
	};
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	var icons = {
		prev: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		next: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		pause: '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
		play: '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M8 5.5v13l10-6.5z" fill="currentColor"/></svg>'
	};

	function pad(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function button(className, label, icon) {
		var b = document.createElement('button');
		b.type = 'button';
		b.className = 'iium-slider__btn ' + className;
		b.setAttribute('aria-label', label);
		b.innerHTML = icon;
		return b;
	}

	function init(track) {
		var slides = Array.prototype.filter.call(track.children, function (el) {
			return el.matches('figure');
		});
		if (slides.length < 2 || track.closest('.iium-slider-wrap')) {
			return;
		}

		var delay = parseInt(track.getAttribute('data-interval'), 10) || 6000;
		var total = slides.length;
		var current = 0;
		var timer = null;
		var userPaused = reduceMotion.matches;
		var hoverPaused = false;
		var visible = true;

		// Wrapper + controls.
		var wrap = document.createElement('section');
		wrap.className = 'iium-slider-wrap';
		wrap.setAttribute('aria-roledescription', t('carousel', 'carousel'));
		wrap.setAttribute('aria-label', track.getAttribute('aria-label') || t('label', 'Highlights'));
		wrap.style.setProperty('--iium-slider-delay', delay + 'ms');
		track.parentNode.insertBefore(wrap, track);
		wrap.appendChild(track);

		var controls = document.createElement('div');
		controls.className = 'iium-slider__controls';

		var status = document.createElement('p');
		status.className = 'iium-slider__count';
		status.setAttribute('aria-live', 'off');
		status.setAttribute('aria-atomic', 'true');

		var progress = document.createElement('div');
		progress.className = 'iium-slider__progress';
		progress.setAttribute('aria-hidden', 'true');
		var bar = document.createElement('span');
		progress.appendChild(bar);

		var prev = button('iium-slider__prev', t('prev', 'Previous slide'), icons.prev);
		var toggle = button('iium-slider__toggle', '', '');
		var next = button('iium-slider__next', t('next', 'Next slide'), icons.next);

		var buttons = document.createElement('div');
		buttons.className = 'iium-slider__buttons';
		buttons.appendChild(prev);
		buttons.appendChild(toggle);
		buttons.appendChild(next);

		controls.appendChild(status);
		controls.appendChild(progress);
		controls.appendChild(buttons);
		wrap.appendChild(controls);

		slides.forEach(function (slide, i) {
			slide.setAttribute('role', 'group');
			slide.setAttribute('aria-roledescription', t('slide', 'slide'));
			slide.setAttribute('aria-label', t('of', '%1$s of %2$s').replace('%1$s', i + 1).replace('%2$s', total));
		});

		function playing() {
			return !userPaused && !hoverPaused && visible && !document.hidden;
		}

		function restartBar() {
			wrap.classList.remove('is-running');
			void bar.offsetWidth; // restart the CSS animation
			if (playing()) {
				wrap.classList.add('is-running');
			}
		}

		function schedule() {
			window.clearTimeout(timer);
			restartBar();
			if (playing()) {
				timer = window.setTimeout(function () {
					go(current + 1);
				}, delay);
			}
		}

		function render() {
			status.innerHTML = '<span class="iium-slider__current">' + pad(current + 1) + '</span><span class="iium-slider__sep">/</span>' + pad(total);
			slides.forEach(function (slide, i) {
				var active = i === current;
				slide.classList.toggle('is-active', active);
				if (active) {
					slide.removeAttribute('aria-hidden');
				} else {
					slide.setAttribute('aria-hidden', 'true');
				}
				slide.querySelectorAll('a, button, input, select, textarea').forEach(function (el) {
					if (active) {
						el.removeAttribute('tabindex');
					} else {
						el.setAttribute('tabindex', '-1');
					}
				});
			});
		}

		function renderToggle() {
			toggle.setAttribute('aria-label', userPaused ? t('play', 'Play slideshow') : t('pause', 'Pause slideshow'));
			toggle.innerHTML = userPaused ? icons.play : icons.pause;
			wrap.classList.toggle('is-paused', userPaused);
			// Announce slide changes only when the user is in control.
			status.setAttribute('aria-live', userPaused ? 'polite' : 'off');
		}

		function go(i) {
			var target = (i + total) % total;
			track.scrollTo({
				left: target * track.clientWidth * (document.dir === 'rtl' ? -1 : 1),
				behavior: reduceMotion.matches ? 'auto' : 'smooth'
			});
			setCurrent(target);
		}

		function setCurrent(i) {
			if (i === current && wrap.classList.contains('is-ready')) {
				return;
			}
			current = i;
			render();
			schedule();
		}

		// Keep the counter in step with swipes and native scrolling.
		var ticking = false;
		track.addEventListener('scroll', function () {
			if (ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				ticking = false;
				var i = Math.round(Math.abs(track.scrollLeft) / track.clientWidth);
				if (i !== current && i >= 0 && i < total) {
					current = i;
					render();
					schedule();
				}
			});
		}, { passive: true });

		prev.addEventListener('click', function () {
			go(current - 1);
		});
		next.addEventListener('click', function () {
			go(current + 1);
		});
		toggle.addEventListener('click', function () {
			userPaused = !userPaused;
			renderToggle();
			schedule();
		});

		wrap.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
				e.preventDefault();
				go(current + ((e.key === 'ArrowRight') === (document.dir !== 'rtl') ? 1 : -1));
			}
		});

		// Pause while the pointer or keyboard focus is on the slider.
		function hold(on) {
			hoverPaused = on;
			schedule();
		}
		wrap.addEventListener('mouseenter', function () {
			hold(true);
		});
		wrap.addEventListener('mouseleave', function () {
			hold(false);
		});
		wrap.addEventListener('focusin', function () {
			hold(true);
		});
		wrap.addEventListener('focusout', function (e) {
			if (!wrap.contains(e.relatedTarget)) {
				hold(false);
			}
		});

		document.addEventListener('visibilitychange', schedule);
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				visible = entries[0].isIntersecting;
				schedule();
			}, { threshold: 0.25 }).observe(wrap);
		}

		// Keep the current slide aligned after a resize.
		window.addEventListener('resize', function () {
			track.scrollTo({ left: current * track.clientWidth * (document.dir === 'rtl' ? -1 : 1), behavior: 'auto' });
		});

		render();
		renderToggle();
		wrap.classList.add('is-ready');
		schedule();
	}

	function boot() {
		document.querySelectorAll('.wp-block-gallery.iium-slider').forEach(init);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
