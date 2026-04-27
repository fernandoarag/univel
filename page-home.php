<?php
// Template Name: Home
get_header('', array('style' => 'home')); ?>

<section class="s-hero">
	<div class="swiper s-hero__slide">
		<div class="swiper-wrapper">
			<?php if (have_rows('banners')):
				while (have_rows('banners')):
					the_row(); ?>
					<?php
					$link = get_sub_field('banner_link');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
					?>
						<div class="swiper-slide">
							<a class="s-hero__banner" href="<?php echo esc_url($link_url); ?>"
								target="<?php echo esc_attr($link_target); ?>">
								<?php
								$image = get_sub_field('image_banner');
								$imagemobile = get_sub_field('image_banner_mobile');
								if (!empty($image)): ?>
									<img class="s-hero__imagefull" src="<?php echo esc_url($image['url']); ?>"
										alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
								<?php if (!empty($imagemobile)): ?>
									<img class="s-hero__imagemobile" src="<?php echo esc_url($imagemobile['url']); ?>"
										alt="<?php echo esc_attr($imagemobile['alt']); ?>" />
								<?php endif; ?>
							</a>
						</div>
					<?php endif; ?>
			<?php endwhile;
			else: endif; ?>
		</div>
	</div>
	<div class="container">
		<div class="s-hero__slidecontrol">
			<button class="s-hero__slidecontrol__button s-hero__slidecontrol__button--prev">
				<picture>
					<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
						alt="Slide anterior">
				</picture>
			</button>

			<button class="s-hero__slidecontrol__button s-hero__slidecontrol__button--next">
				<picture>
					<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
						alt="Slide anterior">
				</picture>
			</button>
		</div>

		<div class="s-hero__bullets"></div>
	</div>
</section>

<section class="s-search">
	<div class="container">
		<form action="" class="s-search__form">
			<h2 class="s-search__title">Qual curso você está buscando?</h2>
			<div class="s-search__inputbox">
				<picture class="icon-serch"><img
						src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-search.svg" alt="busca">
				</picture>
				<input type="text" name="busca" id="busca" placeholder="Escreva seu curso aqui">
				<span class="s-search__buttonclean">X</span>
				<div class="s-search__result">
					<?php while (have_rows('cursos_graduacao', 'option')):
						the_row(); ?>
						<?php
						$link = get_sub_field('card_link');
						if ($link):
							$link_url = $link['url'];
							$link_title = $link['title'];
							$link_target = $link['target'] ? $link['target'] : '_self';
						?>
							<a class="s-search__result__link" href="<?php echo esc_url($link_url); ?>"
								target="<?php echo esc_attr($link_target); ?>">
								<?php echo $link_title ?>
								<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
									<path d="M12 6.99999L12 1M12 1L6 1M12 1L1 12" stroke="#28303F" stroke-width="1.5"
										stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</a>
						<?php endif; ?>
					<?php endwhile; ?>
				</div>
			</div>
		</form>
		<?php if (have_rows('cards')): ?>
			<div class="s-search__cards">
				<?php while (have_rows('cards')):
					the_row(); ?>
					<?php
					$link = get_sub_field('link');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
					?>
						<a class="s-search__item" href="<?php echo esc_url($link_url); ?>"
							target="<?php echo esc_attr($link_target); ?>">
							<picture>
								<img src="<?php the_sub_field('icon') ?>" alt="<?php echo esc_attr($link_title) ?>">
							</picture>
							<?php echo esc_html($link_title); ?>
						</a>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
		<?php else: endif; ?>
		<?php if (have_rows('bignumbers')): ?>
			<div class="s-search__bignumbers">
				<?php while (have_rows('bignumbers')):
					the_row(); ?>
					<div class="s-search__numberitem">
						<strong><?php the_sub_field('number') ?></strong>
						<span><?php the_sub_field('text') ?></span>
					</div>
				<?php endwhile; ?>
			</div>
		<?php else: endif; ?>
	</div>
</section>

<section class="s-univel">
	<div class="container">
		<div class="s-univel__heading">
			<h2 class="s-univel__title"><?php the_field('title_univel') ?></h2>
			<p class="s-univel__text"><?php the_field('text_univel') ?></p>
		</div>

		<?php if (have_rows('cursos_graduacao', 'option')): ?>

			<div class="s-univel__list">
				<?php while (have_rows('cursos_graduacao', 'option')):
					the_row(); ?>
					<?php
					$link = get_sub_field('card_link');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
					?>
						<a class="s-univel__card" href="<?php echo esc_url($link_url); ?>"
							target="<?php echo esc_attr($link_target); ?>" data-type="graduacao">
							<picture>
								<?php
								$image = get_sub_field('card_image');
								if (!empty($image)): ?>
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
							</picture>
							<div class="s-univel__card__info">
								<h3><?php echo $link_title ?></h3>
								<div class="s-univel__card__tags">
									<?php
									$tags = get_sub_field('modalidade');
									if ($tags):
										foreach ($tags as $tag): ?>
											<span><?php echo $tag; ?></span>
									<?php endforeach;
									endif; ?>
								</div>
							</div>
							<div class="s-univel__card__text">
								<p><?php the_sub_field('card_text') ?></p>
								<span data-arrow="right">Saiba mais</span>
							</div>
						</a>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
		<?php else: endif; ?>

	</div>
</section>

