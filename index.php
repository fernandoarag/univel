<?php // Template Name: Blog ?>

<?php get_header('blog', array('style' => 'index')); ?>

<section class="s-hero">
	<div class="container">

		<?php
		$featured_post = get_field('post_destaque', 'option');
		if ($featured_post):
			$current_post = $featured_post->ID;
			$permalink = get_permalink($current_post);
			$has_thumb = has_post_thumbnail($current_post);
			$categories = get_the_category($current_post);
			if (!empty($categories)) {
				$first_category = $categories[0];
			} else {
				$first_category = null;
			}
			$post_date = get_the_date('d/m/Y', $current_post);
			?>
			<a href="<?php echo esc_url($permalink); ?>" class="s-hero__post s-hero__post--highlight">
				<picture class="s-hero__post__image">
					<?php if ($has_thumb): ?>
						<img class="thumb" src="<?php echo esc_url(get_the_post_thumbnail_url($current_post)); ?>"
							alt="<?php echo esc_attr(get_the_post_thumbnail_caption($current_post)); ?>">
					<?php else: ?>
						<img class="thumb"
							src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/cursos/thumb-post.webp"
							alt="imagem do post">
					<?php endif; ?>
				</picture>

				<div class="s-hero__post__content">
					<span class="s-hero__post__category">
						<?php echo $first_category->name ?>
					</span>
					<h1 class="s-hero__post__title"><?php echo $featured_post->post_title ?></h1>
					<div class="s-hero__post__info">
						<div class="s-hero__post__date">
							<picture><img
									src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/icons/icon-date.svg"
									alt="">
							</picture>
							<?php echo esc_html($post_date); ?></span>
						</div>

						<div class="s-hero__post__readtime">
							<picture><img
									src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/icons/icon-clock.svg"
									alt="">
							</picture>
							<?php echo do_shortcode('[read_time]') ?> de leitura
						</div>
					</div>

					<div class="s-hero__post__arrow">
						<picture><img
								src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/icons/icon-arrow-link.svg"
								alt="">
						</picture>
					</div>
				</div>
			</a>
		<?php endif; ?>

		<?php
		$featured_posts = get_field('post_destaque_2', 'option');
		if ($featured_posts):
			$limited_posts = array_slice($featured_posts, 0, 2);
			foreach ($limited_posts as $post):
				setup_postdata($post); ?>
				<a href="<?php echo get_permalink(); ?>" class="s-hero__post">
					<picture class="s-hero__post__image">
						<?php
						if (has_post_thumbnail()): ?>
							<img class="thumb" src="<?php echo get_the_post_thumbnail_url() ?>"
								alt="<?php echo get_the_post_thumbnail_caption() ?>">

						<?php else: ?>
							<img class="thumb" src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
								alt="imagem do post">

						<?php endif; ?>
					</picture>

					<div class="s-hero__post__content">
						<span class="s-hero__post__category">
							<?php echo do_shortcode('[post_category]') ?>
						</span>
						<h2 class="s-hero__post__title"><?php echo get_the_title(); ?></h2>
						<div class="s-hero__post__info">
							<div class="s-hero__post__date">
								<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
										alt="">
								</picture>
								<?php echo get_the_date('d/m/Y', $post->ID); ?>
							</div>

							<div class="s-hero__post__readtime">
								<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
										alt="">
								</picture>
								<?php echo do_shortcode('[read_time]') ?> de leitura
							</div>
						</div>
					</div>
				</a>
			<?php endforeach;
			wp_reset_postdata();
		endif; ?>

	</div>
</section>

<section class="s-categories">
	<div class="container">

		<button class="s-categories__link s-categories__link--all">Todas as categorias</button>
		<?php
		$categories = get_categories();
		$filtered_categories = array_filter($categories, function ($category) {
			if (in_array($category->name, ['Eventos', 'Notícias', 'Sem Categoria'])) {
				return false;
			}

			if ($category->parent != 0) {
				return false;
			}

			return true;
		});

		if (!empty($filtered_categories)): ?>

			<?php foreach ($filtered_categories as $category): ?>
				<a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="s-categories__link">
					<?php echo esc_html($category->name); ?>
				</a>
			<?php endforeach; ?>

		<?php endif; ?>

	</div>
</section>

