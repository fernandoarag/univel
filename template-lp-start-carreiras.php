<?php

/**
 * Template Name: Template Start Carreiras
 *
 * @package WordPress
 * @subpackage Univel
 * @author Fernando Malveira Aragão
 * @link <https://fernandoarag.vercel.app/>
 * @since 09/04/2026
 */

get_header('lp-start-carreiras', ['style' => 'lp-start-carreiras']); ?>

<main>
	<?php if (have_posts()) :
		while (have_posts()) : the_post();
			echo the_content();
		endwhile;

	else: ?>
		<p><?php _e('Desculpe, nenhum conteúdo encontrado.'); ?></p>
	<?php endif; ?>
</main>

<?php get_footer('lp-start-carreiras', ['script' => 'lp-start-carreiras']); ?>