<?php
$leagues  = team_leagues();

$lq      = $_GET['league'] ?? null;
$active  = team_league_by_slug($leagues, is_string($lq) ? $lq : null);
$slug    = $active['slug'] ?? null;
$search  = team_search_term($_GET['q'] ?? null);
$pq      = $_GET['page'] ?? '1';

$result  = team_page(
	$active ? (int)$active['id'] : null,
	$search,
	is_string($pq) && ctype_digit($pq) ? (int)$pq : 1
);
$teams   = $result['rows'];
$pg      = $result['page'];
$pages   = $result['pages'];
?>

<div class="banner" data-banner="art">
	<div class="lg-container">
		<div class="banner-content">
			<?php component('breadcrumbs', compact('menu', 'section', 'page')); ?>
			<span class="banner-title">Teams</span>
			<span class="banner-subtitle">Search and browse every teams across the <?= e(site('brand')) ?> universe, then dive into its squad, stats, and history.</span>
		</div>
	</div>
</div>
<div class="py-3">
	<div class="lg-container">
		<?php if (!$leagues): ?>
		<p class="info-none">No teams yet.</p>
		<?php else: ?>
		<div class="row g-3">
			<div class="col-12 md-col-4 lg-col-3">
				<div class="flex flex-column g-2 tablist">
					<span class="fs-md">Select by leagues</span>
					<div aria-label="Team tabs">
						<ul class="nav-search" id="teamTabs">
							<li class="nav-item">
								<button type="button" class="nav-link<?= $active ? '' : ' active' ?>" data-href="<?= e(team_list_url(null, $search)) ?>"<?= $active ? '' : ' aria-current="true"' ?>>All</button>
							</li>
							<?php foreach ($leagues as $l):
								$on = $active && (int)$active['id'] === (int)$l['id']; ?>
							<li class="nav-item">
								<button type="button" class="nav-link<?= $on ? ' active' : '' ?>" data-href="<?= e(team_list_url($l['slug'], $search)) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= e($l['name']) ?></button>
							</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-12 md-col-8 lg-col-9">
				<div class="flex flex-column g-3">
					<div class="flex items-center justify-between g-5">
						<form id="teamSearchForm" method="get" action="<?= e(url('home', 'teams')) ?>" role="search" style="width: 100%;">
							<?php if ($slug): ?>
							<input type="hidden" name="league" value="<?= e($slug) ?>">
							<?php endif; ?>
							<label class="search-type">
								<span class="material-symbols-outlined search-icon">search</span>
								<input type="text" id="teamSearch" name="q" value="<?= e($search) ?>" placeholder="Search teams" autocomplete="off" data-min="<?= TEAM_SEARCH_MIN ?>">
								<a class="search-clear" id="teamSearchClear" role="button" href="<?= e(team_list_url($slug)) ?>" aria-label="Clear search" title="Clear"<?= $search === '' ? ' hidden' : '' ?>>
									<i class="fa-solid fa-circle-xmark"></i>
								</a>
							</label>
						</form>
					</div>
					<div class="team-list-layout">
						<div id="teamResults">
							<?php if (!$teams): ?>
							<p class="info-none">No teams found.</p>
							<?php else: ?>
							<div class="team-list-grid">
								<?php foreach ($teams as $t): ?>
								<?php component('card-teams', compact('t')); ?>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>
						<?php if ($pages > 1): ?>
						<nav aria-label="Team Page" id="teamPagination">
							<ul class="page-number">
								<li class="page-item<?= $pg <= 1 ? ' disabled' : '' ?>">
									<?php if ($pg > 1): ?>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $pg - 10)) ?>" aria-label="Previous">
										<span aria-hidden="true">&laquo;</span>
									</a>
									<?php else: ?>
									<span class="page-link" aria-hidden="true">&laquo;</span>
									<?php endif; ?>
								</li>
								<?php foreach (team_page_window($pg, $pages) as $n): ?>
									<?php if ($n === null): ?>
								<li class="page-item disabled"><span class="page-link">&hellip;</span></li>
									<?php else: ?>
								<li class="page-item<?= $n === $pg ? ' active' : '' ?>"<?= $n === $pg ? ' aria-current="page"' : '' ?>>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $n)) ?>"><?= $n ?></a>
								</li>
									<?php endif; ?>
								<?php endforeach; ?>
								<li class="page-item<?= $pg >= $pages ? ' disabled' : '' ?>">
									<?php if ($pg < $pages): ?>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $pg + 10)) ?>" aria-label="Next">
										<span aria-hidden="true">&raquo;</span>
									</a>
									<?php else: ?>
									<span class="page-link" aria-hidden="true">&raquo;</span>
									<?php endif; ?>
								</li>
							</ul>
						</nav>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>

