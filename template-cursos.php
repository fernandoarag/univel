<?php
// Template Name: Template Cursos
get_header('', array('style' => 'template-cursos')); ?>

<main>
	<section class="s-hero">
		<div class="container">
			<div class="s-hero__heading">
				<span class="s-hero__tag">graduação</span>
				<h1 class="s-hero__title"><?php echo the_title() ?></h1>
				<p class="s-hero__text"><?php the_field('texto_hero') ?></p>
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

			<?php if (have_rows('infos')): ?>
				<ul class="s-hero__info">
					<?php while (have_rows('infos')):
						the_row(); ?>
						<li class="s-hero__info__box">
							<div class="s-hero__info__image">
								<picture>
									<?php
									$image = get_sub_field('icon_info');
									if (!empty($image)): ?>
										<img src="<?php echo esc_url($image['url']); ?>"
											alt="<?php echo esc_attr($image['alt']); ?>" />
									<?php endif; ?>
								</picture>
							</div>

							<p class="s-hero__info__text">
								<?php the_sub_field('titulo_info') ?>
								<span><?php the_sub_field('resposta_info') ?></span>
							</p>
						</li>
					<?php endwhile; ?>
				</ul>
			<?php else: endif; ?>

		</div>
	</section>

	<section class="s-univel">
		<div class="container">
			<div class="s-univel__content">
				<h2 class="s-univel__title"><?php the_field('titulo_sec2') ?></h2>

				<div class="s-univel__download">
					<picture class="s-univel__download__icon">
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-document.svg"
							alt="icone">
					</picture>
					<span class="s-univel__download__title"><?php the_field('title_download') ?></span>
					<a href="<?php the_field('file_download') ?>" download class="s-univel__download__link"
						data-arrow="right">
						Baixar documento
					</a>
				</div>
			</div>

			<?php if (have_rows('cards')): ?>
				<ul class="s-univel__list">
					<?php while (have_rows('cards')):
						the_row(); ?>
						<li class="s-univel__card">
							<picture class="s-univel__icon">
								<?php
								$image = get_sub_field('icon');
								if (!empty($image)): ?>
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
							</picture>
							<h3 class="s-univel__card__title"><?php the_sub_field('titulo') ?></h3>
							<p class="s-univel__card__text"><?php the_sub_field('texto') ?></p>
						</li>
					<?php endwhile; ?>
				</ul>
			<?php else: endif; ?>
		</div>
		<div class="s-univel__image">
		</div>
	</section>

	<section class="s-future">
		<div class="container">
			<div class="s-future__heading">
				<div class="s-future__column">
					<h2 class="s-future__title"><?php the_field('titulo_sec3') ?></h2>
					<p class="s-future__subtitle"><?php the_field('subtitulo_sec3') ?>
					</p>
				</div>

				<p class="s-future__text"><?php the_field('descricao_sec3') ?>
				</p>
			</div>

			<div class="s-future__main">
				<div class="s-future__row">
					<h3 class="s-future__secondtitle"><?php the_field('segundo_titulo_sec3') ?></h3>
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

				<?php if (have_rows('slide_de_areas')): ?>
					<div class="s-future__slide">
						<div class="swiper-wrapper">
							<?php while (have_rows('slide_de_areas')):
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
	$images = get_field('galeria');
	if ($images): ?>
		<section class="s-gallery">
			<div class="container">

				<div class="s-gallery__grid">
					<button class="s-gallery__button" anchor="highlight">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/cursos/icon-gallery.svg"
								alt="icone de galeria">
						</picture>
						Ver todas as fotos
					</button>
					<div class="s-gallery__content">
						<?php foreach ($images as $index => $image): ?>
							<div class="s-gallery__photo">
								<picture>
									<img src="<?php echo esc_url($image['sizes']['large']); ?>"
										alt="<?php echo esc_attr($image['alt']); ?>"
										title="<?php echo esc_attr($image['title']); ?>" />
								</picture>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

			</div>
		</section>
	<?php endif; ?>

	<section class="s-about">
		<div class="container">
			<div class="s-about__info">
				<h2 class="s-about__title"><?php the_field('titulo_sec4') ?></h2>

				<?php if (have_rows('lista_sec4')): ?>
					<div class="s-about__list">
						<?php while (have_rows('lista_sec4')):
							the_row(); ?>
							<div class="s-about__item">
								<h3 class="s-about__item__title"><?php the_sub_field('titulo') ?></h3>
								<p class="s-about__item__text"><?php the_sub_field('texto') ?></p>
							</div>
						<?php endwhile; ?>
					</div>
				<?php else: endif; ?>

			</div>

			<div class="s-about__image">
				<picture>
					<?php
					$image = get_field('imagem_sec4');
					if (!empty($image)): ?>
						<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
					<?php endif; ?>
				</picture>
			</div>
		</div>
	</section>

	<section class="s-matriz">
		<div class="container">
			<div class="s-matriz__main">
				<?php
				$image = get_field('primeira_imagem');
				$quantity = get_field('quantidade_de_docentes');
				if (!empty($image) && $quantity === 'um'): ?>
					<div class="s-matriz__image s-matriz__image--first">
						<picture>
							<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
						</picture>
					</div>
				<?php endif; ?>

				<?php
				$first = get_field('primeiro_bloco');
				if ($first): ?>
					<div class="s-matriz__card s-matriz__card--first">
						<span class="s-matriz__card__hat"><?php echo esc_attr($first['hat']) ?></span>
						<h3 class="s-matriz__card__title"><?php echo htmlspecialchars_decode(esc_html($first['titulo'])) ?>
						</h3>
						<p class="s-matriz__card__text"><?php echo esc_attr($first['texto']) ?></p>
					</div>
				<?php endif; ?>

				<?php
				$second = get_field('segundo_bloco');
				if ($second): ?>
					<div class="s-matriz__card s-matriz__card--first">
						<span class="s-matriz__card__hat"><?php echo esc_attr($second['hat']) ?></span>
						<h3 class="s-matriz__card__title"><?php echo htmlspecialchars_decode(esc_html($second['titulo'])) ?>
						</h3>
						<p class="s-matriz__card__text"><?php echo esc_attr($second['texto']) ?></p>
						<div class="s-matriz__card__files">
							<?php if ($second['file_matriz']): ?>
								<a href="<?php echo esc_attr($second['file_matriz']) ?>" download class="s-matriz__card__link"
									data-arrow="right">
									Grade curricular presencial
								</a>
							<?php endif; ?>

							<?php if ($second['file_matriz_ead']): ?>
								<a href="<?php echo esc_attr($second['file_matriz_ead']) ?>" download
									class="s-matriz__card__link  s-matriz__card__link--ead" data-arrow="right">
									Grade curricular EAD
								</a>
							<?php endif; ?>
							
							<?php if ($second['file_matriz_semipresencial']): ?>
								<a href="<?php echo esc_attr($second['file_matriz_semipresencial']) ?>" download
									class="s-matriz__card__link  s-matriz__card__link--ead" data-arrow="right">
									Grade curricular Semipresencial
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>


				<?php
				$docente1 = get_field('primeiro_docente');
				if ($docente1): ?>
					<div class="s-matriz__docente">
						<?php
						$docente_image = $docente1['image'];
						if ($docente_image): ?>
							<picture class="s-matriz__docente__image">
								<img src="<?php echo esc_url($docente1['image']['url']); ?>"
									alt="<?php echo esc_attr($docente1['image']['alt']); ?>" />
							</picture>
						<?php endif; ?>
						<div class="s-matriz__docente__info">
							<span><?php echo esc_attr($docente1['hat']) ?></span>
							<h3><?php echo esc_attr($docente1['nome']) ?></h3>
							<a href="<?php echo esc_url($docente1['link']); ?>" data-arrow="right" download>Acessar
								currículo</a>
							<hr />
							<a href="mailto:<?php echo esc_attr($docente1['email']) ?>">
								<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-email.svg"
										alt="<?php echo esc_attr($docente1['nome']) ?>"></picture>
								<?php echo esc_attr($docente1['email']) ?>
							</a>
						</div>
					</div>
				<?php endif; ?>
				<?php
				$quantity = get_field('quantidade_de_docentes');
				$docente2 = get_field('segundo_docente');
				if ($docente2 && $quantity === 'dois'): ?>
					<div class="s-matriz__docente">
						<picture class="s-matriz__docente__image">
							<img src="<?php echo esc_url($docente2['image']['url']); ?>"
								alt="<?php echo esc_attr($docente2['image']['alt']); ?>" />
						</picture>
						<div class="s-matriz__docente__info">
							<span><?php echo esc_attr($docente2['hat']) ?></span>
							<h3><?php echo esc_attr($docente2['nome']) ?></h3>
							<a href="<?php echo esc_url($docente2['link']); ?>" data-arrow="right" download>Acessar
								currículo</a>
							<hr />
							<a href="mailto:<?php echo esc_attr($docente2['email']) ?>">
								<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-email.svg"
										alt="<?php echo esc_attr($docente2['nome']) ?>"></picture>
								<?php echo esc_attr($docente2['email']) ?>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<?php if ($docente1['nome']): ?>
			<div class="s-matriz__corpodocente">
				<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-corpodocente.svg"
						alt="corpo docente">
				</picture>
				<h3>Corpo Docente</h3>
				<span><?php the_field('message_docente') ?></span>
				
				<?php 
					if ($docente1['nome'] == "Vanessa Bordin"): 
						echo '<a href="https://www.univel.br/wp-content/uploads/2025/04/Corpo Docente do Curso de Enfermagem.pdf" download>Baixar PDF</a>';
					else:
				?>
						<a href="<?php the_field('file_corpodocente', 'option') ?>" download>Baixar PDF <picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-download.svg" alt="corpo docente"> </picture></a>
				<?php endif; ?>	
			</div>
			<?php endif; ?>	
		</div>
	</section>

	<section class="s-structure">
		<div class="container">
			<div class="s-structure__heading">
				<h2 class="s-structure__title"><?php the_field('titulo_sec6') ?></h2>
				<div class="s-structure__column">
					<p class="s-structure__text"><?php the_field('descricao_sec6') ?></p>
					<?php
					$link = get_field('link_sec6');
					if ($link) {
						print_external_link($link['url'], $link['title'], 's-structure__link', 'right');
					}
					?>
				</div>
			</div>
		</div>
		<div class="s-structure__image">
		</div>
	</section>

	<?php
	$featured_posts = get_field('projetos_univel');
	if ($featured_posts): ?>
		<section class="s-projects">
			<div class="container">
				<div class="s-projects__main">
					<div class="s-projects__info">
						<h2 class="s-projects__title"><?php the_field('titulo_sec7') ?></h2>
						<p class="s-projects__text"><?php the_field('texto_sec7', false, false) ?>
						</p>
						<?php
						$link = get_field('link_sec7');
						if ($link) {
							print_external_link($link['url'], $link['title'], 's-projects__link', 'right');
						}
						?>
					</div>

					<div class="s-projects__list">
						<?php foreach ($featured_posts as $post):
							setup_postdata($post); ?>
							<div class="s-projects__card">
								<picture class="s-projects__card__image">
									<img src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/imagem-projeto1.webp"
										alt="imagem do projeto">
								</picture>
								<div class="s-projects__card__main">
									<h3 class="s-projects__card__title"><?php echo the_title() ?></h3>
									<p class="s-projects__card__text">
										<?php echo wp_trim_words(strip_tags(get_the_excerpt()), 20) ?>
									</p>
									<a href="<?php echo the_permalink() ?>" class="s-projects__card__link"
										data-arrow="right">Acessar
										projeto</a>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
		wp_reset_postdata(); ?>
	<?php endif; ?>

	<?php
	$ads = get_field('ads_group');
	if ($ads['link']): ?>

		<section class="s-ads">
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
		</section>

	<?php endif; ?>
	<!-- removido em 17/04/2025 temporariamente por razão da medicina. -->
	<?php /*include (get_template_directory() . '/includes/register.php');*/ ?>


	<?php include (get_template_directory() . '/includes/investment.php'); ?>

	<section class="s-blog">
		<div class="container">
			<div class="s-blog__heading">
				<h2 class="s-blog__title"><?php the_field('titulo_sec10') ?></h2>
				<?php
				$link = get_field('link_sec10');
				if ($link) {
					print_external_link($link['url'], $link['title'], 's-blog__link', 'right');
				}
				?>

			</div>

			<div class="swiper s-blog__slide">
				<div class="swiper-wrapper">

					<?php
					$featured_posts = get_field('artigos_blog');
					if ($featured_posts): ?>
						<?php foreach ($featured_posts as $post):
							setup_postdata($post); ?>
							<div class="swiper-slide">
								<a href="<?php echo get_permalink(); ?>" class="s-blog__post">
									<div class="s-blog__post__image">
										<picture class="s-blog__post__bg">
											<?php
											if (has_post_thumbnail()): ?>
												<img class="thumb" src="<?php echo get_the_post_thumbnail_url() ?>"
													alt="<?php echo get_the_post_thumbnail_caption() ?>">

											<?php else: ?>
												<img class="thumb"
													src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
													alt="imagem do post">

											<?php endif; ?>
										</picture>
									</div>
									<span class="s-blog__post__category"><?php echo do_shortcode('[post_category]') ?></span>
									<h3 class="s-blog__post__title"><?php echo the_title() ?></h3>
									<div class="s-blog__post__info">
										<div class="s-blog__post__date">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data">
											</picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>

										<div class="s-blog__post__readtime">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
													alt="icone de relogio">
											</picture>
											<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
										</div>
									</div>
								</a>
							</div>
						<?php endforeach; ?>
						<?php
						wp_reset_postdata(); ?>
					<?php endif; ?>
					<?php
					$args = array(
						'post_type' => 'post',
						'orderby' => get_query_var('orderby'),
						'order' => get_query_var('order'),
						'posts_per_page' => 9,
						'paged' => 1
					);

					$custom_query = new WP_Query($args);
					if ($custom_query->have_posts()):
						while ($custom_query->have_posts()):
							$custom_query->the_post(); ?>
							<div class="swiper-slide">
								<a href="<?php echo get_permalink(); ?>" class="s-blog__post">
									<div class="s-blog__post__image">
										<picture class="s-blog__post__bg">
											<?php
											if (has_post_thumbnail()): ?>
												<img class="thumb" src="<?php echo get_the_post_thumbnail_url() ?>"
													alt="<?php echo get_the_post_thumbnail_caption() ?>">

											<?php else: ?>
												<img class="thumb"
													src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
													alt="imagem do post">

											<?php endif; ?>
										</picture>
									</div>
									<span class="s-blog__post__category"><?php echo do_shortcode('[post_category]') ?></span>
									<h3 class="s-blog__post__title"><?php echo the_title() ?></h3>
									<div class="s-blog__post__info">
										<div class="s-blog__post__date">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data">
											</picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>

										<div class="s-blog__post__readtime">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
													alt="icone de relogio">
											</picture>
											<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
										</div>
									</div>
								</a>
							</div>
						<?php endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>
			</div>

			<div class="s-blog__controller">
				<div class="s-blog__bullets"></div>
				<div class="s-blog__slidecontrol">
					<button class="s-blog__slidecontrol__button s-blog__slidecontrol__button--prev">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
								alt="Slide anterior">
						</picture>
					</button>

					<button class="s-blog__slidecontrol__button s-blog__slidecontrol__button--next">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
								alt="Slide anterior">
						</picture>
					</button>
				</div>
			</div>
		</div>
	</section>

	<?php include (get_template_directory() . '/includes/contact-cursos.php'); ?>


	<section class="s-faq">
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
	</section>
