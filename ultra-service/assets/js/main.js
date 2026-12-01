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

(function () {
	'use strict';

	var groups = document.querySelectorAll('[data-us-filter-group]');
	groups.forEach(function (group) {
		var name = group.getAttribute('data-us-filter-group');
		var list = document.querySelector('[data-us-filter-list="' + name + '"]');
		if (!list) {
			return;
		}
		var buttons = group.querySelectorAll('[data-us-filter]');
		var items = list.querySelectorAll('[data-us-category]');

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var value = btn.getAttribute('data-us-filter');
				buttons.forEach(function (other) {
					var active = other === btn;
					other.classList.toggle('is-active', active);
					other.setAttribute('aria-pressed', active ? 'true' : 'false');
				});
				items.forEach(function (item) {
					var match = value === 'all' || item.getAttribute('data-us-category') === value;
					item.classList.toggle('is-hidden', !match);
				});
			});
		});
	});
})();
