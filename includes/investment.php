<section class="s-investment">
	<div class="container">
		<div class="s-investment__image">
			<picture>
				<?php
				$image = get_field('imagem_sec9', 'options');
				if (!empty($image)): ?>
					<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
				<?php endif; ?>
			</picture>
		</div>

		<div class="s-investment__content">
			<div class="s-investment__heading">
				<h2 class="s-investment__title"><?php the_field('titulo_sec9', 'options') ?></h2>
				<div class="s-investment__row">
					<p class="s-investment__text"><?php the_field('texto_sec9', 'options') ?></p>
					<?php
					$link = get_field('link_sec9', 'options');
					if ($link) {
						print_external_link($link['url'], $link['title'], 's-investment__button', 'right');
					}
					?>
				</div>
			</div>

			<?php if (have_rows('horarios', 'options')): ?>
				<div class="s-investment__info">
					<span class="s-investment__info__title"><?php the_field('subtitulo_dos_horarios', 'options') ?></span>
					<?php while (have_rows('horarios', 'options')):
						the_row(); ?>
						<div class="s-investment__info__row">
							<picture>
								<img src="<?php echo get_template_directory_uri() ?>/assets/icons/cursos/icon-investment1.svg"
									alt="icone">
							</picture>
							<p><?php the_sub_field('horario_das_provas', 'options') ?></p>
						</div>
					<?php endwhile; ?>
				</div>
			<?php else: endif; ?>

			<?php if (have_rows('contato', 'options')): ?>
				<div class="s-investment__info">
					<span class="s-investment__info__title"><?php the_field('subtitulo_dos_contatos', 'options') ?></span>
					<?php while (have_rows('contato', 'options')):
						the_row(); ?>

						<div class="s-investment__info__row">
							<picture>
								<?php
								$image = get_sub_field('icone', 'options');
								if (!empty($image)): ?>
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
							</picture>
							<?php
							$link = get_sub_field('contato', 'options');
							if ($link):
								$link_url = $link['url'];
								$link_title = $link['title'];
								$link_target = $link['target'] ? $link['target'] : '_self';
								?>
								<a href="<?php echo esc_url($link_url); ?>"
									target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			<?php else: endif; ?>
		</div>
	</div>
</section>
