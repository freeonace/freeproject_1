<?php
const TEAM_PER_PAGE      = 20;
const TEAM_SEARCH_MIN    = 4;
const TEAM_HIDDEN_ENTITY = '%International%';

function team_label(?string $alt, ?string $name = null): string {
	return trim((string)$alt) !== '' ? trim((string)$alt) : trim((string)$name);
}

function team_slug(?string $alt, ?string $name = null): string {
	$src = trim((string)$alt) !== '' ? $alt : $name;
	return slugify($src) ?: 'teams';
}

function team_sections(): array {
	return ['overview' => 'Overview', 'squad' => 'Squad', 'fixtures' => 'Fixtures', 'history' => 'History'];
}

function team_info_url(int $id, ?string $alt = null, ?string $name = null, ?string $tab = null): string {
	$u = url('home', 'teams') . '/' . $id . '/' . team_slug($alt, $name);
	return $tab ? $u . '/' . $tab : $u;
}

function team_by_id(int $id): ?array {
	$st = db()->prepare(
		'SELECT t.teamID AS id, t.teamName AS name, t.teamShort AS short, t.teamCity AS city, t.teamAlt AS alt, t.teamEst AS est,
		        t.teamColor AS color, t.teamSubCol AS subcol,
		        t.teamRegion AS region_id,
		        t.teamEntity AS entity_id,
		        r.regionName AS region,
		        e.entityName AS entity,
		        s.stadeName  AS stadium, s.stadeCapc AS capacity
		 FROM team t
		 LEFT JOIN region r ON r.regionID = t.teamRegion
		 LEFT JOIN stadium s ON s.stadeID = t.teamStade
		 LEFT JOIN entity e ON e.entityID = t.teamEntity
		 WHERE t.teamID = :id'
	);
	$st->execute(['id' => $id]);
	return $st->fetch() ?: null;
}

function team_leagues(): array {
	$rows = db()->query(
		"SELECT entityId AS id, entityName AS name
		 FROM entity
		 WHERE entityName LIKE '%League%'
		 AND entityID NOT IN (18,19,20,21)
		 ORDER BY entityName"
	)->fetchAll();
	return array_map(static fn(array $r): array => $r + ['slug' => slugify($r['name'])], $rows);
}

function team_league_by_slug(array $leagues, ?string $slug): ?array {
	if ($slug === null || $slug === '') return null;
	foreach ($leagues as $l) {
		if ($l['slug'] === $slug) return $l;
	}
	return null;
}

function team_search_term($q): string {
	if (!is_string($q)) return '';
	$q = trim((string)preg_replace('/\s+/u', ' ', $q));
	if (mb_strlen($q) < TEAM_SEARCH_MIN) return '';
	return mb_substr($q, 0, 50);
}

function team_sorts(): array {
	return [
		'id'     => 't.teamID',
		'name'   => 't.teamName, t.teamID',
		'entity' => 'e.entityName, t.teamName, t.teamID',
	];
}

function team_page(?int $entityId = null, string $search = '', int $page = 1, string $sort = 'id'): array {
	$sorts = team_sorts();
	$order = $sorts[$sort] ?? $sorts['id'];

	$from  = ' FROM team t
	           LEFT JOIN entity e ON e.entityId = t.teamEntity
	           LEFT JOIN stadium s ON s.stadeID = t.teamStade';
	$where = ['(e.entityName IS NULL OR e.entityName NOT LIKE :hide)'];
	$args  = ['hide' => TEAM_HIDDEN_ENTITY];

	if ($entityId !== null) {
		$where[]        = 't.teamEntity = :entity';
		$args['entity'] = $entityId;
	}
	if ($search !== '') {
		$like = '%' . str_replace(['|', '%', '_'], ['||', '|%', '|_'], $search) . '%';
		$where[] = "(t.teamName LIKE :s1 ESCAPE '|' OR t.teamAlt LIKE :s2 ESCAPE '|')";
		$args['s1'] = $args['s2'] = $like;
	}
	$w = ' WHERE ' . implode(' AND ', $where);

	$st = db()->prepare('SELECT COUNT(*)' . $from . $w);
	$st->execute($args);
	$total = (int)$st->fetchColumn();

	$per   = TEAM_PER_PAGE;
	$pages = max(1, (int)ceil($total / $per));
	$page  = min(max(1, $page), $pages);

	$st = db()->prepare(
		'SELECT t.teamID AS id, t.teamName AS name, t.teamAlt AS alt, t.teamShort AS short,
		        t.teamCity AS city, t.teamEntity AS entity_id,
		        t.teamColor AS color, t.teamSubCol AS subcol,
		        e.entityName AS entity,
		        s.stadeName AS stadium'
		. $from . $w
		. ' ORDER BY ' . $order
		. ' LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per)
	);
	$st->execute($args);

	return ['rows' => $st->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function team_list_url(?string $league = null, string $search = '', int $page = 1): string {
	$qs = array_filter(
		['league' => $league, 'q' => $search, 'page' => $page > 1 ? $page : null],
		static fn($v) => $v !== null && $v !== ''
	);
	return url('home', 'teams') . ($qs ? '?' . http_build_query($qs) : '');
}

function team_page_window(int $page, int $pages, int $around = 1): array {
	$out = [];
	for ($i = 1; $i <= $pages; $i++) {
		if ($i === 1 || $i === $pages || abs($i - $page) <= $around) $out[] = $i;
		elseif (end($out) !== null) $out[] = null;
	}
	return $out;
}

function team_style(?string $color, ?string $subcol): string {
	return color_style($color, $subcol, 'team');
}

function team_color_name(?string $color): string {
	return color_name_xkcd($color) ?? '-';
}