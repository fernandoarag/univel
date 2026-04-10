<?php
// Template Name: Post
get_header('blog', array('style' => 'single')); ?>

<?php
if (have_posts()):
	while (have_posts()):
		the_post();
		?>
		<section class="s-hero">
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
					<?php
					$categories = get_the_category();
					if (!empty($categories)) {
						$category = $categories[0];
						$category_name = $category->name;
						$category_url = get_category_link($category->term_id);

						echo '<a href="' . esc_url($category_url) . '" class="s-hero__breadcrumb__category">' . esc_html($category_name) . '</a>';
					}
					?>
					<span>/</span>
					<strong><?php echo wp_trim_words(get_the_title(), 5, ' …'); ?></strong>
				</div>

				<h1 class="s-hero__title"><?php echo the_title() ?></h1>
				<div class="s-hero__info">
					<div class="s-hero__date">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
								alt="icone de data">
						</picture>
						<span><?php $post_date = get_the_date();
						echo esc_html($post_date) ?></span>
					</div>

					<div class="s-hero__readtime">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
								alt="icone de relogio">
						</picture>
						<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
					</div>
				</div>


				<?php
				if (has_post_thumbnail()): ?>
					<div class="s-hero__image">
						<picture><img src="<?php echo get_the_post_thumbnail_url() ?>" alt="<?php echo the_title() ?>">
						</picture>
					</div>


				<?php endif; ?>
			</div>
		</section>

		<section class="s-content">
			<div class="container"><?php echo the_content() ?></div>
		</section>

		<?php
		$ads = get_field('ads_posts_group', 'option');
		if ($ads): ?>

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

		<section class="s-infos">
			<div class="container">
				<div class="s-infos__author">
					<picture>
						<?php
						$user_id = get_the_author_meta('ID');
						$profile_picture = get_field('profile_picture', 'user_' . $user_id);
						if ($profile_picture) {
							echo '<img src="' . esc_url($profile_picture['url']) . '" alt="' . esc_attr(get_the_author_meta('display_name', $user_id)) . '">';
						} else {
							echo get_avatar($user_id, 96);
						}
						?>
					</picture>
					<span>Por <strong><?php echo get_author_name() ?></strong></span>
				</div>
				<div class="s-infos__tags">
					<?php
					$tags = get_the_tags();
					if ($tags) {
						foreach ($tags as $tag) {
							echo '<span>' . $tag->name . '</span>';
						}
					}
					?>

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

	endwhile;
endif;
get_footer('', array('script' => 'single'));
?>
