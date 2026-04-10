<?php
// Template Name: Materiais
get_header('blog', array('style' => 'materiais')); ?>

<section class="s-hero">
	<div class="s-hero__header">
		<div class="container">
			<h1 class="s-hero__title"><?php echo the_title() ?></h1>
		</div>
	</div>
</section>


<section class="s-results">
	<div class="container">
		<div class="s-results__breadcrumb">
			<a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="s-results__breadcrumb__home">
				<picture>
					<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-house.svg"
						alt="ícone de inicio">
				</picture>
				<span>Blog</span>
			</a>
			<span>/</span>
			<strong><?php echo the_title() ?></strong>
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
					<small>126</small>
				</button>

				<button class="s-results__filters__button">
					<span></span>
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
						<g clip-path="url(#clip0_6020_8311)">
							<path
								d="M13.3333 14.6666H3.33325C2.22868 14.6666 1.33325 13.7712 1.33325 12.6666V3.33325C1.33325 2.22868 2.22868 1.33325 3.33325 1.33325H9.99992C11.1045 1.33325 11.9999 2.22868 11.9999 3.33325V5.33325M13.3333 14.6666C12.5969 14.6666 11.9999 14.0696 11.9999 13.3333V5.33325M13.3333 14.6666C14.0696 14.6666 14.6666 14.0696 14.6666 13.3333V6.66659C14.6666 5.93021 14.0696 5.33325 13.3333 5.33325H11.9999M3.99992 4.66659H9.33325M3.99992 7.99992H9.33325M3.99992 11.3333H6.66659"
								stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
								stroke-linejoin="round" />
						</g>
						<defs>
							<clipPath id="clip0_6020_8311">
								<rect width="16" height="16" fill="white" />
							</clipPath>
						</defs>
					</svg>
					Guia Avançado
					<small>126</small>
				</button>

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
					E-books
					<small>126</small>
				</button>
			</div>

			<div class="s-results__content">
				<div class="s-results__grid">
					<a href="<?php echo get_permalink() ?>" class="s-results__post">
						<div class="s-results__post__image">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/images/cursos/thumb-post.webp"
									alt="imagem do post">
							</picture>
						</div>
						<span class="s-results__post__category">Guia Avançado</span>
						<h3 class="s-results__post__title">O que mais cai na prova de residência da SCMSP, e o que não
							cai na prova</h3>
						<div class="s-results__post__date">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/icons/icon-date.svg"
									alt="icone de data">
							</picture>
							<span><?php $post_date = get_the_date();
							echo esc_html($post_date) ?></span>
						</div>
					</a>
				</div>

				<button class="s-results__showmore" data-arrow="right">
					Ver mais
				</button>
			</div>
		</div>


	</div>
</section>

<?php include (get_template_directory() . '/includes/contact-blog.php'); ?>

<?php
get_footer('', array('script' => 'materiais'));
?>
