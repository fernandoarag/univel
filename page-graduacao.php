<?php
// Template Name: Graduação
get_header('', array('style' => 'graduacao')); ?>

<section class="s-hero">
	<div class="container">
		<h1 class="s-hero__title"><?php echo the_title() ?></h1>
	</div>
</section>

<section class="s-search">
	<div class="container">
		<form action="" class="s-search__form">
			<div class="s-search__inputbox">
				<picture class="icon-serch"><img
						src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-search.svg" alt="busca">
				</picture>
				<input type="text" name="busca" id="busca" placeholder="Escreva seu curso aqui">
				<span class="s-search__buttonclean">X</span>
			</div>
		</form>
		<div class="s-search__modalidade">
			<strong>Modalidades:</strong>
			<span>Selecione a modalidade
			</span>
			<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
				<path d="M5.83337 8.33398L10 11.6673L14.1667 8.33398" stroke="#00A4DB" stroke-width="1.5"
					stroke-linecap="round" stroke-linejoin="round" />
			</svg>

			<div class="s-search__modalidade__dropdown">
				<span>Presencial</span>
				<span>Semipresencial</span>
				<span>EAD</span>
				<span>Ambos</span>
			</div>
		</div>
	</div>
</section>

<section class="s-univel">
	<div class="container">
		<div class="s-univel__heading">
			<h2 class="s-univel__title">Conheça nossos cursos de Gradução</h2>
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
										<?php endforeach; endif; ?>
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
		<div class="s-univel__pagination">
			<button class="s-univel__prev disabled">
				<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
					<path d="M23.3333 11.666L16.6666 19.9993L23.3333 28.3327" stroke="#00A4DB" stroke-width="1.5"
						stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</button>

			<div class="s-univel__pages">
			</div>

			<button class="s-univel__next">
				<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
					<path d="M16.6667 28.334L23.3334 20.0007L16.6667 11.6673" stroke="#00A4DB" stroke-width="1.5"
						stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</button>
		</div>

		<div class="s-univel__result"></div>
	</div>
</section>

<section class="s-blog">
	<div class="container">
		<div class="s-blog__heading">
			<h2 class="s-blog__title">Novidades da Univel</h2>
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

<?php include (get_template_directory() . '/includes/programs.php'); ?>

<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>
<script src="<?php echo get_template_directory_uri() ?>/js/libs/swiper/swiper.min.js"></script>

<?php get_footer('', array('script' => 'graduacao')); ?>