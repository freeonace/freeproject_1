<?php
$tabs = ['overview' => 'Overview', 'squad' => 'Squad', 'stats' => 'Stats', 'history' => 'History', 'matches' => 'Matches'];

$teamId = ctype_digit($args[0] ?? '') ? (int)$args[0] : 0;
$team   = $teamId ? team_by_id($teamId) : null;
$tab    = $args[2] ?? 'overview';

if (!$team || !isset($tabs[$tab])) {
	page_title('Not found');
	require APP . '/pages/errors/404.php';
	return;
}

if (($args[1] ?? '') !== team_slug($team['alt'], $team['name']) || ($tab === 'overview' && isset($args[2]))) {
	header('Location: ' . team_info_url($teamId, $team['alt'], $team['name'], $tab === 'overview' ? null : $tab), true, 302);
	exit;
}

$teamLabel = team_label($team['alt'], $team['name']);
page_title($teamLabel);

$fallback = BASE_URL . '/assets/img/team_blank.png';
$flagback = BASE_URL . '/assets/img/flag_blank.png';
?>
<div class="team-profile" style="<?= e(team_style($team['color'], $team['subcol'])) ?>">
	<div class="team-banner" data-team-bg="default">
		<div class="lg-container">
			<div class="team-detail-content">
				<div class="flex flex-column g-1">
					<div><?php component('breadcrumbs', compact('menu', 'section', 'page') + ['current' => $teamLabel]); ?></div>
					<div class="flex flex-column sm-flex-row sm-items-center gy-1 gx-2 py-1">
						<div class="team-detail-img">
							<img src="<?= e(team_logo((int)$team['id'])) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
						</div>
						<div class="flex flex-column g-1">
							<div class="team-detail-name">
								<span class="team-alt"><?= e($team['alt']) ?></span>
								<span class="team-name"><?= e($team['name']) ?></span>
								<span class="team-short">(<?= e($team['short']) ?>)</span>
							</div>
							<div class="flex sm-flex-row flex-column sm-items-center gx-5 gy-3">
								<div class="team-detail-region">
									<img class="flag-md" src="<?= e(nation_fg((int)$team['region_id'])) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($flagback) ?>'">
									<span class="fs-md"><?= e($team['entity']) ?></span>
								</div>

								<div class="flex items-center g-2">
									<a class="team-detail-link" href="https://instagram.com/<?= e(strtolower(slugify($teamLabel))) ?>" onclick="window.location.reload(); return false;">
										<i class="fa-brands fa-instagram"></i>
									</a>
									<a class="team-detail-link" href="https://x.com/@<?= e(strtolower(slugify($teamLabel))) ?>" onclick="window.location.reload(); return false;">
										<i class="fa-brands fa-x-twitter"></i>
									</a>
									<a class="team-detail-link" href="https://facebook.com/<?= e(strtoupper(slugify($teamLabel))) ?>" onclick="window.location.reload(); return false;">
										<i class="fa-brands fa-facebook-f"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>