<section class="s-about">
	<div class="container">
		<div class="s-about__banner">
			<picture><?php
								$image = get_field('image');
								if (!empty($image)): ?>
					<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
				<?php endif; ?>
			</picture>
			<h2><?php the_field('title') ?></h2>
		</div>
		<?php if (have_rows('cards_about')):
			while (have_rows('cards_about')):
				the_row(); ?>
				<div class="s-about__card">
					<picture><?php
										$image = get_sub_field('icon');
										if (!empty($image)): ?>
							<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
						<?php endif; ?>
					</picture>
					<h3><?php the_sub_field('title') ?></h3>
					<p><?php the_sub_field('text') ?></p>
				</div>
		<?php endwhile;
		else: endif; ?>
	</div>
</section>

<section class="s-structure">
	<div class="container">
		<div class="s-sctructure__info">
			<h2 class="s-structure__title"><?php the_field('title_structure') ?></h2>
			<p class="s-structure__text"><?php the_field('text_structure') ?></p>
			<?php
			$link = get_field('link_structure');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
			?>
				<a class="s-structure__link" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>"
					data-arrow="right"><?php echo esc_html($link_title); ?></a>
			<?php endif; ?>
		</div>

		<div class="s-structure__images">
			<?php
			$images = get_field('imagens_univel');
			if ($images): ?>
				<?php foreach ($images as $index => $image): ?>
					<picture class="s-structure__fig" style="order: <?php echo $index + 1; ?>;"
						data-type="<?php echo esc_attr($image['title']); ?>">
						<img src="<?php echo esc_url($image['sizes']['large']); ?>"
							alt="<?php echo esc_attr($image['title']); ?>" />
					</picture>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="s-study">
	<div class="container">
		<div class="s-study__grid">
			<h2 class="s-study__title"><?php the_field('study_title') ?></h2>
			<?php if (have_rows('study_options')): ?>
				<?php while (have_rows('study_options')):
					the_row(); ?>
					<?php
					$link = get_sub_field('study_link');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
					?>
						<a class="s-study__link" href="<?php echo esc_url($link_url); ?>"
							target="<?php echo esc_attr($link_target); ?>">
							<picture>
								<?php
								$image = get_sub_field('study_icon');
								if (!empty($image)): ?>
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
							</picture>
							<?php echo esc_html($link_title); ?>
						</a>
					<?php endif; ?>
				<?php endwhile; ?>
			<?php else: endif; ?>
		</div>
		<picture class="s-study__image">
			<?php
			$image = get_field('study_image_right');
			if (!empty($image)): ?>
				<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
			<?php endif; ?>
		</picture>
	</div>
</section>

<?php include(get_template_directory() . '/includes/programs.php'); ?>

<section class="s-parallax"></section>

<section class="s-extension">
	<div class="container">
		<div class="s-extension__heading">
			<h2 class="s-extension__title"><?php the_field('extension_title') ?></h2>
			<p class="s-extension__text"><?php the_field('extension_text', false, false) ?></p>
		</div>

		<div class="s-extension__info">
			<div class="s-extension__steps">
				<div class="s-extension__steps__content">
					<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-extension1.svg"
							alt="icone"></picture>
					<span>Ensino</span>
				</div>

				<div class="s-extension__steps__content">
					<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-extension2.svg"
							alt="icone"></picture>
					<span>Pesquisa</span>
				</div>

				<div class="s-extension__steps__content">
					<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-extension3.svg"
							alt="icone"></picture>
					<span>Extensão</span>
				</div>
			</div>

			<?php
			$link = get_field('extension_link');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
			?>
				<a class="s-extension__link" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>" data-arrow="right">
					<?php echo esc_html($link_title); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="s-banner">
	<div class="container">
		<?php
		$link = get_field('banner_link');
		if ($link):
			$link_url = $link['url'];
			$link_title = $link['title'];
			$link_target = $link['target'] ? $link['target'] : '_self';
		?>
			<a class="s-banner__link" href="<?php echo esc_url($link_url); ?>"
				target="<?php echo esc_attr($link_target); ?>">
				<picture class="s-banner__image">
					<?php
					$image = get_field('banner_image');
					$imageMobile = get_field('banner_image_mobile');
					if (!empty($image)): ?>
						<img class="s-banner__full" src="<?php echo esc_url($image['url']); ?>"
							alt="<?php echo esc_attr($image['alt']); ?>" />
					<?php endif; ?>

					<?php if (!empty($imageMobile)): ?>
						<img class="s-banner__mobile" src="<?php echo esc_url($imageMobile['url']); ?>"
							alt="<?php echo esc_attr($imageMobile['alt']); ?>" />
					<?php endif; ?>
				</picture>
			</a>
		<?php endif; ?>
	</div>
</section>

<section class="s-blog">
	<div class="container">
		<div class="s-blog__heading">
			<h2 class="s-blog__title">Blog da Univel</h2>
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
			<a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="s-blog__link"
				data-arrow="right">Ver
				mais posts</a>
		</div>

	</div>
</section>

<section class="s-polos">
	<div class="container">
		<div class="s-polos__heading">
			<h2 class="s-polos__title"><?php the_field('polo_title') ?></h2>
			<p class="s-polos__text"><?php the_field('polo_text') ?></p>
		</div>

		<?php if (have_rows('logos_polo')): ?>
			<div class="s-polos__logos">
				<?php while (have_rows('logos_polo')):
					the_row(); ?>
					<picture class="s-polos__logo">
						<?php
						$image = get_sub_field('logo');
						if (!empty($image)): ?>
							<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
						<?php endif; ?>
					</picture>
				<?php endwhile; ?>
			</div>
		<?php else: endif; ?>
	</div>
</section>


<?php include(get_template_directory() . '/includes/contact-blog.php'); ?>

<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>

<?php get_footer('', array('script' => 'home')); ?>