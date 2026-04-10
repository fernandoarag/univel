<?php
/* ACF Fields */
$title = get_field('title') ?: null;
$description = get_field('description') ?: null;
$button = get_field('button') ?: null;

use function Univel\Inc\get_dynamic_block_ID;
use function Univel\Inc\get_dynamic_block_classes;

if ($block && have_rows('partners')): ?>

	<!-- ACF/partners -->
	<section id="<?= get_dynamic_block_ID($block); ?>" class="section-parceiros <?= get_dynamic_block_classes($block); ?>">
		<div class="section-parceiros__container container">
			<?php if ($title || $description): ?>
				<div class="section-parceiros__container-title">
					<?php if ($title) : ?>
						<h2><?= $title ?></h2>
					<?php endif; ?>

					<?php if ($description) : ?>
						<p><?= $description ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="section-parceiros__container-parceiros">
				<?php while (have_rows('partners')): the_row();
					$icon = get_sub_field('icon') ?: null;
					$link = get_sub_field('link') ?: null;
				?>
					<?= isset($link)
						? "<a href='{$link}' class='section-parceiros__container-parceiros--parceiro' target='_blank' style='cursor: pointer;' rel='noopener noreferrer'>"
						: "<div class='section-parceiros__container-parceiros--parceiro'>" ?>

					<img alt="<?= $icon["alt"] ?? $icon['title'] ?? "Icone da empresa parceira" ?>" src="<?= $icon['url'] ?>">

					<?= isset($link) ? '</a>' : '</div>' ?>
				<?php endwhile;
				unset($icon, $link) ?>
			</div>

			<?php if ($button): ?>
				<div class="section-parceiros__container-cta">
					<a href="<?= $button['url'] ?>" class="button-primary-start-carreiras" target="<?= $button['target'] ?? '_self' ?>" rel="noopener noreferrer">
						<?= $button['title'] ?>
						<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
							<path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
						</svg>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>

<?php endif;
unset($title, $description, $button);
?>