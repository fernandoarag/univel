<section class="s-programs">
	<div class="container">
		<h2 class="s-programs__title"><?php the_field('title_programs', 'option') ?></h2>
		<?php if (have_rows('cards_programs', 'option')): ?>
			<div class="s-programs__cards">
				<?php while (have_rows('cards_programs', 'option')):
					the_row(); ?>
					<?php
					$link = get_sub_field('link', 'option');
					if ($link):
						$link_url = $link['url'];
						$link_title = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
						?>
						<a class="s-programs__item" href="<?php echo esc_url($link_url); ?>"
							target="<?php echo esc_attr($link_target); ?>">
							<?php if (get_sub_field('icon', 'option')): ?>
								<picture>
									<?php
									$image = get_sub_field('icon', 'option');
									if (!empty($image)): ?>
										<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
									<?php endif; ?>
								</picture>
							<?php else: ?>
								<strong><?php echo esc_html($link_title); ?></strong>
							<?php endif; ?>
							<small><?php the_sub_field('link_description', 'option') ?></small>
							<span data-arrow="right">Saiba mais</span>
						</a>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
		<?php else: endif; ?>
	</div>
</section>
