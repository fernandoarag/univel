<?php
// Template Name: Search
get_header('blog', array('style' => 'search')); ?>

<section class="s-hero">
	<div class="s-hero__wrapper">
		<div class="container">
			<h1 class="s-hero__title">Resultado da pesquisa</h1>
			<form method="get" role="search" action="<?php echo home_url('/'); ?>" class="s-hero__search">
				<div class="s-hero__inputbox">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
						<g clip-path="url(#clip0_6020_8275)">
							<path
								d="M12.3333 12.3333L14.6666 14.6666M13.9999 7.66659C13.9999 4.16878 11.1644 1.33325 7.66659 1.33325C4.16878 1.33325 1.33325 4.16878 1.33325 7.66659C1.33325 11.1644 4.16878 13.9999 7.66659 13.9999C11.1644 13.9999 13.9999 11.1644 13.9999 7.66659Z"
								stroke="#AAE2FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
						</g>
						<defs>
							<clipPath id="clip0_6020_8275">
								<rect width="16" height="16" fill="white" />
							</clipPath>
						</defs>
					</svg>
					<input type="search" name="s" id="search" value="<?php the_search_query(); ?>" />
				</div>
				<button type="submit">Buscar</button>
			</form>
		</div>
	</div>
</section>


<?php if ($wp_query->found_posts > 0): ?>
	<section class="s-results">
		<div class="container">
			<div class="s-results__header">
				<div class="s-results__counter">
					<?php echo $wp_query->found_posts; ?>
					<?php if ($wp_query->found_posts === 1): ?>
						resultado econtrado
					<?php else: ?>
						resultados encontrados
					<?php endif; ?> para <span>
						"<?php the_search_query(); ?>"
					</span>
				</div>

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

			<div class="s-results__main">
				<div class="s-results__filters">
					<h2>O que está buscando?</h2>
					<button class="s-results__filters__button  s-results__filters__button--active">
						<span></span>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
							<g clip-path="url(#clip0_6020_8304)">
								<path
									d="M1.33325 2.66659C1.33325 1.93021 1.93021 1.33325 2.66659 1.33325H5.33325C6.06963 1.33325 6.66659 1.93021 6.66659 2.66659V5.33325C6.66659 6.06963 6.06963 6.66659 5.33325 6.66659H2.66659C1.93021 6.66659 1.33325 6.06963 1.33325 5.33325V2.66659Z"
									stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
								<path
									d="M9.33325 2.66659C9.33325 1.93021 9.93021 1.33325 10.6666 1.33325H13.3333C14.0696 1.33325 14.6666 1.93021 14.6666 2.66659V5.33325C14.6666 6.06963 14.0696 6.66659 13.3333 6.66659H10.6666C9.93021 6.66659 9.33325 6.06963 9.33325 5.33325V2.66659Z"
									stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
								<path
									d="M1.33325 10.6666C1.33325 9.93021 1.93021 9.33325 2.66659 9.33325H5.33325C6.06963 9.33325 6.66659 9.93021 6.66659 10.6666V13.3333C6.66659 14.0696 6.06963 14.6666 5.33325 14.6666H2.66659C1.93021 14.6666 1.33325 14.0696 1.33325 13.3333V10.6666Z"
									stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
								<path
									d="M9.33325 10.6666C9.33325 9.93021 9.93021 9.33325 10.6666 9.33325H13.3333C14.0696 9.33325 14.6666 9.93021 14.6666 10.6666V13.3333C14.6666 14.0696 14.0696 14.6666 13.3333 14.6666H10.6666C9.93021 14.6666 9.33325 14.0696 9.33325 13.3333V10.6666Z"
									stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
							</g>
							<defs>
								<clipPath id="clip0_6020_8304">
									<rect width="16" height="16" fill="white" />
								</clipPath>
							</defs>
						</svg>
						Todos
						<small><?php echo $wp_query->found_posts; ?></small>
					</button>

					<?php
					global $query_string;
					$query_args = explode("&", $query_string);
					$search_query = array();
					foreach ($query_args as $key => $string) {
						$query_split = explode("=", $string);
						if (isset($query_split[0]) && isset($query_split[1])) {
							$search_query[$query_split[0]] = urldecode($query_split[1]);
						}
					}
					$search_query['post_type'] = array('post', 'univelcast', 'videos');

					$the_query = new WP_Query($search_query);
					if ($the_query->have_posts()):
						$videos_count = 0;
						$cast_count = 0;
						$post_count = 0;
						?>
						<?php while ($the_query->have_posts()):
							$the_query->the_post();
							if (get_post_type() === 'videos') {
								$videos_count++;
							}
							if (get_post_type() === 'univelcast') {
								$cast_count++;
							}

							if (get_post_type() === 'post') {
								$post_count++;
							}
							?>

						<?php endwhile ?>
						<button class="s-results__filters__button">
							<span></span>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
								<g clip-path="url(#clip0_6020_8318)">
									<path
										d="M14.6666 7.99992C14.6666 11.6818 11.6818 14.6666 7.99992 14.6666C4.31802 14.6666 1.33325 11.6818 1.33325 7.99992C1.33325 4.31802 4.31802 1.33325 7.99992 1.33325C10.1807 1.33325 12.1169 2.38038 13.3333 3.99927L13.9999 1.99992M9.5444 7.10549L7.44713 6.05686C6.78223 5.72441 5.99992 6.2079 5.99992 6.95129V9.04855C5.99992 9.79193 6.78223 10.2754 7.44713 9.94298L9.5444 8.89435C10.2814 8.52582 10.2814 7.47402 9.5444 7.10549Z"
										stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
										stroke-linejoin="round" />
								</g>
								<defs>
									<clipPath id="clip0_6020_8318">
										<rect width="16" height="16" fill="white" />
									</clipPath>
								</defs>
							</svg>
							Vídeos
							<small><?php echo $videos_count; ?></small>
						</button>
						<button class="s-results__filters__button">
							<span></span>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
								<path
									d="M14 10.6667V12C14 13.1046 13.1046 14 12 14C10.8954 14 10 13.1046 10 12V10.6667C10 9.5621 10.8954 8.66667 12 8.66667C13.1046 8.66667 14 9.5621 14 10.6667ZM14 10.6667V8C14 4.68629 11.3137 2 8 2C4.68629 2 2 4.68629 2 8V10.6667M2 10.6667V12C2 13.1046 2.89543 14 4 14C5.10457 14 6 13.1046 6 12V10.6667C6 9.5621 5.10457 8.66667 4 8.66667C2.89543 8.66667 2 9.5621 2 10.6667Z"
									stroke="currentColor" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="round" />
							</svg>
							UnivelCast
							<small><?php echo $cast_count; ?></small>
						</button>
						<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>

				<div class="s-results__content">
					<div class="s-results__grid">
						<?php
						global $query_string;
						$query_args = explode("&", $query_string);
						$search_query = array();
						foreach ($query_args as $key => $string) {
							$query_split = explode("=", $string);
							if (isset($query_split[0]) && isset($query_split[1])) {
								$search_query[$query_split[0]] = urldecode($query_split[1]);
							}
						}
						// Add pagination parameter
						$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
						$search_query['paged'] = $paged;

						$the_query = new WP_Query($search_query);
						if ($the_query->have_posts()): ?>
							<?php while ($the_query->have_posts()):
								$the_query->the_post(); ?>
								<?php if (get_post_type() === 'videos'): ?>
									<a href="<?php echo get_permalink() ?>" class="s-results__post s-results__post--video">
										<div class="s-results__post__image">
											<div class="s-results__post__icon">
												<picture><img
														src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-play.svg"
														alt=""></picture>
											</div>
											<picture class="s-results__post__bg">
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
										<span class="s-results__post__category">Vídeos</span>
										<h3 class="s-results__post__title"><?php echo the_title() ?></h3>
										<div class="s-results__post__date">
											<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data"></picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>
									</a>
								<?php elseif (get_post_type() === 'univelcast'): ?>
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
										<span class="s-results__post__category">Podcast</span>
										<h3 class="s-results__post__title"><?php echo the_title() ?></h3>
										<div class="s-results__post__date">
											<picture><img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
													alt="icone de data"></picture>
											<span><?php $post_date = get_the_date();
											echo esc_html($post_date) ?></span>
										</div>
									</a>
								<?php else: ?>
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
												<picture><img
														src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
														alt="icone de data"></picture>
												<span><?php $post_date = get_the_date();
												echo esc_html($post_date) ?></span>
											</div>
											<div class="s-results__post__readtime">
												<picture><img
														src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-clock.svg"
														alt="icone de relogio"></picture>
												<span><?php echo do_shortcode('[read_time]') ?> de leitura</span>
											</div>
										</div>
									</a>
								<?php endif; ?>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php endif; ?>
					</div>

					<?php
					$pagination_args = array(
						'total' => $the_query->max_num_pages,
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


		</div>
	</section>
<?php else: ?>
	<section class="s-noresult">
		<div class="container">
			<picture><img src="<?php echo get_template_directory_uri() ?>/assets/svg/notfound.svg" alt="sem resultados">
			</picture>
			<h2>Nenhum resultado encontrado para <span>”<?php the_search_query(); ?>”</span></h2>
			<p>Procure com outras palavras ou volte para a página inicial do Blog.</p>
			<a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" data-arrow="left">Voltar para o Blog</a>
		</div>
	</section>
<?php endif; ?>

<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>

<?php
get_footer('', array('script' => 'search'));
?>
