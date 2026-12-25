<?php
function resolve(array $menu, string $route): ?array {
	$parts = array_values(array_filter(explode('/', trim($route, '/')), 'strlen'));
	if (count($parts) > 7) return null;

	$section = $parts[0] ?? 'home';
	$page    = $parts[1] ?? null;
	$args    = array_slice($parts, 2);

	if (!isset($menu['sections'][$section])) return null;
	$group = $menu['sections'][$section]['group'];
	$subs  = $menu['groups'][$group];

	if ($page !== null && !isset($subs[$page])) return null;
	if (count($args) > ($menu['args']["$group/$page"] ?? 0)) return null;

	$name = $page ?? 'index';
	$file = null;
	foreach ([APP . "/pages/$section/$name.php", APP . "/pages/$group/$name.php"] as $candidate) {
		if (is_file($candidate)) { $file = $candidate; break; }
	}
	if ($file === null) return null;

	return [
		'section' => $section, 'page' => $page, 'group' => $group,
		'args'    => $args,
		'file'    => $file,
		'title'   => $menu['sections'][$section]['label'] . ($page ? ' - ' . $subs[$page] : ''),
	];
}

function not_found(array $menu, string $uri): array {
	$parts   = array_values(array_filter(explode('/', trim($uri, '/')), 'strlen'));
	$section = $parts[0] ?? '';
	$sec     = $menu['sections'][$section] ?? null;

	$route = [
		'section' => 'landing', 'page' => null, 'group' => null,
		'file'    => APP . '/pages/errors/404.php', 'title' => 'Not found',
	];

	if ($sec !== null && empty($sec['hidden'])) {
		$route['section'] = $section;
		$route['group']   = $sec['group'];
		$route['page']    = $parts[1] ?? null;
		$route['title']   = $sec['label'] . ' - Not found';
	}
	return $route;
}