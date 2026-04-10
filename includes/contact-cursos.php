<section class="s-getintouch" id="formulario">
	<div class="container">
		<div class="s-getintouch__box"></div>
		<div class="s-getintouch__box s-getintouch__box--second"></div>
		<div class="s-getintouch__main">
			<div class="s-getintouch__ball"></div>
			<div class="s-getintouch__ball s-getintouch__ball--second"></div>
			<div class="s-getintouch__ball s-getintouch__ball--third"></div>
			<div class="s-getintouch__content">
				<div class="s-getintouch__info">
					<h2 class="s-getintouch__title"><?php the_field('titulo_contato', 'options') ?></h2>

					<?php if (have_rows('bloco_de_contato', 'options')): ?>
						<div class="s-getintouch__helpcenter">
							<?php while (have_rows('bloco_de_contato', 'options')):
								the_row();
								$link = get_sub_field('link', 'options');
								if ($link):
									$link_url = $link['url'];
									$link_target = $link['target'] ? $link['target'] : '_self';
									$link_title = $link['title'];
									?>

									<a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"
										class="s-getintouch__card">
										<picture class="s-getintouch__card__icon">
											<?php
											$image = get_sub_field('icone', 'options');
											if (!empty($image)): ?>
												<img src="<?php echo esc_url($image['url']); ?>"
													alt="<?php echo esc_attr($image['alt']); ?>" />
											<?php endif; ?>
										</picture>

										<span class="s-getintouch__card__text"><?php echo esc_html($link_title) ?></span>
									</a>
								<?php endif; ?>
							<?php endwhile; ?>
						</div>
					<?php else: endif; ?>
				</div>

				<?php echo do_shortcode('[contact-form-7 id="3f3e512" title="Formulários Cursos"]') ?>
			</div>
		</div>
	</div>
</section>
