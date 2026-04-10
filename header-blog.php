<!DOCTYPE html>
<html lang="pt-BR">

<head>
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


	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
	<meta name="mobile-web-app-capable" content="yes" />
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />

	<link rel="icon" type="image/png" href="./favicon.png" />
	<link rel="stylesheet" href="<?= get_template_directory_uri() ?>/css/main/main.min.css" />
	<link rel="stylesheet"
		href="<?= get_template_directory_uri() . '/css/pages/' . $args['style'] . '.min.css'; ?>" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
		rel="stylesheet">

	<title><?php wp_title('|'); ?></title>
	<?php wp_head() ?>
</head>

<body>

	<header class="header-blog">
		<div class="container">
			<a href="<?= get_permalink(get_option('page_for_posts')); ?>" class="header-blog__logo" title="Blog">
				<picture>
					<img src="<?= get_template_directory_uri() ?>/assets/brand/logo-univel-blog.svg"
						alt="Logo Univel" title="Logo Univel">
				</picture>
			</a>

			<nav class="header-blog__nav">
				<?php
				$argsHeader = array(
					'menu' => 'menu-blog',
					'theme_location' => 'menu-blog',
					'container' => false,
				);
				wp_nav_menu($argsHeader);
				?>
			</nav>

			<form class="header-blog__search" method="get" role="search" action="<?= home_url('/'); ?>">
				<button type="submit">
					<picture>
						<img src="<?= get_template_directory_uri() ?>/assets/icons/icon-search-blog.svg" alt="">
					</picture>
				</button>

				<input type="text" name="s" id="search" placeholder="Buscar" required />
			</form>

			<a href="<?= get_home_url() ?>" class="header-blog__link" data-arrow="right">Ir ao site</a>
		</div>
	</header>

	<aside></aside>