<?php
/* ACF Fields */
$background = get_field('background') ?: null;
$title = get_field('title') ?: null;
$description = get_field('description') ?: null;
$button = get_field('button') ?: null;
$image = get_field('image') ?: null;

use function Univel\Inc\get_dynamic_block_ID;
use function Univel\Inc\get_dynamic_block_classes;

if ($block): ?>

	<!-- ACF/start-carreiras-banner -->
	<section id="<?= get_dynamic_block_ID($block); ?>" class="section-hero-banner <?= get_dynamic_block_classes($block); ?>">
		<!-- Background image overlay -->
		<div class="section-hero-banner__overlay"
			style="<?= $background ? "background-image: url('{$background}');" : '' ?>">
		</div>

		<!-- Animated wave SVGs -->
		<svg class="section-hero-banner__wave" viewBox="0 0 1440 200" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
			<path d="M0,120 C360,40 720,180 1440,80 L1440,200 L0,200 Z" fill="#0B1D42" fill-opacity="0.6"></path>
			<path d="M0,150 C480,80 960,180 1440,100 L1440,200 L0,200 Z" fill="#0B1D42" fill-opacity="0.8"></path>
		</svg>

		<!-- Decorative curved lines -->
		<svg class="section-hero-banner__curved-line" viewBox="0 0 600 400" fill="none">
			<path d="M200,-50 C350,50 450,150 600,100" stroke="white" stroke-width="1.5" fill="none"></path>
			<path d="M250,-30 C400,70 500,170 650,120" stroke="white" stroke-width="1" fill="none"></path>
			<path d="M150,-70 C300,30 400,130 550,80" stroke="white" stroke-width="0.8" fill="none"></path>
		</svg>

		<svg class="section-hero-banner__curved-line-2" viewBox="0 0 400 300" fill="none">
			<path d="M-50,200 C50,100 150,250 300,150" stroke="#7C3AED" stroke-width="2" fill="none"></path>
			<path d="M-30,230 C70,130 170,280 320,180" stroke="#7C3AED" stroke-width="1.5" fill="none"></path>
		</svg>

		<div class="section-hero-banner__container container">
			<?php if ($title || $description || $button): ?>
				<div class="section-hero-banner__container--text">
					<?php if ($title): ?>
						<h1><?= $title ?></h1>
					<?php endif; ?>

					<?php if ($description): ?>
						<p><?= $description ?></p>
					<?php endif; ?>

					<?php if ($button): ?>
						<a href="<?= $button['url'] ?>" class="button-primary-start-carreiras" target="<?= $button['target'] ?? '_self' ?>" rel="noopener noreferrer">
							<?= $button['title'] ?>

							<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
								<path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
							</svg>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>


			<div class="section-hero-banner__container--image">
				<?php if ($image): ?>
					<div>
						<div></div>
						<?= wp_get_attachment_image($image, 'full') ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php endif;
unset($title, $description, $image, $button);
?>
