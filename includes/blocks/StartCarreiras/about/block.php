<?php
/* ACF Fields */
$title = get_field('title') ?: null;
$description = get_field('description') ?: null;

use function Univel\Inc\get_dynamic_block_ID;
use function Univel\Inc\get_dynamic_block_classes;

if ($block && have_rows('cards')): ?>

	<!-- ACF/about -->
	<section id="<?= get_dynamic_block_ID($block); ?>" class="section-about <?= get_dynamic_block_classes($block); ?>">
		<div id="section-about__subtitle"></div>

		<div class="section-about__container container">
			<?php if ($title || $description): ?>
				<div class="title">
					<?php if ($title): ?>
						<h2><?= $title ?></h2>
					<?php endif; ?>

					<?php if ($description): ?>
						<p><?= $description ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="cards">
				<?php while (have_rows('cards')) : the_row();
					$c_icon = get_sub_field('icon') ?: null;
					$c_title = get_sub_field('title') ?: null;
					$c_description = get_sub_field('description') ?: null;
					$c_tags = get_sub_field('tags') ?: [];
					$c_button = get_sub_field('button') ?: null;
				?>
					<div class="group">
						<div class="card">
							<?php if ($c_icon): ?>
								<div class="icon__container">
									<img class="icon" alt="Icone - <?= $c_title ?? "do card " . wp_generate_uuid4() ?>" src="<?= $c_icon['url'] ?: '' ?>">
								</div>
							<?php endif; ?>

							<?php if ($c_title): ?>
								<h3><?= $c_title ?></h3>
							<?php endif; ?>

							<?php if ($c_description): ?>
								<p><?= $c_description ?></p>
							<?php endif; ?>

							<?php if (have_rows('tags')) : ?>
								<div class="tags">
									<?php while (have_rows('tags')) : the_row();
										$tag = get_sub_field('tag') ?: null;
										echo $tag ? "<span>{$tag}</span>" : '';
									endwhile;
									unset($c_tags, $tag) ?>
								</div>
							<?php endif; ?>

							<?php if ($c_button): ?>
								<a href="<?= $c_button['url'] ?>" class="button-primary-start-carreiras" target="<?= $c_button['target'] ?? '_self' ?>" rel="noopener noreferrer">
									<?= $c_button['title'] ?? 'Acesse a Plataforma' ?>
									<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
										<path data-loc="client/src/components/PillarCards.tsx:141" stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
									</svg>
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endwhile;
				unset($c_title, $c_description, $c_icon, $c_tags, $c_button); ?>
			</div>

		</div>
	</section>

<?php endif;
unset($title, $description, $icon, $tags, $link);
?>
