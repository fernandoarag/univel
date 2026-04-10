<?php
// Template Name: Template Pagina Interna
get_header('', array('style' => 'template-cursos')); ?>

<main>
	<section class="s-hero">
		<div class="container">
			<div class="s-hero__heading">
				<!--<span class="s-hero__tag">graduação</span>-->
				<h1 class="s-hero__title"><?php echo the_title() ?></h1>
				<h3 style="font-size:4.4rem !important" class="s-hero__title"><?php the_field('texto_hero') ?></h3>
				<br>
				<p class="s-hero__text"><?php the_field('descricao_hero') ?></p>
				<?php
				$link = get_field('link_hero');
				if ($link) {
					print_external_link($link['url'], $link['title'], 's-hero__button', 'right');
				}
				?>
			</div>

			<div class="s-hero__image">
				<?php if (get_field('logo_hero')): ?>
					<div class="s-hero__image__logo">
						<picture>
							<?php
							$image = get_field('logo_hero');
							if (!empty($image)): ?>
								<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
							<?php endif; ?>
						</picture>
					</div>
				<?php endif; ?>
				<span class="bg"></span>
				<span class="bg2"></span>
				<picture>
					<?php
					$image = get_field('imagem_hero');
					if (!empty($image)): ?>
						<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>"
							class="s-hero__image__bg" />
					<?php endif; ?>
				</picture>
			</div>
		</div>
	</section>

	<section class="s-univel">
		<div class="container">
			<div class="s-univel__content">
				<h2 class="s-univel__title"><?php the_field('titulo_sec2') ?></h2>
				<br><br><br>
				<p class="s-future__text"><?php the_field('subtitulo_sec2') ?></p>
			</div>
				<?php if (have_rows('lista_sec2')): ?>
					<div class="s-about__list">
						<?php while (have_rows('lista_sec2')):
							the_row(); ?>
							<div class="s-about__item">
								<h3 class="s-about__item__title"><?php the_sub_field('titulo') ?></h3>
								<p class="s-about__item__text"><?php the_sub_field('texto') ?></p>
							</div>
						<?php endwhile; ?>
					</div>
				<?php else: endif; ?>			
		</div>
		<div class="s-univel__image">
		</div>
	</section>

	<section class="s-about">
		<div class="container">
			<div class="s-about__info">
				<h2 class="s-about__title"><?php the_field('titulo_sec3') ?></h2>				
				<p class="s-future__text" style="color: #00a2da;"><?php the_field('subtitulo_sec3') ?></p>
			</div>
				<?php if (have_rows('cards')): ?>
				<ul class="s-about__list">
					<?php while (have_rows('cards')):
					the_row(); ?>
						<div style="flex-direction: row; align-items: center;"class="s-about__item">
							<picture class="s-univel__icon">
								<?php
									$image = get_sub_field('icon');
									if (!empty($image)): 
								 ?>
										<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								 <?php endif; ?>
							</picture>
							<h3 class="s-about__item__title"><?php the_sub_field('titulo') ?></h3>
							<p class="s-about__item__text"><?php the_sub_field('texto') ?></p>
						</div>
					<?php endwhile; ?>
				</ul>
				<?php else: endif; ?>			
		</div>
		<h2 class="s-hero__title" style="color: #00a2da;font-size:3.4rem !important;text-align: center;margin-top:50px;"><?php the_field('descricao_sec3') ?></h2>		
	</section>

	<section class="s-future">
		<div class="container">
			<div class="s-future__heading">
				<div class="s-future__column">
					<h2 class="s-future__title"><?php the_field('titulo_sec4') ?></h2>
					<p class="s-future__subtitle"><?php the_field('subtitulo_sec4') ?></p>
				</div>
				<div class="s-future__column">
					<div class="s-future__bullets"></div>
					<div class="s-future__slidecontrol">
						<button class="s-future__slidecontrol__button s-future__slidecontrol__button--prev">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
									alt="Slide anterior">
							</picture>
						</button>

						<button class="s-future__slidecontrol__button s-future__slidecontrol__button--next">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
									alt="Slide anterior">
							</picture>
						</button>
					</div>
				</div>
			</div>

			<div class="s-future__main">
<!-- 				<div class="s-future__row">
					<div class="s-future__bullets"></div>
					<div class="s-future__slidecontrol">
						<button class="s-future__slidecontrol__button s-future__slidecontrol__button--prev">
							<picture>
								<img src="<?php //echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
									alt="Slide anterior">
							</picture>
						</button>

						<button class="s-future__slidecontrol__button s-future__slidecontrol__button--next">
							<picture>
								<img src="<?php //echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
									alt="Slide anterior">
							</picture>
						</button>
					</div>
				</div> -->
				<?php if (have_rows('slides_de_cards')): ?>
					<div class="s-future__slide">
						<div class="swiper-wrapper">
							<?php while (have_rows('slides_de_cards')):
								the_row(); ?>
								<div class="swiper-slide">
									<div class="s-future__card">
										<div class="s-future__card__image">
											<picture>
												<?php
												$image = get_sub_field('imagem');
												if (!empty($image)): ?>
													<img src="<?php echo esc_url($image['url']); ?>"
														alt="<?php echo esc_attr($image['alt']); ?>" />
												<?php endif; ?>
											</picture>
										</div>
										<div class="s-future__card__info">
											<strong><?php the_sub_field('titulo') ?></strong>
											<p><?php the_sub_field('texto') ?></p>
										</div>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					</div>
				<?php else: endif; ?>
			</div>
		</div>
	</section>
	
	
	
	<?php
	$ads = get_field('ads_group');
	if ($ads['link']): ?>

<!-- 		<section class="s-ads">
			<div class="container">
				<div class="s-ads__content">
					<?php
					$link = $ads['link'];
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
						?>
						<a class="s-ads__content" href="<?php echo esc_url($link_url); ?>"
							target="<?php echo esc_attr($link_target); ?>">
							<picture class="s-banner__image">
								<?php
								$image = $ads['imagem_desk'];
								$imageMobile = $ads['imagem_mobile'];
								if (!empty($image)): ?>
									<img class="s-ads__full" src="<?php echo esc_url($image['url']); ?>"
										alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>

								<?php if (!empty($imageMobile)): ?>
									<img class="s-ads__mobile" src="<?php echo esc_url($imageMobile['url']); ?>"
										alt="<?php echo esc_attr($imageMobile['alt']); ?>" />
								<?php endif; ?>
							</picture>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section> -->

	<?php endif; ?>
	
<!-- 	<section class="s-faq">
		<div class="container">
			<div class="s-faq__heading">
				<h2 class="s-faq__title"><?php the_field('titulo_sec12') ?></h2>
				<p class="s-faq__text"><?php the_field('texto_sec12', false, false) ?></p>

			</div>


			<?php if (have_rows('faq')): ?>
				<div class="s-faq__accordion">
					<?php while (have_rows('faq')):
						the_row(); ?>

						<div class="s-faq__question">
							<div class="s-faq__header">
								<h3 class="s-faq__question__title"><?php the_sub_field('pergunta') ?></h3>
								<picture class="s-faq__icon">
									<img src="<?php echo get_template_directory_uri() ?>/assets/icons/cursos/icon-accordion.svg"
										alt="seta">
								</picture>
							</div>
							<p class="s-faq__question__text"><?php the_sub_field('resposta') ?></p>
						</div>
					<?php endwhile; ?>
				</div>
			<?php else: endif; ?>

		</div>
	</section> -->
</main>
<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>
<?php get_footer('', array('script' => 'template-cursos')); ?>
