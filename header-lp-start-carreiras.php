<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="mobile-web-app-capable" content="yes" />
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />

	<link rel="icon" type="image/png" href="./favicon.png" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<title><?php wp_title('|'); ?></title>

	<!-- Google Tag Manager -->
	<script>
		(function(w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({
				'gtm.start': new Date().getTime(),
				event: 'gtm.js'
			});
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src =
				'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-TT23QQ9');
	</script>
	<!-- End Google Tag Manager -->

	<?php wp_head() ?>
</head>

<body>
	<?php
	$logo = get_field('h_logo', 'option');
	$button = get_field('h_button', 'option');
	?>
	<header class="header-start-carreiras">
		<div class="header-start-carreiras__container container">
			<a href="<?= get_home_url(); ?>" rel="noopener noreferrer">
				<img src="<?= $logo['url']; ?>" alt="Univel — Centro Universitário" title="Logo Univel">
			</a>

			<a href="<?= $button['url']; ?>" class="button-primary-start-carreiras" target="<?= $button['target'] ?? '_self' ?>" rel="noopener noreferrer">
				<?= $button['title']; ?>
			</a>
		</div>
	</header>
