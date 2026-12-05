/**
 * IIUM 2021 – lite YouTube embeds (`iium-lite-video`, see functions.php).
 * Swaps the thumbnail link for the youtube-nocookie player on click.
 */
(function () {
	'use strict';

	document.querySelectorAll('.iium-video[data-video-id]').forEach(function (fig) {
		var link = fig.querySelector('.iium-video__poster');
		var img = link && link.querySelector('img');
		if (!link) {
			return;
		}

		// maxresdefault doesn't exist for every video: fall back to hqdefault.
		if (img) {
			var useFallback = function () {
				if (img.dataset.fallback && img.src !== img.dataset.fallback) {
					img.src = img.dataset.fallback;
				}
			};
			img.addEventListener('error', useFallback);
			img.addEventListener('load', function () {
				if (img.naturalWidth > 0 && img.naturalWidth <= 120) {
					useFallback(); // YouTube's grey placeholder
				}
			});
		}

		link.addEventListener('click', function (e) {
			if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) {
				return; // let people open YouTube in a new tab
			}
			e.preventDefault();
			var title = link.querySelector('.iium-video__title');
			var iframe = document.createElement('iframe');
			iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(fig.dataset.videoId) + '?autoplay=1&rel=0&playsinline=1';
			iframe.title = title ? title.textContent : 'YouTube video';
			iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
			iframe.allowFullscreen = true;
			iframe.referrerPolicy = 'strict-origin-when-cross-origin';
			iframe.className = 'iium-video__frame';
			link.replaceWith(iframe);
			fig.classList.add('is-playing');
			iframe.focus();
		});
	});
})();
