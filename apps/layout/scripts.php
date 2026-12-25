<script src="<?= asset('./js/default.js') ?>" defer></script>
<script>
	(function () {
		var root = document.documentElement;
		var mq = matchMedia('(prefers-color-scheme: dark)');
		var label = document.getElementById('theme-selected');
		var icon = document.getElementById('theme-selectedIcon');

		function getPref() {
			try { return localStorage.getItem('theme') || 'auto'; } catch (e) { return 'auto'; }
		}

		function apply(pref) {
			var dark = pref === 'dark' || (pref === 'auto' && mq.matches);
			root.setAttribute('data-theme-pref', pref);
			root.style.colorScheme = dark ? 'dark' : 'light';
			document.querySelectorAll('[data-theme-value]').forEach(function (el) {
				var on = el.dataset.themeValue === pref;
				el.classList.toggle('active', on);
				if (on) {
					el.setAttribute('aria-current', 'true');
				} else {
					el.removeAttribute('aria-current');
				}
			});
		}

		document.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-theme-value]');
			if (!btn) return;
			var pref = btn.dataset.themeValue;
			try { localStorage.setItem('theme', pref); } catch (err) {}
			apply(pref);
		});

		mq.addEventListener('change', function () {
			if (getPref() === 'auto') apply('auto');
		});

		addEventListener('storage', function (e) {
			if (e.key === 'theme') apply(e.newValue || 'auto');
		});

		addEventListener('pageshow', function (e) {
			if (e.persisted) apply(getPref());
		});

		apply(getPref());
	})();
</script>

<script>
	(function () {
		var header = document.querySelector('.header-content');
		var button = header.querySelector('.menu-expanded-button');
		var menu = header.querySelector('.menu-expanded');
		var panel = menu.querySelector('.menu-expanded-panel');
		var collapse = matchMedia('(width < 480px)');
		panel.tabIndex = -1;

		function setOpen(open) {
			button.setAttribute('aria-expanded', String(open));

			Array.from(document.body.children).forEach(function (el) {
				if (el !== header) el.inert = open;
			});
			var drawer = open && !collapse.matches;
			header.querySelector('.grid').inert = drawer;
			if (drawer) panel.focus({ preventScroll: true });
		}

		function close() {
			setOpen(false);
			button.focus();
		}

		button.addEventListener('click', function () {
			setOpen(button.getAttribute('aria-expanded') !== 'true');
		});

		menu.addEventListener('click', function (e) {
			if (e.target === menu || e.target.closest('.menu-expanded-close')) close();
			else if (e.target.closest('a')) setOpen(false);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') close();
		});

		collapse.addEventListener('change', function () {
			setOpen(false);
		});
	})();
</script>

<script>
	(() => {
	const header = document.querySelector('.header-content');
	const grid = header && header.querySelector(':scope > .grid');
	if (!header || !grid) return;

	const desktop = matchMedia('(min-width: 768px)');
	let navHeight = header.offsetHeight;
	let queued = false;

	function apply() {
		queued = false;
		const scrolled = scrollY >= navHeight;
		const wide = scrolled && desktop.matches;
		header.classList.toggle('is-scrolled', scrolled);
		grid.classList.toggle('fl-container', wide);
		grid.classList.toggle('lg-container', !wide);
	}

	function request() {
		if (queued) return;
		queued = true;
		requestAnimationFrame(apply);
	}

	new ResizeObserver(() => {
		navHeight = header.offsetHeight;
		request();
	}).observe(header);

	addEventListener('scroll', request, { passive: true });
	desktop.addEventListener('change', request);
	addEventListener('pageshow', request);
	apply();
})();
</script>

