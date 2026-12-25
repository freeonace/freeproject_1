<?php
$fallback = $fallback ?? (BASE_URL . '/assets/img/team_blank.png');
?>
<div class="team-card" style="<?= e(team_style($t['color'], $t['subcol'])) ?>" data-team-style="default">
	<div class="team-card-body">
		<div class="team-card-img">
			<img class="team-card-img" src="<?= e(team_logo((int)$t['id'])) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
		</div>
		<div class="team-card-info">
			<div class="team-card-name">
				<span><?= e($t['name']) ?></span>
			</div>
			<div class="team-card-detail">
				<div class="team-card-region">
					<div class="team-card-city">
						<span class="material-symbols-outlined">location_city</span>
						<span><?= e($t['city']) ?></span>
					</div>
					<div class="team-card-stade">
						<span class="material-symbols-outlined">stadium</span>
						<span><?= e($t['stadium']) ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="team-card-footer">
		<div class="team-card-link">
			<a class="link-overlay" href="<?= e(team_info_url((int)$t['id'], $t['alt'], $t['name'])) ?>">Team Details</a>
		</div>
		<div class="team-card-action">Coming Soon</div>
	</div>
</div>