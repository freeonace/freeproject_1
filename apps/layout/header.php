<?php
$brandKey = (!empty($menu['sections'][$section]) && empty($menu['sections'][$section]['hidden']))
	? $section
	: 'home';
$brandSec = $menu['sections'][$brandKey];
$brandTo  = $brandSec['url'] ?? $brandKey;

$secHidden = !empty($menu['sections'][$section]['hidden']);
$showNav   = !empty($subs) && (!$secHidden || $section === 'admin');
?>
<header class="header-content">
	<div class="grid lg-container">
		<div class="nav-brand">
			<div class="brand-menu">
				<div class="url-brand">
					<a class="brand"
					data-site="<?= e(site('brand')) ?>"
					data-brand="<?= e($brandSec['name']) ?>"
					data-br="<?= e($brandSec['brand']) ?>"
					aria-label="<?= e(site('brand')).e(strtolower($brandSec['name'])) ?>"
					href="<?= e(url($brandTo)) ?>">Home</a>
				</div>
				<div class="menu-button">
					<button class="menu-expanded-button" type="button" aria-expanded="false" aria-controls="menuPanel" aria-label="Menu">
						<span class="material-symbols-outlined" id="menuExpanded" aria-hidden="true"></span>
					</button>
				</div>
			</div>
		</div>
		<div class="nav-menu">
			<?php if ($showNav): ?>
			<nav class="navbar">
				<?php foreach ($subs as $key => $label): $on = ($key === $page); ?>
				<div class="nav-item">
					<a class="nav-link<?= $on ? ' active' : '' ?>"
						<?= $on ? 'aria-current="page"' : '' ?>
						href="<?= url($section, $key) ?>"><?= e($label) ?></a>
				</div>
				<?php endforeach; ?>
				<div class="nav-item nav-more">
					<div class="selector">
						<button class="nav-link nav-more-button" type="button" data-selector="navMore" aria-expanded="false" aria-controls="navMoreMenu">
							<span>More</span>
							<span class="material-symbols-outlined" id="caretMenu" aria-hidden="true">arrow_drop_down</span>
						</button>
						<div class="selector-menu is-right" id="navMoreMenu" data-selection="navMore"></div>
					</div>
				</div>
			</nav>
			<?php endif; ?>
		</div>
		<div class="nav-widget">
			<div class="widget">
				<div class="theme-widget">
					<div class="selector">
						<button class="theme-button" type="button" data-selector="themeSelect" aria-label="Switch Theme" aria-expanded="false">
							<div class="theme-label">
								<div class="flex items-center">
									<span id="theme-selected"></span>
									<span class="material-symbols-outlined" aria-hidden="true" id="caretMenu">arrow_drop_down</span>
								</div>
							</div>
							<span class="material-symbols-outlined" id="theme-selectedIcon"></span>
						</button>
						<div class="selector-menu" data-selection="themeSelect">
							<button class="selector-item" data-theme-value="light">
								<div class="flex items-center g-2 justify-between">
									<span>Light</span>
									<span class="material-symbols-outlined">light_mode</span>
								</div>
							</button>
							<button class="selector-item" data-theme-value="dark">
								<div class="flex items-center g-2 justify-between">
									<span>Dark</span>
									<span class="material-symbols-outlined">dark_mode</span>
								</div>
							</button>
							<button class="selector-item" data-theme-value="auto">
								<div class="flex items-center g-2 justify-between">
									<span>Auto</span>
									<span class="material-symbols-outlined">contrast</span>
								</div>
							</button>
						</div>
					</div>
				</div>
				<div class="user-widget">
					<a class="user-button" role="button" href="">
						<span class="user-label">Sign In</span>
						<div class="avatar-display">
							<span class="material-icons">account_circle</span>
						</div>
					</a>
				</div>
			</div>
		</div>
	</div>
	<div class="menu-expanded" id="menuPanel">
		<div class="menu-expanded-panel">
			<div class="menu-expanded-header">
				<div class="flex items-center justify-between">
					<a class="brand"
					data-site="<?= e(site('brand')) ?>"
					data-brand="<?= e($brandSec['brand']) ?>"
					aria-label="<?= e(site('brand')).e(strtolower($brandSec['name'])) ?>"
					href="<?= e(url($brandTo)) ?>">Home</a>
					<button class="menu-expanded-close" type="button" aria-label="Menu Close">
						<span class="material-symbols-outlined">close_small</span>
					</button>
				</div>
			</div>
			<div class="menu-expanded-body">
				<div class="flex flex-column g-3">
					<div class="flex flex-column g-2">
						<div class="flex flex-row items-center g-2">
							<div class="menu-expanded-profile">
								<!-- <img src=""> -->
								<span class="material-icons">person</span>
							</div>
							<div class="flex flex-column items-start">
								<span class="fs-lg">Guest</span>
								<small class="secondary-fg">Sign in to follow teams</small>
							</div>
						</div>
						<div class="menu-expanded-action">
							<a role="button" class="button-outline primary-theme pill" href="">Sign In</a>
							<a role="button" class="button primary-theme pill" href="">Sign Up</a>
						</div>
					</div>
					<div class="flex flex-column g-1">
						<span class="menu-expanded-label">Menu</span>
						<?php if ($showNav): ?>
						<ul class="menu-expanded-nav">
							<?php foreach ($subs as $key => $label): $on = ($key === $page); ?>
							<li class="nav-item">
								<a class="nav-link<?= $on ? ' active' : '' ?>"
									<?= $on ? 'aria-current="page"' : '' ?>
									href="<?= url($section, $key) ?>">
									<span><?= e($label) ?></span>
									<span class="material-symbols-outlined">chevron_right</span>
								</a>
							</li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>
					</div>
					<div class="flex flex-column g-1">
						<span class="menu-expanded-label">Section</span>
						<ul class="menu-expanded-section">
							<?php foreach ($menu['sections'] as $key => $sec):
								if (!empty($sec['hidden'])) continue;
								$to = $sec['url'] ?? $key;
								$on = ($to === $section); ?>
							<li class="nav-item" data-theme="<?= e(strtolower($sec['name'])) ?>">
								<a class="nav-link<?= $on ? ' active' : '' ?>"
									<?= $on ? 'aria-current="' . ($page === null ? 'page' : 'true') . '"' : '' ?>
									href="<?= url($to) ?>">
									<span class="brand"
										data-site="<?= e(site('brand')) ?>"
										data-brand="<?= e($sec['brand']) ?>"
										aria-label="<?= e(site('brand')) ?><?= e(strtolower($brandSec['name'])) ?>">Section 1</span>
								</a>
							</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
			<div class="menu-expanded-footer">
				<div class="flex items-center justify-between">
					<span>Theme</span>
					<div class="flex items-center g-1">
						<button class="menu-expanded-color" data-theme-value="light" aria-pressed="true">
							<span class="material-symbols-outlined">light_mode</span>
						</button>
						<button class="menu-expanded-color" data-theme-value="dark" aria-pressed="false">
							<span class="material-symbols-outlined">dark_mode</span>
						</button>
						<button class="menu-expanded-color" data-theme-value="auto" aria-pressed="false">
							<span class="material-symbols-outlined">contrast</span>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>