<script>
(() => {
	const header = document.querySelector('.header-content');
	const grid = header && header.querySelector(':scope > .grid');
	const navbar = grid && grid.querySelector('.navbar');
	const more = navbar && navbar.querySelector('.nav-more');
	if (!navbar || !more) return;

	const moreBtn = more.querySelector('[data-selector]');
	const moreMenu = more.querySelector('.selector-menu');
	const brandMenu = grid.querySelector('.brand-menu');
	const widget = grid.querySelector('.widget');
	const desktop = matchMedia('(min-width: 768px)');

	const px = (v) => parseFloat(v) || 0;
	const sum = (a) => a.reduce((s, n) => s + n, 0);

	const span = (el) => {
		const r = [...el.children].map((c) => c.getBoundingClientRect()).filter((b) => b.width);
		return r.length ? Math.max(...r.map((b) => b.right)) - Math.min(...r.map((b) => b.left)) : 0;
	};

	let last = null;

	let ready = false;

	const motion = matchMedia('(prefers-reduced-motion: no-preference)');
	const duration = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--duration-250')) * 1000 || 250;

	const fadeIn = (el, slide = 0) => {
		if (!motion.matches) return;
		el.animate(
			{ opacity: [0, 1], transform: [`translateX(${slide}px)`, 'none'] },
			{ duration, easing: 'ease-out' }
		);
	};

	function syncMenu(rest) {
		const nodes = rest.map((el) => {
			const src = el.querySelector('.nav-link');
			const a = src.cloneNode(true);
			a.className = 'selector-item' + (src.classList.contains('active') ? ' active' : '');
			a.removeAttribute('id');
			return a;
		});
		const html = nodes.map((n) => n.outerHTML).join('');
		if (html === last) return;
		last = html;

		moreMenu.replaceChildren(...nodes);
		moreBtn.classList.toggle('active', nodes.some((n) => n.classList.contains('active')));

		if (!nodes.length) {
			moreMenu.classList.remove('is-open');
			moreBtn.setAttribute('aria-expanded', 'false');
		}
	}

	function fit() {
		const items = [...navbar.querySelectorAll(':scope > .nav-item:not(.nav-more)')];
		const hideFrom = (n) => items.forEach((el, i) => el.classList.toggle('is-overflow', i >= n));

		const was = items.map((el) => el.classList.contains('is-overflow'));
		const moreWas = navbar.classList.contains('has-overflow');

		if (!desktop.matches || !items.length) {
			hideFrom(items.length);
			navbar.classList.remove('has-overflow');
			syncMenu([]);
			return;
		}

		navbar.classList.add('has-overflow');
		hideFrom(items.length);

		const cs = getComputedStyle(navbar);
		const gap = px(cs.columnGap);
		const chrome = px(cs.paddingLeft) + px(cs.paddingRight) + px(cs.borderLeftWidth) + px(cs.borderRightWidth);
		const w = items.map((el) => el.getBoundingClientRect().width);
		const moreW = more.getBoundingClientRect().width;

		hideFrom(0);
		const gs = getComputedStyle(grid);
		const inner = grid.clientWidth - px(gs.paddingLeft) - px(gs.paddingRight);
		const side = Math.max(span(brandMenu), span(widget));

		const budget = inner - 2 * (side + px(gs.columnGap));

		const plain = (n) => chrome + sum(w.slice(0, n)) + gap * Math.max(0, n - 1);
		const withMore = (n) => chrome + sum(w.slice(0, n)) + moreW + gap * n;

		let n = items.length;
		if (plain(n) > budget) {
			n--;
			while (n > 0 && withMore(n) > budget) n--;
		}

		navbar.classList.toggle('has-overflow', n < items.length);
		hideFrom(n);
		syncMenu(items.slice(n));

		if (ready) {
			items.forEach((el, i) => { if (i < n && was[i]) fadeIn(el); });
			if (n < items.length && !moreWas) fadeIn(more, 8);
		}
		ready = true;
	}

	const ro = new ResizeObserver(fit);
	[grid, navbar, widget, ...brandMenu.children].forEach((el) => ro.observe(el));

	desktop.addEventListener('change', fit);
	if (document.fonts) {
		document.fonts.ready.then(fit);
		document.fonts.addEventListener('loadingdone', fit);
	}
	fit();
})();
</script>