<script>
(function () {
	'use strict';

	if (window.__teamListBound) return;
	window.__teamListBound = true;

	function init() {
		const tabs    = document.getElementById('teamTabs');
		const results = document.getElementById('teamResults');
		const form    = document.getElementById('teamSearchForm');
		const input   = document.getElementById('teamSearch');
		const clear   = document.getElementById('teamSearchClear');

		if (!tabs || !results) {
			if (tabs || results) console.warn('[teams.js] #' + (tabs ? 'teamResults' : 'teamTabs') + ' not found; check id on list.php');
			return;
		}

		const REGIONS = [tabs, results];
		const MIN     = parseInt(input && input.dataset.min, 10) || 4;
		const DELAY   = 350;

		let ctrl   = null;
		let timer  = null;
		let wanted = currentQ();

		function currentQ() {
			return new URL(location.href).searchParams.get('q') || '';
		}

		function term(v) {
			v = v.replace(/\s+/g, ' ').trim();
			return Array.from(v).length >= MIN ? v : '';
		}

		function canon(href) {
			const u = new URL(href, location.href);
			u.searchParams.sort();
			return u.pathname + '?' + u.searchParams.toString();
		}

		function plainClick(e) {
			return e.button === 0 && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
		}

		function syncClear() {
			if (clear && input) clear.hidden = term(input.value) === '';
		}

		function revealActiveTab() {
			const a = tabs.querySelector('.nav-link.active');
			if (a) a.scrollIntoView({ block: 'nearest', inline: 'center' });
		}

		function syncPagination(doc) {
			const cur  = document.getElementById('teamPagination');
			const next = doc.getElementById('teamPagination');
			if (next && cur) cur.replaceWith(next);
			else if (next)   results.after(next);
			else if (cur)    cur.remove();
		}

		async function go(href, mode, toTop) {
			const url = new URL(href, location.href);

			if (ctrl) ctrl.abort();
			const mine = ctrl = new AbortController();
			results.setAttribute('aria-busy', 'true');

			try {
				const res = await fetch(url, { signal: mine.signal });
				if (!res.ok) throw new Error('HTTP ' + res.status);

				const doc   = new DOMParser().parseFromString(await res.text(), 'text/html');
				const fresh = REGIONS.map(function (el) { return doc.getElementById(el.id); });
				if (fresh.some(function (f) { return !f; })) throw new Error('page not found');

				REGIONS.forEach(function (el, i) { el.replaceChildren(...fresh[i].childNodes); });
				syncPagination(doc);

				if (mode === 'push')         history.pushState(null, '', url);
				else if (mode === 'replace') history.replaceState(null, '', url);

				revealActiveTab();
				if (toTop) window.scrollTo({ top: 0 });
			} catch (err) {
				if (err.name === 'AbortError') return;
				location.href = url;
			} finally {
				if (ctrl === mine) results.removeAttribute('aria-busy');
			}
		}

		tabs.addEventListener('click', function (e) {
			const btn = e.target.closest('button.nav-link');
			if (!btn || !tabs.contains(btn) || !btn.dataset.href) return;
			if (canon(btn.dataset.href) === canon(location.href)) return;

			tabs.querySelectorAll('.nav-link').forEach(function (x) {
				const on = x === btn;
				x.classList.toggle('active', on);
				if (on) x.setAttribute('aria-current', 'true'); else x.removeAttribute('aria-current');
			});
			go(btn.dataset.href, 'push', false);
		});

		document.addEventListener('click', function (e) {
			const a = e.target.closest('#teamPagination a.page-link');
			if (!a || e.defaultPrevented || !plainClick(e)) return;

			e.preventDefault();
			if (canon(a.href) === canon(location.href)) return;
			go(a.href, 'push', true);
		});

		function search() {
			clearTimeout(timer);
			const t = term(input.value);
			if (t === wanted) return;
			wanted = t;

			const u = new URL(location.href);
			if (t) u.searchParams.set('q', t); else u.searchParams.delete('q');
			u.searchParams.delete('page');
			go(u, 'replace', false);
		}

		if (form && input) {
			input.addEventListener('input', function () {
				syncClear();
				clearTimeout(timer);
				timer = setTimeout(search, DELAY);
			});

			form.addEventListener('submit', function (e) {
				e.preventDefault();
				search();
			});

			if (clear) {
				clear.addEventListener('click', function (e) {
					if (e.defaultPrevented || !plainClick(e)) return;
					e.preventDefault();
					input.value = '';
					syncClear();
					search();
					input.focus();
				});
			}
		}

		addEventListener('popstate', function () {
			wanted = currentQ();
			if (input) { input.value = wanted; syncClear(); }
			go(location.href, 'none', false);
		});

		syncClear();
		revealActiveTab();
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
</script>