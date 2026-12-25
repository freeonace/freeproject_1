<?php bare_layout(); ?>
<div class="row g-3">
	<div class="col-12 lg-col-9">
		<div class="landing-card g-1">
			<div class="flex justify-between">
				<small class="inline secondary-fg">
					<span>Brand</span>
					<span>&middot;</span>
					<span>Broadcast Preview</span>
				</small>
				<div class="theme-landing">
					<div class="selector">
						<button class="theme-button-landing" type="button" data-selector="landingTheme" aria-label="theme landing button" aria-expanded="false">
							<span class="material-symbols-outlined" id="theme-selectedIcon"></span>
						</button>
						<div class="selector-menu" data-selection="landingTheme">
							<button class="selector-item" data-theme-value="light">
								<div class="flex items-center g-2">
									<span>Light</span>
									<span class="material-symbols-outlined">light_mode</span>
								</div>
							</button>
							<button class="selector-item" data-theme-value="dark">
								<div class="flex items-center g-2">
									<span>Dark</span>
									<span class="material-symbols-outlined">dark_mode</span>
								</div>
							</button>
							<button class="selector-item" data-theme-value="auto">
								<div class="flex items-center g-2">
									<span>Auto</span>
									<span class="material-symbols-outlined">contrast</span>
								</div>
							</button>
						</div>
					</div>
				</div>
			</div>
			<div class="mt-auto flex flex-column">
				<h1 class="fw-bold uppercase inline line-1" style="max-width: 50%;">
					<span>Welcome to</span>
					<span class="brand" data-site="<?= e(site('brand')) ?>" data-brand="<?= e(site('site')) ?>">Brand</span>
				</h1>
				<span class="secondary-fg">The digital home of SFC Football Universe.</span>
			</div>
			<div class="border-block py-2 my-2">
				<div class="flex items-center justify-center">
					<span class="info-none">No upcoming event.</span>
				</div>
			</div>
			<div class="my-2">
				<div class="flex items-center justify-between">
					<a role="button" class="button-outline primary-theme pill" href="<?= e(url('home')) ?>">See for more</a>
					<a class="primary-theme" href="">Sign In</a>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 lg-col-3">
		<div class="row-2 md-row-4 lg-row-1 g-1" style="grid-auto-rows: 1fr;">
			<div class="col" data-theme="nations">
				<div class="landing-card transform g-3">
					<div class="flex justify-between items-center primary-fg">
						<small class="brand" data-site="SFC" data-brand="nat">Competition</small>
						<a class="link-overlay primary-fg" href="">
							<span class="material-symbols-outlined">arrow_outward</span>
						</a>
					</div>
					<div class="flex flex-column mt-auto">
						<strong class="uppercase">Nations</strong>
						<small class="secondary-fg">Draws, Matches, History</small>
					</div>
				</div>
			</div>
			<div class="col" data-theme="continental">
				<div class="landing-card transform g-3">
					<div class="flex justify-between items-center primary-fg">
						<small class="brand" data-site="SFC" data-brand="ctn">Competition</small>
						<a class="link-overlay primary-fg" href="">
							<span class="material-symbols-outlined">arrow_outward</span>
						</a>
					</div>
					<div class="flex flex-column mt-auto">
						<strong class="uppercase">Continental</strong>
						<small class="secondary-fg">Draws, Matches, History</small>
					</div>
				</div>
			</div>
			<div class="col" data-theme="challenge">
				<div class="landing-card transform g-3">
					<div class="flex justify-between items-center primary-fg">
						<small class="brand" data-site="SFC" data-brand="chl">Competition</small>
						<a class="link-overlay primary-fg" href="">
							<span class="material-symbols-outlined">arrow_outward</span>
						</a>
					</div>
					<div class="flex flex-column mt-auto">
						<strong class="uppercase">Challenge</strong>
						<small class="secondary-fg">Draws, Matches, History</small>
					</div>
				</div>
			</div>
			<div class="col" data-theme="champions">
				<div class="landing-card transform g-3">
					<div class="flex justify-between items-center primary-fg">
						<small class="brand" data-site="SFC" data-brand="cmp">Competition</small>
						<a class="link-overlay primary-fg" href="">
							<span class="material-symbols-outlined">arrow_outward</span>
						</a>
					</div>
					<div class="mt-auto flex flex-column mt-auto">
						<strong class="uppercase">Champions</strong>
						<small class="secondary-fg">Draws, Matches, History</small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>