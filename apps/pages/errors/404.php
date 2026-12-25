<?php
$back = (isset($menu['sections'][$section]) && empty($menu['sections'][$section]['hidden'])) ? $menu['sections'][$section] : null;
?>
<div class="layout-error">
	<div class="py-9">
		<div class="text-center mb-9">
			<span class="material-symbols-outlined primary-dim-fg" style="font-size: 150px;">warning</span>
		</div>
		<h1>Warning!</h1>
		<p>The page you request not available, or under maintenance.</p>
		<p><a href="<?= e(url($back ? ($back['url'] ?? $section) : '')) ?>">Back to <?= e($back['label'] ?? 'Home') ?></a></p>
	</div>
</div>