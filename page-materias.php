<?php
// Template Name: Materias
get_header('blog', array('style' => 'materias'));

// Get current page number
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$eventos_id = get_cat_ID('Eventos');
$noticias_id = get_cat_ID('Notícias');

$args = array(
	'posts_per_page' => 9,
	'post_status' => 'publish',
	'orderby' => 'date',
	'order' => 'DESC',
	'paged' => $paged,
	'category__not_in' => array($eventos_id, $noticias_id),
);

$allposts_query = new WP_Query($args);

if ($allposts_query->have_posts()):
	while (have_posts()):
		the_post();
		?>

		<section class="s-categories">
			<div class="s-categories__content">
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
			</div>
		</section>

		<section class="s-results">
			<div class="container">
				<div class="s-results__header">
					<h2 class="s-results__title">Mais sobre o assunto</h2>

					<div class="s-results__order">
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-order.svg" alt="Ordenar">
						</picture>
						<span>Ordenar por:</span>
						<strong>Mais recentes</strong>
						<picture>
							<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-arrowdown.svg" alt="Ordenar">
						</picture>
					</div>
				</div>
				<div class="s-results__content">
					<div class="s-results__grid">
						<?php if ($allposts_query->have_posts()): ?>
							<?php while ($allposts_query->have_posts()):
								$allposts_query->the_post(); ?>
								<a href="<?php echo get_permalink() ?>" class="s-results__post">
									<div class="s-results__post__image">
										<picture>
											<?php if (has_post_thumbnail()): ?>
												<img class="thumb" src="<?php echo get_the_post_thumbnail_url() ?>"
													alt="<?php echo get_the_post_thumbnail_caption() ?>">
											<?php else: ?>
												<img class="thumb"
													src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
													alt="imagem do post">
											<?php endif; ?>
										</picture>
									</div>
									<span class="s-results__post__category"><?php echo do_shortcode('[post_category]') ?></span>
									<h3 class="s-results__post__title"><?php echo the_title() ?></h3>
									<div class="s-results__post__info">
										<div class="s-results__post__date">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data">
											</picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>
										<div class="s-results__post__readtime">
											<picture>
												<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
													alt="icone de relogio">
											</picture>
											<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
										</div>
									</div>
								</a>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php endif; ?>
					</div>
					<?php
					$pagination_args = array(
						'total' => $allposts_query->max_num_pages,
						'current' => $paged,
						'prev_text' => '<img src="' . get_template_directory_uri() . '/assets/icons/icon-slide-prev-blue.svg" alt="Previous">',
						'next_text' => '<img src="' . get_template_directory_uri() . '/assets/icons/icon-slide-next-blue.svg" alt="Next">',
						'type' => 'array',
					);
					$pagination = paginate_links($pagination_args);
					?>

					<nav class="s-results__pagination">
						<?php if ($pagination): ?>
							<ul class="pagination">
								<?php foreach ($pagination as $page_link): ?>
									<li><?php echo $page_link; ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</nav>

				</div>
			</div>
		</section>

		<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>

		<?php
	endwhile;
endif;
get_footer('', array('script' => 'materias'));
?>
