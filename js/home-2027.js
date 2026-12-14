/* Word of [South] — Homepage 2027: menu toggle and zoom section. */
(function () {
	'use strict';

	// Mobile / tablet menu
	var toggle = document.querySelector('.w27-menu-toggle');
	var menu = document.getElementById('w27-menu');
	if (toggle && menu) {
		var setOpen = function (open) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			menu.classList.toggle('is-open', open);
		};
		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
				setOpen(false);
				toggle.focus();
			}
		});
		window.matchMedia('(min-width: 1240px)').addEventListener('change', function (mq) {
			if (mq.matches) { setOpen(false); }
		});
	}

	// Zoom section: the framed photo grows to full-bleed as the section scrolls past.
	var zoom = document.querySelector('[data-w27-zoom]');
	if (!zoom || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

	var ticking = false;
	var active = false;
	var ease = function (t) { return 1 - Math.pow(1 - t, 3); };

	var update = function () {
		ticking = false;
		var rect = zoom.getBoundingClientRect();
		var travel = rect.height - window.innerHeight;
		var t = travel > 0 ? Math.min(Math.max(-rect.top / travel, 0), 1) : 1;
		// Hold the full-bleed state for the last fifth of the scroll.
		zoom.style.setProperty('--p', ease(Math.min(t / 0.8, 1)).toFixed(4));
	};
	var onScroll = function () {
		if (active && !ticking) { ticking = true; window.requestAnimationFrame(update); }
	};

	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			active = entries[0].isIntersecting;
			if (active) { onScroll(); }
		}).observe(zoom);
	} else {
		active = true;
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	update();
})();
