<section class="s-register">
	<div class="container">
		<div class="s-register__box"></div>
		<div class="s-register__box s-register__box--second"></div>
		<div class="s-register__content">
			<span class="s-register__ball"></span>
			<h2 class="s-register__title"><?php the_field('titulo_sec8', 'options') ?></h2>

			<?php if (have_rows('bloco_de_informacoes', 'options')): ?>
				<div class="s-register__list">
					<?php while (have_rows('bloco_de_informacoes', 'options')):
						the_row();
						$link = get_sub_field('link', 'options');
						if ($link):
							$link_url = $link['url'];
							$link_target = $link['target'] ? $link['target'] : '_self';
							?>
							<a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"
								class="s-register__card">
								<picture class="s-register__card__icon">
									<?php
									$image = get_sub_field('icone');
									if (!empty($image)): ?>
										<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
									<?php endif; ?>
								</picture>
								<div class="s-register____column">
									<h3 class="s-register__card__title"><?php the_sub_field('titulo', 'options') ?></h3>
									<p class="s-register__card__text"><?php the_sub_field('texto', 'options') ?></p>
								</div>
							</a>
						<?php endif; ?>
					<?php endwhile; ?>

					<?php
					$link = get_field('link_da_pap', 'options');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
						?>
						<a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"
							class="s-register__card  s-register__card--highlight">
							<picture class="s-register__card__icon">
								<?php
								$image = get_field('logo_pap', 'options');
								if (!empty($image)): ?>
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
								<?php endif; ?>
							</picture>
							<div class="s-register____column">
								<button class="s-register__card__link">
									<?php echo esc_html($link_title); ?>
								</button>
							</div>
						</a>
					<?php endif; ?>
				</div>
			<?php else: endif; ?>
		</div>
	</div>
</section>
