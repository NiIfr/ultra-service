(function () {
	'use strict';

	var config = window.UltraDocs || {};
	var i18n = config.i18n || {};

	function normalize(value) {
		return String(value || '')
			.toLowerCase()
			.replace(/\u064A/g, '\u06CC')
			.replace(/\u0643/g, '\u06A9')
			.replace(/[\u06F0-\u06F9]/g, function (d) {
				return String(d.charCodeAt(0) - 0x06F0);
			})
			.replace(/[\u0660-\u0669]/g, function (d) {
				return String(d.charCodeAt(0) - 0x0660);
			})
			.replace(/[\u064B-\u065F\u0670]/g, '')
			.replace(/[\u200C\u200F\u200E]/g, ' ')
			.replace(/\s+/g, ' ')
			.trim();
	}

	var indexPromise = null;

	function loadIndex() {
		if (indexPromise) {
			return indexPromise;
		}

		var url = config.indexUrl + (config.indexUrl.indexOf('?') === -1 ? '?' : '&') + 'v=' + encodeURIComponent(config.version || '1');

		indexPromise = fetch(url, { credentials: 'same-origin' })
			.then(function (response) {
				if (!response.ok) {
					throw new Error('index');
				}
				return response.json();
			})
			.then(function (items) {
				return items.map(function (item) {
					return {
						title: item.t,
						url: item.u,
						cat: item.c,
						nTitle: normalize(item.t),
						nText: normalize(item.x)
					};
				});
			});

		indexPromise.catch(function () {
			indexPromise = null;
		});

		return indexPromise;
	}

	function search(index, query) {
		var tokens = normalize(query).split(' ').filter(Boolean);
		if (!tokens.length) {
			return [];
		}

		var scored = [];
		index.forEach(function (item) {
			var score = 0;
			for (var i = 0; i < tokens.length; i++) {
				var inTitle = item.nTitle.indexOf(tokens[i]);
				var inText = item.nText.indexOf(tokens[i]);
				if (inTitle === -1 && inText === -1) {
					return;
				}
				score += inTitle === -1 ? 1 : (inTitle === 0 ? 5 : 3);
			}
			scored.push({ item: item, score: score });
		});

		scored.sort(function (a, b) {
			return b.score - a.score;
		});

		return scored.slice(0, 8).map(function (entry) {
			return entry.item;
		});
	}

	function initSearch(box) {
		var input = box.querySelector('.docs-search-input');
		var list = box.querySelector('.docs-search-results');
		var status = box.querySelector('[data-docs-status]');
		var timer = null;

		if (!input || !list) {
			return;
		}

		function close() {
			list.hidden = true;
			list.textContent = '';
		}

		function render(results) {
			list.textContent = '';

			if (!results.length) {
				var empty = document.createElement('li');
				empty.className = 'docs-result-empty';
				empty.textContent = i18n.noResults || '';
				list.appendChild(empty);
			}

			results.forEach(function (item) {
				var li = document.createElement('li');
				var a = document.createElement('a');
				a.href = item.url;
				a.textContent = item.title;
				if (item.cat) {
					var cat = document.createElement('span');
					cat.className = 'docs-result-cat';
					cat.textContent = item.cat;
					a.appendChild(cat);
				}
				li.appendChild(a);
				list.appendChild(li);
			});

			list.hidden = false;

			if (status) {
				status.textContent = results.length ? results.length + ' ' + (i18n.results || '') : (i18n.noResults || '');
			}
		}

		function run() {
			var query = input.value;
			if (!normalize(query)) {
				close();
				return;
			}

			loadIndex().then(function (index) {
				if (input.value === query) {
					render(search(index, query));
				}
			}).catch(function () {
				if (status) {
					status.textContent = i18n.error || '';
				}
			});
		}

		input.addEventListener('focus', loadIndex, { once: true });

		input.addEventListener('input', function () {
			clearTimeout(timer);
			timer = setTimeout(run, 120);
		});

		input.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowDown') {
				var first = list.querySelector('a');
				if (first) {
					event.preventDefault();
					first.focus();
				}
			} else if (event.key === 'Escape') {
				close();
			}
		});

		list.addEventListener('keydown', function (event) {
			var links = Array.prototype.slice.call(list.querySelectorAll('a'));
			var position = links.indexOf(document.activeElement);

			if (event.key === 'ArrowDown' && position < links.length - 1) {
				event.preventDefault();
				links[position + 1].focus();
			} else if (event.key === 'ArrowUp') {
				event.preventDefault();
				if (position > 0) {
					links[position - 1].focus();
				} else {
					input.focus();
				}
			} else if (event.key === 'Escape') {
				close();
				input.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (!box.contains(event.target)) {
				close();
			}
		});
	}

	function initToc() {
		var links = document.querySelectorAll('.docs-toc a[href^="#"]');
		if (!links.length || !('IntersectionObserver' in window)) {
			return;
		}

		var byId = {};
		var headings = [];
		Array.prototype.forEach.call(links, function (link) {
			var id = decodeURIComponent(link.getAttribute('href').slice(1));
			var heading = document.getElementById(id);
			if (heading) {
				byId[id] = link;
				headings.push(heading);
			}
		});

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				Object.keys(byId).forEach(function (id) {
					byId[id].classList.toggle('is-active', id === entry.target.id);
				});
			});
		}, { rootMargin: '-90px 0px -65% 0px' });

		headings.forEach(function (heading) {
			observer.observe(heading);
		});
	}

	function activateTab(root, tab) {
		var tabs = root.querySelectorAll('[role="tab"]');
		var panels = root.querySelectorAll('[role="tabpanel"]');
		var target = tab.getAttribute('aria-controls');

		Array.prototype.forEach.call(tabs, function (item) {
			var selected = item === tab;
			item.setAttribute('aria-selected', selected ? 'true' : 'false');
			item.tabIndex = selected ? 0 : -1;
			item.classList.toggle('is-active', selected);
		});

		Array.prototype.forEach.call(panels, function (panel) {
			var match = panel.id === target;
			panel.hidden = !match;
			panel.classList.toggle('is-active', match);
		});

		var slug = tab.getAttribute('data-docs-tab');
		if (slug && window.history && window.history.replaceState) {
			try {
				var url = new URL(window.location.href);
				url.searchParams.set('product', slug);
				window.history.replaceState({}, '', url);
			} catch (e) {
				// Ignore URL API failures in older browsers.
			}
		}
	}

	function initTabs(root) {
		var tabs = root.querySelectorAll('[role="tab"]');
		if (!tabs.length) {
			return;
		}

		Array.prototype.forEach.call(tabs, function (tab, index) {
			tab.addEventListener('click', function () {
				activateTab(root, tab);
			});

			tab.addEventListener('keydown', function (event) {
				var key = event.key;
				var next = null;

				if (key === 'ArrowLeft' || key === 'ArrowRight') {
					event.preventDefault();
					var delta = key === 'ArrowLeft' ? 1 : -1; // RTL: Left moves forward.
					next = tabs[(index + delta + tabs.length) % tabs.length];
				} else if (key === 'Home') {
					event.preventDefault();
					next = tabs[0];
				} else if (key === 'End') {
					event.preventDefault();
					next = tabs[tabs.length - 1];
				}

				if (next) {
					next.focus();
					activateTab(root, next);
				}
			});
		});

		var initial = null;
		try {
			var params = new URLSearchParams(window.location.search);
			var wanted = params.get('product');
			if (wanted) {
				Array.prototype.some.call(tabs, function (candidate) {
					if (candidate.getAttribute('data-docs-tab') === wanted) {
						initial = candidate;
						return true;
					}
					return false;
				});
			}
		} catch (e) {
			initial = null;
		}

		if (!initial) {
			initial = root.querySelector('[role="tab"][aria-selected="true"]') || tabs[0];
		}

		activateTab(root, initial);
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-docs-search]'), initSearch);
	Array.prototype.forEach.call(document.querySelectorAll('[data-docs-tabs]'), initTabs);
	initToc();
})();
