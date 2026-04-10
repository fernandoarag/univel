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

	<!-- Hotjar Tracking Code for Site 5086127 (nome ausente) -->
	<script>
		(function(h, o, t, j, a, r) {
			h.hj = h.hj || function() {
				(h.hj.q = h.hj.q || []).push(arguments)
			};
			h._hjSettings = {
				hjid: 5086127,
				hjsv: 6
			};
			a = o.getElementsByTagName('head')[0];
			r = o.createElement('script');
			r.async = 1;
			r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
			a.appendChild(r);
		})(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
	</script>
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
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TT23QQ9"
			height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<header class="header">
		<div class="header__main">
			<div class="container">
				<a href="<?= get_home_url() ?>" class="header__main__logo" title="Ir para home do site">
					<picture>
						<img src="<?= get_template_directory_uri() ?>/assets/brand/logo-univel-light.svg" alt="Logo Univel"
							title="Logo Univel">
					</picture>
				</a>

				<nav class="header__main__nav">
					<ul class="header__main__nav__menu">
						<li><a class="header__main__nav__menu__link" href="" data-menu="dropdown" title="">A
								Univel</a>
							<div id="menu-content" class="header__main__submenu taglinks">
								<div class="header__main__submenu__container">
									<div class="header__main__submenu__stack__taglinks">
										<span class="header__main__submenu__heading">Institucional</span>
										<div class="header__main__submenu__items">
											<?php
											$argsHeader = array(
												'menu' => 'institucional',
												'theme_location' => 'institucional',
												'container' => false
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
									<div class="header__main__submenu__stack">
										<span class="header__main__submenu__heading">Oportunidades</span>
										<div class="header__main__submenu__items">
											<?php
											$argsHeader = array(
												'menu' => 'oportunidades',
												'theme_location' => 'oportunidades',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li><a class="header__main__nav__menu__link" href="" data-menu="dropdown" title="">Viver
								Univel</a>
							<div class="header__main__submenu title-description" id="menu-content">
								<div class="header__main__submenu__container title-description">
									<div class="header__main__submenu__stack">
										<div class="header__main__submenu__items title-description">
											<?php
											$argsHeader = array(
												'menu' => 'viver-univel-header',
												'theme_location' => 'viver-univel-header',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li><a class="header__main__nav__menu__link" href="" data-menu="dropdown" title="">Atendimento</a>
							<div class="header__main__submenu link" id="menu-content">
								<div class="header__main__submenu__container link">
									<div class="header__main__submenu__stack link">
										<div class="header__main__submenu__items link">
											<?php
											$argsHeader = array(
												'menu' => 'atendimento',
												'theme_location' => 'atendimento',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li><a class="header__main__nav__menu__link"
								href="<?= get_permalink(get_option('page_for_posts')); ?>" title="">Notícias</a>
						</li>
					</ul>
					<div class="header__main__nav__actions">
						<a href="https://vestibular.univel.br/#/inscricao-vestibular-agendado"
							class="header__main__nav__actions--one" title="" target="_blank">Matricule-se!</a>
						<a href="#" class="header__main__nav__actions--two" data-menu="dropdown" title="">Sou Univel

						</a>
						<div class="header__main__submenu sou-univel" id="menu-content">
							<div class="header__main__submenu__container sou-univel">
								<div class="header__main__submenu__stack sou-univel">
									<span class="header__main__submenu__heading sou-univel">Informações
										Acadêmicas</span>
									<div class="header__main__submenu__items sou-univel">
										<?php
										$argsHeader = array(
											'menu' => 'informacoes-academicas',
											'theme_location' => 'informacoes-academicas',
											'container' => false,
										);
										wp_nav_menu($argsHeader);
										?>
									</div>
								</div>
								<div class="header__main__submenu__stack sou-univel">
									<span class="header__main__submenu__heading sou-univel">Recursos e Serviços</span>
									<div class="header__main__submenu__items sou-univel">
										<?php
										$argsHeader = array(
											'menu' => 'recursos-e-servicos',
											'theme_location' => 'recursos-e-servicos',
											'container' => false,
										);
										wp_nav_menu($argsHeader);
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</nav>
			</div>
		</div>

		<div class="header__submain">
			<div class="container">
				<nav class="header__submain__nav">
					<ul class="header__submain__nav__menu">
						<?php if (have_rows('links_menu', 'option')):
							while (have_rows('links_menu', 'option')):
								the_row();
						?>
								<?php
								$link = get_sub_field('link');
								if ($link):
									$link_url = $link['url'];
									$link_title = $link['title'];
									$link_target = $link['target'] ? $link['target'] : '_self';
								?>
									<li><a class="header__main__nav__menu__link" href="<?= esc_url($link_url); ?>"
											target="<?= esc_attr($link_target); ?>"><?= esc_html($link_title); ?></a>
									</li>
								<?php endif; ?>
						<?php endwhile;
						endif; ?>
						<li><a class="header__main__nav__menu__link" href="" data-menu="dropdown" title="">Graduação</a>
							<div class="header__main__submenu" id="menu-content">
								<div class="header__main__submenu__container" id="menu-graduacao">
									<div class="header__main__submenu__stack ">
										<span class="header__main__submenu__heading two-column">Graduação</span>
										<div class="header__main__submenu__items submenu two-column">
											<?php
											$argsHeader = array(
												'menu' => 'graduacao-presencial',
												'theme_location' => 'graduacao-presencial',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
									<div class="header__main__submenu__stack">
										<span class="header__main__submenu__heading">EAD</span>
										<div class="header__main__submenu__items list">
											<?php
											$argsHeader = array(
												'menu' => 'graduacao-ead',
												'theme_location' => 'graduacao-ead',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
									<div class="header__main__submenu__stack">
										<span class="header__main__submenu__heading">Semipresencial</span>
										<div class="header__main__submenu__items list">
											<?php
											$argsHeader = array(
												'menu' => 'hibrido',
												'theme_location' => 'hibrido',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li><a class="header__main__nav__menu__link" href="" data-menu="dropdown" title="">Vestibular</a>
							<div class="header__main__submenu taglinks" id="menu-content">
								<div class="header__main__submenu__container">
									<div class="header__main__submenu__stack__taglinks">
										<span class="header__main__submenu__heading">Formas de Ingresso</span>
										<div class="header__main__submenu__items">
											<?php
											$argsHeader = array(
												'menu' => 'formas-de-ingresso',
												'theme_location' => 'formas-de-ingresso',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
									<div class="header__main__submenu__stack">
										<span class="header__main__submenu__heading">Bolsas e Financiamento</span>
										<div class="header__main__submenu__items">
											<?php
											$argsHeader = array(
												'menu' => 'bolsas-e-financiamento',
												'theme_location' => 'bolsas-e-financiamento',
												'container' => false,
											);
											wp_nav_menu($argsHeader);
											?>
										</div>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</nav>
			</div>
		</div>

		<div class="header__mobile">
			<div class="container">
				<a href="<?= get_home_url() ?>" class="header__mobile__logo" title="Ir para home do site">
					<picture>
						<img src="<?= get_template_directory_uri() ?>/assets/brand/logo-univel-light.svg" alt="Logo Univel"
							title="Logo Univel">
					</picture>
				</a>

				<a href="https://vestibular.univel.br/#/inscricao-vestibular-agendado" class="header__mobile__cta"
					target="_blank">Matricule-se!</a>
				<button class="header__mobile__menu">
					<picture class="header__mobile__icon active">
						<img src="<?= get_template_directory_uri() ?>/assets/icons/icon-menu-mobile.svg"
							alt="Ícone - Abrir menu">
					</picture>
					<picture class="header__mobile__icon">
						<img src="<?= get_template_directory_uri() ?>/assets/icons/icon-close-menu.svg"
							alt="Ícone - Fechar menus">
					</picture>
				</button>

			</div>
		</div>

		<div class="header__mobile__nav">
			<nav class="header__mobile__main">
				<div class="header__mobile__nav--main">
					<div class="header__mobile__wrapper">
						<a class="header__mobile__link--main" href="" id="menu-link-mobile" title="" data-arrow="right">A Univel</a>
						<div class="header__mobile__submenu--main" id="menu-content-mobile">
							<div class="header__mobile__stack">
								<span class="header__mobile__heading">Institucional</span>
								<?php
								$argsHeader = array(
									'menu' => 'institucional',
									'theme_location' => 'institucional',
									'container' => false,
									'menu_class' => 'header__mobile__items'
								);
								wp_nav_menu($argsHeader);
								?>

							</div>
							<div class="header__mobile__stack">
								<span class="header__mobile__heading">Oportunidades</span>
								<?php
								$argsHeader = array(
									'menu' => 'oportunidades',
									'theme_location' => 'oportunidades',
									'container' => false,
									'menu_class' => 'header__mobile__items'
								);
								wp_nav_menu($argsHeader);
								?>
							</div>
						</div>
					</div>
					<div class="header__mobile__wrapper">
						<a class="header__mobile__link--main" href="" id="menu-link-mobile" title="" data-arrow="right">Viver
							Univel</a>
						<div class="header__mobile__submenu--main" id="menu-content-mobile">
							<?php
							$argsHeader = array(
								'menu' => 'viver-univel-header',
								'theme_location' => 'viver-univel-header',
								'container' => false,
							);
							wp_nav_menu($argsHeader);
							?>
						</div>
					</div>
					<div class="header__mobile__wrapper">
						<a class="header__mobile__link--main" href="" id="menu-link-mobile" title=""
							data-arrow="right">Atendimento</a>
						<div class="header__mobile__submenu" id="menu-content-mobile">
							<div class="header__mobile__items">
								<?php
								$argsHeader = array(
									'menu' => 'atendimento',
									'theme_location' => 'atendimento',
									'container' => false,
								);
								wp_nav_menu($argsHeader);
								?>
							</div>
						</div>
					</div>
					<div class="header__mobile__wrapper">
						<a class="header__mobile__link--main" href="#" title="">Notícias</a>
					</div>
					<div class="header__mobile__wrapper">
						<a href="" class="header__mobile__link--action" id="menu-link-mobile" title="">Sou Univel
							<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
								<path d="M7 7L12 11L17 7" stroke="white" stroke-width="1.5" stroke-linecap="round"
									stroke-linejoin="round" />
								<path d="M7 13L12 17L17 13" stroke="white" stroke-width="1.5" stroke-linecap="round"
									stroke-linejoin="round" />
							</svg>
						</a>
						<div class="header__mobile__submenu--sou-univel" id="menu-content-mobile">
							<div class="header__mobile__stack">
								<span class="header__mobile__heading">Informações Acadêmicas</span>
								<?php
								$argsHeader = array(
									'menu' => 'informacoes-academicas',
									'theme_location' => 'informacoes-academicas',
									'container' => 'ul',
									'container_class' => 'header__mobile__items'
								);
								wp_nav_menu($argsHeader);
								?>
							</div>
							<div class="header__mobile__main__submenu__stack--sou-univel">
								<span class="header__mobile__heading">Recursos e Serviços</span>
								<div class="header__mobile__items">
									<?php
									$argsHeader = array(
										'menu' => 'recursos-e-servicos',
										'theme_location' => 'recursos-e-servicos',
										'container' => false,
									);
									wp_nav_menu($argsHeader);
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</nav>
			<nav class="header__mobile__submain">
				<ul class="header__mobile__nav--submain">
					<div class="header__mobile__wrapper--submain">
						<a class="header__mobile__link--submain" href="" id="menu-link-mobile" title="Graduação"
							data-arrow="right">Graduação</a>
						<div class="header__mobile__submenu--submain" id="menu-content-mobile">
							<div class="header__mobile__stack">
								<button class="header__mobile__prev" id="btn-prev-submain">
									<img src="<?= get_template_directory_uri() ?>/assets/icons/icon-prev-menu.svg" />
									<span>Voltar</span>
								</button>
								<div class="header__mobile__stack">
									<span class="header__mobile__heading--submain">Graduação</span>
									<?php
									$argsHeader = array(
										'menu' => 'graduacao-presencial',
										'theme_location' => 'graduacao-presencial',
										'container' => 'ul',
										'container_class' => 'header__mobile__items'
									);
									wp_nav_menu($argsHeader);
									?>
								</div>

								<div class="header__mobile__stack">
									<span class="header__mobile__heading--submain">EAD</span>
									<?php
									$argsHeader = array(
										'menu' => 'graduacao-ead',
										'theme_location' => 'graduacao-ead',
										'container' => 'ul',
										'container_class' => 'header__mobile__items'
									);
									wp_nav_menu($argsHeader);
									?>
								</div>
							</div>
						</div>
						<?php if (have_rows('links_menu', 'option')):
							while (have_rows('links_menu', 'option')):
								the_row();
						?>
								<?php
								$link = get_sub_field('link');
								if ($link):
									$link_url = $link['url'];
									$link_title = $link['title'];
									$link_target = $link['target'] ? $link['target'] : '_self';
								?>
									<div class="header__mobile__wrapper--submain"><a class="header__mobile__link--submain"
											href="<?= esc_url($link_url); ?>"
											target="<?= esc_attr($link_target); ?>"><?= esc_html($link_title); ?></a>
									</div>
								<?php endif; ?>
						<?php endwhile;
						endif; ?>
						<div class="header__mobile__wrapper--submain">
							<a class="header__mobile__link--submain" href="" id="menu-link-mobile" title=""
								data-arrow="right">Vestibular</a>
							<div class="header__mobile__submenu--submain" id="menu-content-mobile">
								<div class="header__mobile__stack">
									<button class="header__mobile__prev" id="btn-prev-submain">
										<img src="<?= get_template_directory_uri() ?>/assets/icons/icon-prev-menu.svg" />
										<span>Voltar</span>
									</button>
									<div class="header__mobile__stack">
										<span class="header__mobile__heading--submain">Formas de Ingresso</span>
										<?php
										$argsHeader = array(
											'menu' => 'formas-de-ingresso',
											'theme_location' => 'formas-de-ingresso',
											'container' => 'ul',
											'container_class' => 'header__mobile__items'
										);
										wp_nav_menu($argsHeader);
										?>
									</div>
									<div class="header__mobile__stack">
										<span class="header__mobile__heading--submain">Bolsas e Financiamento</span>
										<?php
										$argsHeader = array(
											'menu' => 'bolsas-e-financiamento',
											'theme_location' => 'bolsas-e-financiamento',
											'container' => 'ul',
											'container_class' => 'header__mobile__items'
										);
										wp_nav_menu($argsHeader);
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</ul>
			</nav>
		</div>
	</header>

	<aside></aside>