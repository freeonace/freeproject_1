<footer class="footer-content">
	<div class="lg-container py-1">
		<div class="flex flex-column g-2">
			<div class="py-2 flex md-justify-between flex-column md-flex-row g-3 md-items-end">
				<div class="flex flex-column">
					<div class="flex flex-column self-start">
						<a class="brand"
						data-site="<?= e(site('brand')) ?>"
						data-brand="<?= e($brandSec['name']) ?>"
						aria-label="<?= e(site('brand')).e(strtolower($brandSec['name'])) ?>"
						href="<?= e(url($brandTo)) ?>">Home</a>
						<small><?= e(site('long')) ?> &middot; Official Website</small>
					</div>
				</div>
				<div class="flex flex-column g-3">
					<div class="flex justify-evenly items-center g-2">
						<a class="dummy-link" href="https://instagram.com/sfcnet" onclick="window.location.reload(); return false;">
							<i class="fa-brands fa-square-instagram fs-2xl"></i>
						</a>
						<a class="dummy-link" href="https://x.com/@sfcnet" onclick="window.location.reload(); return false;">
							<i class="fa-brands fa-square-x-twitter fs-2xl"></i>
						</a>
						<a class="dummy-link" href="https://facebook.com/SFCnet" onclick="window.location.reload(); return false;">
							<i class="fa-brands fa-square-facebook fs-2xl"></i>
						</a>
						<a class="dummy-link" href="https:youtube.com/sfc_net" onclick="window.location.reload(); return false;">
							<i class="fa-brands fa-square-youtube fs-2xl"></i>
						</a>
					</div>
				</div>
			</div>
			<div class="flex flex-column md-flex-row md-justify-around py-2 g-3">
				<?php foreach ($menu['sections'] as $key => $sec):
					if (!empty($sec['hidden'])) continue;
					$to    = $sec['url'] ?? $key;
					$grp   = $menu['sections'][$to]['group'] ?? $sec['group'] ?? '';
					$links = $menu['groups'][$grp] ?? [];
					$isSec = ($to === $section); ?>
				<div class="flex flex-column g-1">
					<strong class="fs-md"><?= e($sec['name']) ?></strong>
					<div class="flex flex-row flex-wrap md-flex-column md-g-1 g-4 gy-1">
						<?php foreach ($links as $subKey => $label): $on = $isSec && $subKey === $page; ?>
							<a class="fw-bold self-start" href="<?= e(url($to, $subKey)) ?>"><?= e($label) ?></a>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<div class="sm-py-3 py-2 flex sm-flex-row flex-column sm-justify-evenly g-2 border-content">
				<a class="fw-bold" href="">Terms & Conditions</a>
				<a class="fw-bold" href="">About Site</a>
				<a class="fw-bold" href="">Privacy & Policies</a>
				<a class="fw-bold" href="<?= e(url()) ?>"><?= e(site('brand')) ?> Portal</a>
			</div>
			<div class="p-3 text-center">
				<span>
					<b>&copy;<?= site('since') ?>&ndash;<?= date('Y') ?> <?= e(site('brand')).e(strtolower(site('site'))) ?></b>. All rights reserved.
				</span>
			</div>
		</div>
	</div>
</footer>