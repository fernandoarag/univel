<?php
// Template Name: Univelcast
get_header('blog', array('style' => 'univelcast')); ?>

<section class="s-hero">
	<div class="s-hero__header">
		<div class="container">
			<h1 class="s-hero__title"><?php echo the_title() ?></h1>

		</div>
	</div>
	<div class="s-hero__main">
		<div class="container">
			<div class="s-hero__breadcrumb">
				<a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="s-hero__breadcrumb__home">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-house.svg"
							alt="ícone de inicio">
					</picture>
					<span>Blog</span>
				</a>
				<span>/</span>
				<strong><?php echo the_title() ?></strong>
			</div>
			<div class="s-hero__content">
				<div class="s-hero__first">
					<?php
					$category = get_queried_object();
					$args = array(
						'post_type' => 'univelcast',
						'orderby' => get_query_var('orderby'),
						'order' => get_query_var('order'),
						'posts_per_page' => 1,
					);

					$custom_query = new WP_Query($args);
					if ($custom_query->have_posts()):
						while ($custom_query->have_posts()):
							$custom_query->the_post(); ?>
							<a href="<?php echo get_permalink(); ?>" class="s-hero__first__post">
								<div class="s-hero__first__post__image">
									<picture class="s-hero__first__post__bg">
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
								<span class="s-hero__first__post__category">Univelcast</span>
								<h3 class="s-hero__first__post__title"><?php echo the_title() ?></h3>
								<div class="s-hero__first__post__date">
									<picture>
										<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
											alt="icone de data">
									</picture>
									<span><?php echo esc_html(get_the_date()); ?></span>
								</div>
							</a>
						<?php endwhile;
						wp_reset_postdata();
					endif;
					?>
				</div>

				<div class="s-hero__list">
					<?php
					$category = get_queried_object();
					$args = array(
						'post_type' => 'univelcast',
						'orderby' => get_query_var('orderby'),
						'order' => get_query_var('order'),
						'posts_per_page' => 3,
						'offset' => 1,
					);
					$custom_query = new WP_Query($args); ?>
					<?php while ($custom_query->have_posts()):
						$custom_query->the_post(); ?>
						<a href="<?php echo get_permalink() ?>" class="s-hero__list__post">
							<div class="s-hero__list__post__image">
								<picture class="s-hero__list__post__bg">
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
							<div class="s-hero__list__post__content">
								<span class="s-hero__list__post__category">Univelcast</span>
								<h3 class="s-hero__list__post__title"><?php echo the_title() ?></h3>
								<div class="s-hero__list__post__info">
									<div class="s-hero__list__post__date">
										<picture>
											<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
												alt="icone de data">
										</picture>
										<span><?php $post_date = get_the_date();
										echo esc_html($post_date) ?></span>
									</div>
								</div>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="s-results">
	<div class="container">
		<div class="s-results__header">
			<h2 class="s-results__title">Mais sobre o assunto</h2>
		</div>
		<div class="s-results__content">
			<div class="s-results__grid">
				<?php
				$current_page = get_query_var('paged');
				$current_page = max(1, $current_page);
				$per_page = 9;
				$offset_start = 4;
				$offset = ($current_page - 1) * $per_page + $offset_start;

				$args = array(
					'post_type' => 'univelcast',
					'post_status' => 'publish',
					'posts_per_page' => $per_page,
					'offset' => $offset,
					'paged' => $current_page,
				);
				$custom_query = new WP_Query($args);
				$total_rows = max(0, $custom_query->found_posts - $offset_start);
				$total_pages = ceil($total_rows / $per_page);
				?>

				<?php if ($custom_query->have_posts()): ?>
					<?php while ($custom_query->have_posts()):
						$custom_query->the_post(); ?>
						<a href="<?php echo get_permalink(); ?>" class="s-results__post">
							<div class="s-results__post__image">
								<picture class="s-results__post__bg">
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
							<span class="s-results__post__category">Univelcast</span>
							<h3 class="s-results__post__title"><?php echo the_title() ?></h3>
							<div class="s-results__post__date">
								<picture>
									<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
										alt="icone de data">
								</picture>
								<span><?php echo esc_html(get_the_date()); ?></span>
							</div>
						</a>
					<?php endwhile; ?>
				</div>

				<nav class="s-results__pagination">
					<ul class="pagination">
						<?php
						echo paginate_links(
							array(
								'total' => $total_pages,
								'current' => $current_page,
								'show_all' => true,
								'prev_text' => '<img src="' . get_template_directory_uri() . '/assets/icons/icon-slide-prev-blue.svg" alt="Previous">',
								'next_text' => '<img src="' . get_template_directory_uri() . '/assets/icons/icon-slide-next-blue.svg" alt="Next">',
							)
						)
							?>
					</ul>
				</nav>
			<?php endif;
				wp_reset_query(); ?>
		</div>
	</div>
</section>

<section class="s-related">
	<div class="container">
		<h2 class="s-related__title">Conteúdos relacionados</h2>

		<div class="swiper s-related__slide">
			<div class="swiper-wrapper">
				<?php $related = get_posts(
					array(
						'category__in' => wp_get_post_categories($post->ID),
						'posts_per_page' => 9,
						'post__not_in' => array($post->ID)
					)
				);
				if ($related)
					foreach ($related as $post) {
						setup_postdata($post); ?>
						<div class="swiper-slide">
							<a href="<?php echo get_permalink() ?>" class="s-related__post">
								<div class="s-related__post__image">
									<picture>
										<img class="thumb"
											src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
											alt="imagem do post">
									</picture>
								</div>
								<div class="s-related__post__content">
									<span class="s-related__post__category"><?php echo do_shortcode('[post_category]') ?></span>
									<h3 class="s-related__post__title"><?php echo the_title() ?></h3>
									<div class="s-related__post__info">
										<div class="s-related__post__date">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data">
											</picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>

										<div class="s-related__post__readtime">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
													alt="icone de relogio">
											</picture>
											<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
										</div>
									</div>
								</div>
							</a>
						</div>
					<?php }
				wp_reset_postdata(); ?>
			</div>

		</div>

		<div class="s-related__controller">
			<div class="s-related__bullets"></div>
			<div class="s-related__slidecontrol">
				<button class="s-related__slidecontrol__button s-related__slidecontrol__button--prev">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-prev-blue.svg"
							alt="Slide anterior">
					</picture>
				</button>

				<button class="s-related__slidecontrol__button s-related__slidecontrol__button--next">
					<picture>
						<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-slide-next-blue.svg"
							alt="Slide anterior">
					</picture>
				</button>
			</div>
		</div>
	</div>
</section>

<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>
<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>

<?php
get_footer('', array('script' => 'univelcast'));
?>