<section class="s-last">
	<div class="container">
		<div class="s-last__content">
			<div class="s-last__header">
				<h2 class="s-last__title">Publicações recentes</h2>
				<?php
				$link = get_field('link_pagina_de_noticias', 'option');
				if ($link):
					$link_url = $link['url'];
					$link_title = $link['title'];
					$link_target = $link['target'] ? $link['target'] : '_self';
					?>
					<a class="s-last__link" data-arrow="right" href="<?php echo esc_url($link_url); ?>"
						target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
				<?php endif; ?>
			</div>

			<?php

			$args = array(
				'posts_per_page' => 4,
				'post_status' => 'publish',
				'orderby' => 'date',
				'order' => 'DESC',
			);

			$latest_posts_query = new WP_Query($args);

			if ($latest_posts_query->have_posts()): ?>
				<div class="s-last__grid">
					<?php while ($latest_posts_query->have_posts()):
						$latest_posts_query->the_post(); ?>
						<a href="<?php echo the_permalink() ?>" class="s-last__post">
							<div class="s-last__post__image">
								<picture>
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
							<span class="s-last__post__category"><?php echo do_shortcode('[post_category]') ?></span>
							<h3 class="s-last__post__title"><?php echo the_title() ?></h3>
							<div class="s-last__post__info">
								<div class="s-last__post__date">
									<picture>
										<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
											alt="icone de data">
									</picture>
									<span><?php $post_date = get_the_date();
									echo esc_html($post_date) ?></span>
								</div>

								<div class="s-last__post__readtime">
									<picture>
										<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
											alt="icone de relogio">
									</picture>
									<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
								</div>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>

		</div>


		<?php
		$ads = get_field('ads_blog', 'option');
		if ($ads['link']): ?>
			<?php
			$link = $ads['link'];
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
				?>
				<a class="s-last__banner" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>">
					<picture class="s-last__image">
						<?php
						$image = $ads['imagem_desk'];
						$imageMobile = $ads['imagem_mobile'];
						if (!empty($image)): ?>
							<img class="s-last__full" src="<?php echo esc_url($image['url']); ?>"
								alt="<?php echo esc_attr($image['alt']); ?>" />
						<?php endif; ?>

						<?php if (!empty($imageMobile)): ?>
							<img class="s-last__mobile" src="<?php echo esc_url($imageMobile['url']); ?>"
								alt="<?php echo esc_attr($imageMobile['alt']); ?>" />
						<?php endif; ?>
					</picture>
				</a>
			<?php endif; ?>

		<?php endif; ?>
</section>

<section class="s-videos">
	<div class="container">
		<div class="s-videos__heading">
			<h2 class="s-videos__title">Vídeos mais assistidos</h2>
			<?php
			$link = get_field('link_pagina_de_videos', 'option');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
				?>
				<a class="s-videos__link" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>">
					<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-youtube.svg"
							alt="youtube">
					</picture>
					<?php echo esc_html($link_title); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php

		$args = array(
			'posts_per_page' => 9,
			'post_status' => 'publish',
			'orderby' => 'date',
			'order' => 'DESC',
			'post_type' => 'videos',
		);

		$videos_posts_query = new WP_Query($args);

		if ($videos_posts_query->have_posts()): ?>

			<div class="swiper s-videos__slide">
				<div class="swiper-wrapper">
					<?php while ($videos_posts_query->have_posts()):
						$videos_posts_query->the_post(); ?>
						<div class="swiper-slide">
							<a href="<?php echo the_permalink() ?>" class="s-videos__post">
								<div class="s-videos__post__image">
									<div class="s-videos__post__icon">
										<picture><img
												src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-play.svg"
												alt=""></picture>
									</div>
									<picture>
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
								<span class="s-videos__post__category">Vídeo</span>
								<h3 class="s-videos__post__title"><?php echo the_title() ?></h3>
								<div class="s-videos__post__date">
									<picture>
										<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
											alt="icone de data">
									</picture>
									<span><?php $post_date = get_the_date();
									echo esc_html($post_date) ?></span>
								</div>
							</a>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>

		<div class="s-videos__controller">
			<div class="s-videos__bullets"></div>
			<div class="s-videos__slidecontrol">
				<button class="s-videos__slidecontrol__button s-videos__slidecontrol__button--prev">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
							alt="Slide anterior">
					</picture>
				</button>

				<button class="s-videos__slidecontrol__button s-videos__slidecontrol__button--next">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
							alt="Slide anterior">
					</picture>
				</button>
			</div>
		</div>
	</div>
</section>

<!-- <section class="s-materials">
	<div class="s-materials__line"></div>
	<div class="s-materials__line s-materials__line--second"></div>
	<div class="container">
		<div class="s-materials__heading">
			<h2 class="s-materials__title">Materiais</h2>
			<?php
			$link = get_field('link_pagina_de_materiais', 'option');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
				?>
				<a class="s-materials__link" data-arrow="right" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
			<?php endif; ?>

		</div>

		<div class="s-materials__content">
			<a href="#" class="s-materials__post">
				<div class="s-materials__post__image">
					<picture class="s-materials__post__bg">
						<img src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
							alt="imagem do post">
					</picture>
				</div>
				<span class="s-materials__post__category">Guia Avançado</span>
				<h3 class="s-materials__post__title">O que mais cai na prova de residência da SCMSP, e o que não
					cai na prova</h3>
				<div class="s-materials__post__date">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date-light.svg"
							alt="icone de data">
					</picture>
					<span>03/12/2021</span>
				</div>
			</a>

			<a href="#" class="s-materials__post">
				<div class="s-materials__post__image">
					<picture class="s-materials__post__bg">
						<img src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
							alt="imagem do post">
					</picture>
				</div>
				<span class="s-materials__post__category">Guia Avançado</span>
				<h3 class="s-materials__post__title">O que mais cai na prova de residência da SCMSP, e o que não
					cai na prova</h3>
				<div class="s-materials__post__date">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date-light.svg"
							alt="icone de data">
					</picture>
					<span>03/12/2021</span>
				</div>
			</a>

			<a href="#" class="s-materials__post">
				<div class="s-materials__post__image">
					<picture class="s-materials__post__bg">
						<img src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
							alt="imagem do post">
					</picture>
				</div>
				<span class="s-materials__post__category">Guia Avançado</span>
				<h3 class="s-materials__post__title">O que mais cai na prova de residência da SCMSP, e o que não
					cai na prova</h3>
				<div class="s-materials__post__date">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date-light.svg"
							alt="icone de data">
					</picture>
					<span>03/12/2021</span>
				</div>
			</a>
		</div>
	</div>
