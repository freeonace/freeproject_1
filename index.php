<?php
require __DIR__ . '/apps/bs.php';
require APP . '/router.php';

$menu  = menu_for_user(require APP . '/menu.php');
$uri   = trim($_GET['route'] ?? '', '/');

if ($uri === '') {
	$route = [
		'section'	=> 'landing', 'page' => null, 'group' => null,
		'file'		=> APP . '/pages/landing.php', 'title' => 'Southernia Football Official Website',
		'landing'	=> true,
	];
} else {
	$route = resolve($menu, $uri);
}

if ($route === null) {
	http_response_code(404);
	$route = not_found($menu, $uri);
}

$section = $route['section'];
$page    = $route['page'];
$title   = $route['title'];
$subs    = $route['group'] ? $menu['groups'][$route['group']] : [];

$args    = $route['args'] ?? [];
$content = render_page($route['file'], compact('menu', 'section', 'page', 'args'));

require APP . '/layout/main.php';