<footer>
	<div class="footer__main">
		<div class="container">
			<div class="footer__main__top">
				<div class="footer__main__top__logo">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/brand/logo-univel-light.svg" alt="Logo Univel"
							title="Logo Univel">
					</picture>
				</div>

				<button id="scrollToTopBtn" class="footer__main__top__back" aria-label="Voltar para o topo do site">
					Voltar ao topo

					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<path d="M17 17L12 13L7 17" stroke="#00A4DB" stroke-width="1.5" stroke-linecap="round"
							stroke-linejoin="round" />
						<path d="M17 11L12 7L7 11" stroke="#00A4DB" stroke-width="1.5" stroke-linecap="round"
							stroke-linejoin="round" />
					</svg>
				</button>
			</div>

			<div class="footer__main__content">
				<div class="footer__main__content__column">
					<strong class="footer__main__content__column--title">A Univel</strong>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title">Sou Univel</strong>
						<?php
						$argsMenu = array(
							'menu' => 'institucional',
							'theme_location' => 'institucional',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title">Oportunidades</strong>
						<?php
						$argsMenu = array(
							'menu' => 'oportunidades',
							'theme_location' => 'oportunidades',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>
				</div>

				<div class="footer__main__content__column">
					<strong class="footer__main__content__column--title">Viver Univel</strong>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title"></strong>
						<?php
						$argsMenu = array(
							'menu' => 'viver-univel-header',
							'theme_location' => 'viver-univel-header',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title">Atendimento</strong>
						<?php
						$argsMenu = array(
							'menu' => 'atendimento',
							'theme_location' => 'atendimento',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>
				</div>

				<div class="footer__main__content__column">
					<strong class="footer__main__content__column--title">Estude na Univel</strong>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title"></strong>
						<?php
						$argsMenu = array(
							'menu' => 'estude-na-univel',
							'theme_location' => 'estude-na-univel',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title">Recursos e Serviços</strong>
						<?php
						$argsMenu = array(
							'menu' => 'recursos-e-servicos',
							'theme_location' => 'recursos-e-servicos',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>
				</div>

				<div class="footer__main__content__column">
					<strong class="footer__main__content__column--title">Sou Univel</strong>

					<div class="footer__main__content__column__menu">
						<strong class="footer__main__content__column__menu--title">Informações Acadêmicas</strong>
						<?php
						$argsMenu = array(
							'menu' => 'informacoes-academicas',
							'theme_location' => 'informacoes-academicas',
							'container' => false,
						);
						wp_nav_menu($argsMenu);
						?>
					</div>

					<div class="footer__selo">
						<span>Consulte aqui o cadastro da Instituição no Sistema E-Mec</span>
						<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/selo-mec.svg" alt="selo">
						</picture>
					</div>
				</div>
			</div>

			<div class="footer__selomobile">
				<span>Consulte aqui o cadastro da Instituição no Sistema E-Mec</span>
				<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/selo-mec.svg" alt="selo">
				</picture>
			</div>
		</div>
	</div>

	<div class="footer__submain">
		<div class="container">
			<ul class="footer__submain__social">
				<li><a href="https://twitter.com/univeloficial" rel="noreferrer nofollow" title="X">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/social/x.svg" alt="X" title="X">
					</a></li>
				<li><a href="https://www.facebook.com/univeloficial/?locale=pt_BR" rel="noreferrer nofollow" title="Facebook">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/social/facebook.svg" alt="Facebook"
							title="Facebook">
					</a></li>
				<li><a href="https://www.instagram.com/univeloficial/" rel="noreferrer nofollow" title="Instagram">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/social/instagram.svg" alt="Instagram"
							title="Instagram">
					</a></li>
				<li><a href="https://br.linkedin.com/school/univeloficial/" rel="noreferrer nofollow" title="Linkedin">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/social/linkedin.svg" alt="Linkedin"
							title="Linkedin">
					</a></li>
				<li><a href="https://www.youtube.com/user/faculdadeunivel" rel="noreferrer nofollow" title="Youtube">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/social/youtube.svg" alt="Youtube"
							title="Youtube">
					</a></li>
			</ul>

			<span class="footer__submain__copy">União Educacional de
				Cascavel Univel LTDA - CNPJ 80.882.772/0001-33 © 2024. Todos os direitos reservados. <br> Av. Tito Muffato, 2317 - Santa Cruz, Cascavel - PR, 85806-080 - Contato: (45) 3036-3636</span>

			<a href="https://insany.design/" title="Feito por Insany Design" target="_blank" class="footer__submain__created">
				Feito por
				<svg xmlns="http://www.w3.org/2000/svg" width="41" height="16" viewBox="0 0 41 16" fill="none">
					<path d="M20.2968 10.334L17.9639 12.6669L20.2968 14.9998L22.6296 12.6669L20.2968 10.334Z" fill="#FF0068" />
					<path
						d="M25.3201 14.9984H31.5958L23.6525 1H17.374L20.0238 5.66555H14.2834L9 14.9984H15.2752L20.2937 6.14254L25.3201 14.9984Z"
						fill="white" />
					<path opacity="0.4" d="M36 15L28 1" stroke="white" />
					<path opacity="0.2" d="M40 15L32 1" stroke="white" />
					<path opacity="0.4" d="M5 15L10.5 5.5" stroke="white" />
					<path opacity="0.2" d="M1 15L6.5 5.5" stroke="white" />
				</svg>
			</a>
		</div>
	</div>
</footer>

<script src="<?php echo get_template_directory_uri() ?>/js/main.min.js?v=1719328179935"></script>
<script src="<?php echo get_template_directory_uri() . '/js/pages/' . $args['script'] . '.js'; ?>"></script>

<script type="text/javascript" async
	src="https://d335luupugsy2.cloudfront.net/js/loader-scripts/9dbf6b39-ceef-48ce-8be3-e5e8340fe6e5-loader.js"></script>

<?php wp_footer() ?>
</body>

</html>