</main>
<div class="gallery-modal">
	<div class="gallery-modal__header">
		<div class="container">

			<p class="gallery-modal__title">
				Galeria <span><?php echo the_title() ?></span>
			</p>

			<button class="gallery-modal__back">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path d="M14 17L10 12L14 7" stroke="white" stroke-width="1.5" stroke-linecap="round"
						stroke-linejoin="round" />
				</svg>
				Voltar
			</button>
		</div>
	</div>


	<div class="gallery-modal__grid">
		<div class="container">
			<?php
			$images = get_field('galeria');
			if ($images): ?>
				<?php foreach ($images as $index => $image): ?>
					<div class="s-gallery__photo">
						<picture>
							<img src="<?php echo esc_url($image['sizes']['large']); ?>"
								alt="<?php echo esc_attr($image['alt']); ?>" title="<?php echo esc_attr($image['title']); ?>" />
							<?php if ($image['caption']): ?>
								<legend><?php echo esc_attr($image['caption']); ?></legend>
							<?php endif; ?>
						</picture>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>

	<div class="gallery-modal__slidewrapper">
		<div class="container">
			<button class="gallery-modal__closebutton">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<path
						d="M16.773 15.7123C17.0659 16.0052 17.0659 16.4801 16.773 16.773C16.4801 17.0658 16.0052 17.0658 15.7123 16.773L16.773 15.7123ZM7.22706 8.28767C6.93416 7.99478 6.93416 7.51991 7.22706 7.22701C7.51995 6.93412 7.99482 6.93412 8.28772 7.22701L7.22706 8.28767ZM15.7123 7.22706C16.0052 6.93417 16.4801 6.93417 16.773 7.22706C17.0659 7.51996 17.0659 7.99483 16.773 8.28772L15.7123 7.22706ZM8.28772 16.773C7.99482 17.0659 7.51995 17.0659 7.22706 16.773C6.93416 16.4801 6.93416 16.0052 7.22706 15.7123L8.28772 16.773ZM15.7123 16.773L7.22706 8.28767L8.28772 7.22701L16.773 15.7123L15.7123 16.773ZM16.773 8.28772L8.28772 16.773L7.22706 15.7123L15.7123 7.22706L16.773 8.28772Z"
						fill="white" />
				</svg>
			</button>
			<div class="swiper gallery-modal__slide">
				<div class="swiper-wrapper"></div>
			</div>
			<div class="gallery-modal__controller">
				<button class="gallery-modal__button--prev prev">
					<svg xmlns="http://www.w3.org/2000/svg" width="58" height="58" viewBox="0 0 58 58" fill="none">
						<path d="M33.926 41.0376L24.2964 29.0006L33.926 16.9635" stroke="#E7216C" stroke-width="2.16667"
							stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>

				<button class="gallery-modal__button--next next">
					<svg xmlns="http://www.w3.org/2000/svg" width="58" height="58" viewBox="0 0 58 58" fill="none">
						<path d="M24.074 41.0376L33.7037 29.0006L24.074 16.9635" stroke="#E7216C" stroke-width="2.16667"
							stroke-linecap="round" stroke-linejoin="round" />
					</svg>
				</button>
			</div>
			<div class="gallery-modal__pagination"></div>
		</div>
	</div>
</div>

<!-- removido em  17/04/2025 por conta da medicina -->
<div style="display:none;" class="menu-anchor">
	<div class="container">
		<div class="menu-anchor__buttons">
			<button class="menu-anchor__backtop">
				<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M22.666 22.6665L15.9993 17.3332L9.33268 22.6665" stroke="white" stroke-width="1.5"
						stroke-linecap="round" stroke-linejoin="round" />
					<path d="M22.666 14.6665L15.9993 9.33317L9.33268 14.6665" stroke="white" stroke-width="1.5"
						stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</button>
			<a href="https://vestibular.univel.br/#/inscricao-vestibular-agendado" class="menu-anchor__cta">Faça seu
				Vestibular Online</a>
		</div>
		<div class="menu-anchor__nav">
			<div class="menu-anchor__list">
			</div>
		</div>
	</div>
</div>
<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>
<?php get_footer('', array('script' => 'template-cursos')); ?>
