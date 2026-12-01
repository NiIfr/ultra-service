(function () {
	'use strict';

	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('site-navigation');

	if (!toggle || !nav) {
		return;
	}

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}

	toggle.addEventListener('click', function () {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			setOpen(false);
			toggle.focus();
		}
	});

	document.addEventListener('click', function (event) {
		if (!nav.contains(event.target) && !toggle.contains(event.target)) {
			setOpen(false);
		}
	});
})();
