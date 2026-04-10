<?php
/* ACF Fields */
$title = get_field('title') ?: null;
$description = get_field('description') ?: null;
$video_url = get_field('video_url') ?: null;

use function Univel\Inc\get_dynamic_block_ID;
use function Univel\Inc\get_dynamic_block_classes;

if ($block && $video_url): ?>

	<!-- ACF/video -->
	<section id="<?= get_dynamic_block_ID($block); ?>" class="section-video <?= get_dynamic_block_classes($block); ?>">
		<!-- Background texture -->
		<div class="section-video__texture"></div>

		<!-- Wave divider top -->
		<svg class="section-video__divider-top" viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none">
			<path data-loc="client/src/components/VideoSection.tsx:32" d="M0,60 C360,10 720,70 1440,30 L1440,80 L0,80 Z" fill="#0B1D42"></path>
		</svg>

		<div class="section-video__container container">
			<?php if ($title || $description): ?>
				<div class="section-video__container-title">
					<?php if ($title): ?>
						<h2><?= $title ?></h2>
					<?php endif; ?>

					<?php if ($description): ?>
						<p><?= $description ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="section-video__container-video">
				<div class="section-video__container-video__container relative rounded-2xl overflow-hidden shadow-2xl shadow-black/40 border border-white/10">
					<!-- Glow effect behind video -->
					<div class="section-video__container-video__container-glow"></div>

					<div class="section-video__container-video__container-iframe">
						<?php
						preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $video_url, $matches);
						$video_id = $matches[1] ?? null;

						if (!empty($video_id)) : ?>
							<iframe
								src="<?= esc_url("https://www.youtube.com/embed/{$video_id}?rel=0&modestbranding=1") ?>"
								title="<?= esc_attr(get_the_title()) ?>"
								allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
								allowfullscreen
								loading="lazy">
							</iframe>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php endif;
unset($title, $description, $video_url, $video_id);
?>