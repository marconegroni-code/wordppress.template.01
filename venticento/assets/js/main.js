/**
 * VENTICENTO — main.js
 *
 * 1. Header dropdown menus
 * 2. Search bar toggle
 * 3. Filter bar dropdowns (archive)
 * 4. ToC builder + scroll spy (single article)
 * 5. Load more (Latest articles — AJAX)
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initDropdowns();
		initSearch();
		initFilters();
		initToc();
		initLoadMore();
	});

	/* ----------------------------------------------------------------------
	 * 1. Header dropdown menus
	 * -------------------------------------------------------------------- */
	function initDropdowns() {
		var wraps = document.querySelectorAll('.vc-header__dropdown-wrap');
		if (!wraps.length) {
			return;
		}

		wraps.forEach(function (wrap) {
			var btn = wrap.querySelector('.vc-header__dropdown');
			if (!btn) {
				return;
			}
			btn.addEventListener('click', function (e) {
				e.stopPropagation();
				var isOpen = wrap.classList.contains('is-open');
				closeAllDropdowns();
				if (!isOpen) {
					wrap.classList.add('is-open');
					btn.setAttribute('aria-expanded', 'true');
				}
			});
		});

		document.addEventListener('click', closeAllDropdowns);
	}

	function closeAllDropdowns() {
		document.querySelectorAll('.vc-header__dropdown-wrap.is-open').forEach(function (wrap) {
			wrap.classList.remove('is-open');
			var btn = wrap.querySelector('.vc-header__dropdown');
			if (btn) {
				btn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ----------------------------------------------------------------------
	 * 2. Search bar toggle
	 * -------------------------------------------------------------------- */
	function initSearch() {
		var btn = document.querySelector('.vc-header__search');
		var bar = document.querySelector('.vc-header__searchbar');
		if (!btn || !bar) {
			return;
		}
		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			var hidden = bar.hasAttribute('hidden');
			if (hidden) {
				bar.removeAttribute('hidden');
				var input = bar.querySelector('input[type="search"]');
				if (input) {
					input.focus();
				}
			} else {
				bar.setAttribute('hidden', '');
			}
		});
	}

	/* ----------------------------------------------------------------------
	 * 3. Filter bar dropdowns (archive)
	 * -------------------------------------------------------------------- */
	function initFilters() {
		var filters = document.querySelectorAll('.vc-filter');
		if (!filters.length) {
			return;
		}

		filters.forEach(function (filter) {
			var toggle = filter.querySelector('.vc-filter__toggle');
			if (!toggle) {
				return;
			}
			toggle.addEventListener('click', function (e) {
				e.stopPropagation();
				var isOpen = filter.classList.contains('is-open');
				closeAllFilters();
				if (!isOpen) {
					filter.classList.add('is-open');
					toggle.setAttribute('aria-expanded', 'true');
				}
			});
		});

		document.addEventListener('click', closeAllFilters);
	}

	function closeAllFilters() {
		document.querySelectorAll('.vc-filter.is-open').forEach(function (filter) {
			filter.classList.remove('is-open');
			var toggle = filter.querySelector('.vc-filter__toggle');
			if (toggle) {
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ----------------------------------------------------------------------
	 * 4. ToC builder + scroll spy (single article)
	 * -------------------------------------------------------------------- */
	function initToc() {
		var list = document.getElementById('vc-toc-list');
		var body = document.querySelector('.vc-article-body');
		if (!list || !body) {
			return;
		}

		var headings = body.querySelectorAll('h2');
		if (!headings.length) {
			var sidebar = document.querySelector('.vc-single-sidebar');
			if (sidebar) {
				var nav = sidebar.querySelector('.vc-toc');
				if (nav) {
					nav.style.display = 'none';
				}
			}
			return;
		}

		var items = [];
		headings.forEach(function (h, i) {
			if (!h.id) {
				h.id = 'vc-section-' + i;
			}
			var li = document.createElement('li');
			var a = document.createElement('a');
			a.href = '#' + h.id;
			a.textContent = h.textContent;
			a.addEventListener('click', function (e) {
				e.preventDefault();
				h.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
			li.appendChild(a);
			list.appendChild(li);
			items.push(li);
		});

		if (!('IntersectionObserver' in window)) {
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						var idx = Array.prototype.indexOf.call(headings, entry.target);
						items.forEach(function (li) {
							li.classList.remove('is-active');
						});
						if (items[idx]) {
							items[idx].classList.add('is-active');
						}
					}
				});
			},
			{ rootMargin: '0px 0px -70% 0px', threshold: 0 }
		);

		headings.forEach(function (h) {
			observer.observe(h);
		});
	}

	/* ----------------------------------------------------------------------
	 * 5. Load more (Latest articles — AJAX)
	 * -------------------------------------------------------------------- */
	function initLoadMore() {
		var btn = document.getElementById('vc-load-more');
		var grid = document.getElementById('vc-latest-grid');
		if (!btn || !grid || typeof venticentoData === 'undefined') {
			return;
		}

		btn.addEventListener('click', function () {
			var page = parseInt(btn.getAttribute('data-page'), 10) || 1;
			var nextPage = page + 1;
			var perPage = parseInt(grid.getAttribute('data-per-page'), 10) || 6;
			var offset = parseInt(grid.getAttribute('data-offset'), 10) || 0;

			btn.disabled = true;

			var body = new URLSearchParams();
			body.append('action', 'venticento_load_more');
			body.append('nonce', venticentoData.nonce);
			body.append('page', nextPage);
			body.append('per_page', perPage);
			body.append('offset', offset);

			fetch(venticentoData.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString()
			})
				.then(function (res) {
					return res.text();
				})
				.then(function (text) {
					// The handler returns markup followed by a JSON line for has_more.
					var jsonStart = text.lastIndexOf('{');
					var html = text;
					var hasMore = false;

					if (jsonStart !== -1) {
						try {
							var meta = JSON.parse(text.slice(jsonStart));
							if (typeof meta.has_more !== 'undefined') {
								html = text.slice(0, jsonStart);
								hasMore = meta.has_more;
							}
						} catch (err) {
							/* keep full html */
						}
					}

					var temp = document.createElement('div');
					temp.innerHTML = html.trim();
					while (temp.firstChild) {
						grid.appendChild(temp.firstChild);
					}

					btn.setAttribute('data-page', nextPage);
					btn.disabled = false;

					if (!hasMore) {
						btn.style.display = 'none';
					}
				})
				.catch(function () {
					btn.disabled = false;
				});
		});
	}
})();
