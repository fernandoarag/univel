<?php
get_header('blog', array('style' => 'single-video')); ?>

<section class="s-hero">
	<div class="s-hero__header">
		<div class="container">
			<span class="s-hero__title">Vídeos</span>
			<?php
			$link = get_field('link_do_youtube', 'options');
			if ($link):
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
				?>
				<a class="s-hero__link" href="<?php echo esc_url($link_url); ?>"
					target="<?php echo esc_attr($link_target); ?>">
					<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-youtube.svg" alt="">
					</picture>
					<?php echo esc_html($link_title); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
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
			<a href="<?php echo get_home_url() ?>/blog/videos-univel" class="s-hero__breadcrumb__category">Vídeos</a>
			<span>/</span>
			<strong><?php echo wp_trim_words(get_the_title(), 5, ' …'); ?></strong>
		</div>
	</div>
</section>

<section class="s-content">
	<div class="container">
		<div class="s-content__info">
			<h1 class="s-content__title"><?php echo the_title() ?></h1>
			<div class="s-content__date">
				<picture>
					<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
						alt="icone de data">
				</picture>
				<span><?php $post_date = get_the_date();
				echo esc_html($post_date) ?></span>
			</div>
			<div class="s-content__wrapper">
				<?php echo the_content() ?>
			</div>
		</div>
		<div class="s-content__card">
			<?php the_field('embed_video') ?>
		</div>
	</div>
</section>
<?php
$ads = get_field('ads_video_group', 'option');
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
				<?php
				$category = get_queried_object();
				$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
				$args = array(
					'post_type' => 'videos',
					'orderby' => get_query_var('orderby'),
					'order' => get_query_var('order'),
					'paged' => $paged
				);

				$custom_query = new WP_Query($args);
				if ($custom_query->have_posts()):
					while ($custom_query->have_posts()):
						$custom_query->the_post(); ?>
						<div class="swiper-slide">
							<a href="<?php echo get_permalink(); ?>" class="s-related__post">
								<div class="s-related__post__image">
									<div class="s-related__post__icon">
										<picture><img
												src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-play.svg"
												alt=""></picture>
									</div>
									<picture class="s-related__post__bg">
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
								<span class="s-related__post__category">Vídeo</span>
								<h3 class="s-related__post__title"><?php echo the_title() ?></h3>
								<div class="s-related__post__date">
									<picture>
										<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
											alt="icone de data">
									</picture>
									<span><?php echo esc_html(get_the_date()); ?></span>
								</div>
							</a>
						</div>
					<?php endwhile;
					wp_reset_postdata();
				endif;
				?>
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
get_footer('', array('script' => 'single-video'));
?>