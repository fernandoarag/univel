<?php
/* ACF Fields */
$f_logo = get_field('f_logo', 'options') ?: null;
$f_description = get_field('f_description', 'options') ?: null;
$f_copy = get_field('f_copy', 'options') ?: null;
?>

<footer class="footer-start-carreiras">
	<div class="footer-start-carreiras__container container">

		<div class="footer-start-carreiras__container--menu">
			<div class="footer-start-carreiras__container--menu-left">
				<?php if ($f_logo): ?>
					<img src="<?= esc_url($f_logo['url']); ?>" alt="<?= esc_attr($f_logo['alt']); ?>" title="<?= esc_attr($f_logo['title']); ?>">
				<?php endif; ?>

				<?php if ($f_description): ?>
					<p><?= esc_html($f_description); ?></p>
				<?php endif; ?>
			</div>

			<?php if (have_rows('f_add_menu', 'options')):
				while (have_rows('f_add_menu', 'options')): the_row();
					$f_add_menu_title = get_sub_field('f_add_menu_title');
			?>
					<nav class="footer-start-carreiras__container--menu-links">
						<h4><?= esc_html($f_add_menu_title); ?></h4>

						<?php if (have_rows('f_add_menu_item', 'options')): ?>
							<ul>
								<?php while (have_rows('f_add_menu_item', 'options')): the_row();
									$link = get_sub_field('link');
								?>
									<li>
										<a href="<?= esc_url($link['url']); ?>" target="<?= esc_attr($link['target'] ?: '_self'); ?>" rel="noopener noreferrer">
											<?= esc_html($link['title']); ?>
										</a>
									</li>
								<?php endwhile; ?>
							</ul>
						<?php endif; ?>
					</nav>
			<?php endwhile;
			endif; ?>
		</div>

		<div class="footer-start-carreiras__container--copyright">
			<p class="text-white/35 text-xs">
				© <?= date('Y') . " " . esc_html($f_copy) ?>
			</p>
		</div>

	</div>
</footer>

<?php wp_footer() ?>
</body>

</html>