</section>

<section class="s-cast">
	<div class="container">
		<div class="s-cast__heading">
			<h2 class="s-cast__title">UnivelCast</h2>
			<?php
			$link = get_field('link_pagina_de_podcasts', 'option');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
				?>
				<a class="s-cast__link" data-arrow="right" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
			<?php endif; ?>
		</div>

		<?php

		$args = array(
			'posts_per_page' => 3,
			'post_status' => 'publish',
			'orderby' => 'date',
			'order' => 'DESC',
			'post_type' => 'univelcast'
		);

		$univelcast_posts_query = new WP_Query($args);

		if ($univelcast_posts_query->have_posts()): ?>
			<div class="s-cast__content">
				<?php while ($univelcast_posts_query->have_posts()):
					$univelcast_posts_query->the_post(); ?>
					<a href="<?php echo the_permalink() ?>" class="s-cast__post">
						<div class="s-cast__post__image">
							<picture>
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
						<span class="s-cast__post__category">Podcast</span>
						<h3 class="s-cast__post__title"><?php echo the_title() ?></h3>
						<div class="s-cast__post__date">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
									alt="icone de data">
							</picture>
							<span><?php $post_date = get_the_date();
							echo esc_html($post_date) ?></span>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</div>
</section> -->


<?php if (have_rows('postagens_instagram', 'option')): ?>
	<section class="s-instagram">
		<div class="container">
			<div class="s-instagram__heading">
				<h2 class="s-instagram__title">Acompanhe a Univel no Instagram</h2>

				<?php
				$link = get_field('link_instagram', 'option');
				if ($link):
					$link_url = $link['url'];
					$link_title = $link['title'];
					$link_target = $link['target'] ? $link['target'] : '_self';
					?>
					<a class="s-instagram__link" href="<?php echo esc_url($link_url); ?>"
						target="<?php echo esc_attr($link_target); ?>">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-instagram.svg"
								alt="instagram">
						</picture>
						<?php echo esc_html($link_title); ?>
					</a>
				<?php endif; ?>
			</div>
			<div class="swiper s-instagram__feed">
				<div class="swiper-wrapper">
					<?php while (have_rows('postagens_instagram', 'option')):
						the_row();
						$image = get_sub_field('imagem', 'option');
						$link = get_sub_field('link_da_postagem', 'option');
						$text = get_sub_field('descricao', 'option');
						?>
						<div class="swiper-slide">
							<a href="<?php echo $link ?>" target="_blank" rel="noreferrer nofollow" class="s-instagram__card">
								<picture class="s-instagram__card__thumb"><img src="<?php echo $image ?>" alt="<?php $text ?>">
								</picture>
								<div class="s-instagram__card__icons">
									<picture><img src="<?php echo get_template_directory_uri() ?>
							/assets/icons/icon-hearth.svg" alt="heart"></picture>

									<picture><img src="<?php echo get_template_directory_uri() ?>
							/assets/icons/icon-comment.svg" alt="comment"></picture>

									<picture><img src="<?php echo get_template_directory_uri() ?>
							/assets/icons/icon-share.svg" alt="share"></picture>

									<picture><img src="<?php echo get_template_directory_uri() ?>
							/assets/icons/icon-save.svg" alt="save"></picture>
								</div>

								<strong class="s-instagram__card__title">univeloficial</strong>
								<p class="s-instagram__card__text"><?php echo $text ?></p>
							</a>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
			<div class="s-instagram__controller">
				<div class="s-instagram__bullets"></div>
				<div class="s-instagram__slidecontrol">
					<button class="s-instagram__slidecontrol__button s-instagram__slidecontrol__button--prev">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
								alt="Slide anterior">
						</picture>
					</button>

					<button class="s-instagram__slidecontrol__button s-instagram__slidecontrol__button--next">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
								alt="Slide anterior">
						</picture>
					</button>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>


<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>

<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>
<?php get_footer('', array('script' => 'index')); ?>
