(() => {
	'use strict';

	const OPEN = 'is-open';

	const getMenu = (btn) => {
		const scope = btn.closest('.selector') || document;
		return [...scope.querySelectorAll('.selector-menu')]
		.find((m) => m.dataset.selection === btn.dataset.selector) || null;
	};
	const getButton = (menu) => {
		const scope = menu.closest('.selector') || document;
		return [...scope.querySelectorAll('[data-selector]')]
		.find((b) => b.dataset.selector === menu.dataset.selection) || null;
	};

	function place(menu) {
		const btn = getButton(menu);
		if (!btn) return;

		const pad = 8;
		const gap = 6;
		const vw = document.documentElement.clientWidth;
		const vh = document.documentElement.clientHeight;

		menu.classList.remove('is-up');
		menu.style.removeProperty('--shift-x');

		const b = btn.getBoundingClientRect();
		const need = menu.offsetHeight + gap + pad;
		const below = vh - b.bottom;
		const above = b.top;
		if (below < need && above > below) menu.classList.add('is-up');

		const r = menu.getBoundingClientRect();
		let dx = 0;
		if (r.right > vw - pad) dx = (vw - pad) - r.right;
		if (r.left + dx < pad)  dx = pad - r.left;
		if (dx) menu.style.setProperty('--shift-x', dx + 'px');
	}

	function setOpen(menu, state) {
		if (state) place(menu);
		menu.classList.toggle(OPEN, state);
		const btn = getButton(menu);
		if (btn) btn.setAttribute('aria-expanded', String(state));
	}

	function closeAll(except) {
		document.querySelectorAll('.selector-menu.' + OPEN).forEach((m) => {
			if (m !== except) setOpen(m, false);
		});
	}

	document.addEventListener('click', (e) => {
		const btn = e.target.closest('[data-selector]');
		if (btn) {
			const menu = getMenu(btn);
			if (!menu) return;
			const willOpen = !menu.classList.contains(OPEN);
			closeAll(menu);
			setOpen(menu, willOpen);
			return;
		}

		const menu = e.target.closest('.selector-menu');
		if (menu) {
			if (e.target.closest('.selector-item')) setOpen(menu, false);
			return;
		}

		closeAll();
	}, true);

	document.addEventListener('keydown', (e) => {
		if (e.key !== 'Escape') return;
		const menus = [...document.querySelectorAll('.selector-menu.' + OPEN)];
		if (!menus.length) return;
		menus.forEach((m) => setOpen(m, false));
		const btn = getButton(menus[0]);
		if (btn) btn.focus();
	});

	addEventListener('resize', () => {
		document.querySelectorAll('.selector-menu.' + OPEN).forEach(place);
	});

	document.querySelectorAll('[data-selector]').forEach((b) => {
		b.setAttribute('aria-expanded', 'false');
	});
})();