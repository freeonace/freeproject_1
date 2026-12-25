<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(page_title() ?? $title) ?> | <?= e(site('brand').site('site')) ?></title>
<link rel="icon" type="image/x-icon" href="<?= asset('favicon.ico') ?>" sizes="any">

<script>
	(function () {
		var pref = 'auto';
		try { pref = localStorage.getItem('theme') || 'auto'; } catch (e) {}
		var dark = pref === 'dark' ||
		(pref === 'auto' && matchMedia('(prefers-color-scheme: dark)').matches);
		var root = document.documentElement;
		root.setAttribute('data-theme-pref', pref);
		root.style.colorScheme = dark ? 'dark' : 'light';
	})();
</script>

<script>
	(function () {
		var MIN = 375;
		var root = document.documentElement;

		function scaleToFit() {
			var z = window.innerWidth < MIN ? window.innerWidth / MIN : 1;
			root.style.zoom = z === 1 ? '' : z;
			root.style.setProperty('--zoom', z);
		}

		scaleToFit();
		window.addEventListener('resize', scaleToFit);
	})();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Fustat:wght@200..800&family=Readex+Pro:wght@160..700&display=swap" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

<link rel="stylesheet" href="<?= asset('./css/default.css') ?>">

<script>
	(function () {
		var root = document.documentElement;
		root.classList.add('js');
		var done = function () { root.classList.add('ready'); };
		if (!document.fonts || !document.fonts.load) return done();
		Promise.all([
			document.fonts.load('1em "Material Symbols Outlined"', 'menu'),
			document.fonts.load('1em "Material Symbols Rounded"', 'menu'),
			document.fonts.load('1em "Material Icons"', 'menu'),
			document.fonts.load('500 1em "Readex Pro"', 'Aa'),
			document.fonts.load('600 1em "Fustat"', 'Aa')
		]).then(done, done);
		setTimeout(done, 2500);
	})();
</script>