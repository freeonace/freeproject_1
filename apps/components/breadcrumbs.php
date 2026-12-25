<?php
$aria = $aria ?? 'Page path';
$current = $current ?? null;

if (empty($items) && isset($menu, $section)) {
	$sections = $menu['sections'] ?? [];
	$groups   = $menu['groups'] ?? [];
	$page     = $page ?? null;
	$items    = [];

	if (isset($sections[$section])) {
		$sec  = $sections[$section];
		$subs = $groups[$sec['group'] ?? ''] ?? [];

		if ($section !== 'home') $items[] = ['label' => 'Home', 'url' => url('home')];
		$items[] = ['label' => $sec['label'] ?? ucfirst($section), 'url' => url($section)];
		if ($page !== null && isset($subs[$page])) {
			$items[] = $current !== null ? ['label' => $subs[$page], 'url' => url($section, $page)] : ['label' => $subs[$page]];
			if ($current !== null) $items[] = ['label' => $current];
		}
	}
}

$items = array_values($items ?? []);
if (count($items) < 2) return;

$last = count($items) - 1;
?>
<nav aria-label="<?= e($aria) ?>">
	<ol class="path">
	<?php foreach ($items as $i => $it):
		$label = $it['label'] ?? $it[0] ?? '';
		$href  = $it['url']   ?? $it[1] ?? null; ?>
		<?php if ($i === $last || !$href): ?>
		<li class="path-item"<?= $i === $last ? ' aria-current="page"' : '' ?>>
			<span class="path-active"><?= e($label) ?></span>
		</li>
		<?php else: ?>
		<li class="path-item">
			<a class="path-link" href="<?= e($href) ?>"><?= e($label) ?></a>
		</li>
		<?php endif; ?>
	<?php endforeach; ?>
	</ol>
</nav>