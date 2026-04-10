<?php

/**
 * LP Start Carreiras – Options Page
 *
 * Registra a página de opções ACF somente se existir ao menos
 * uma página publicada usando o template `template-lp-start-carreiras.php`.
 *
 * @package Univel
 */

declare(strict_types=1);

namespace Univel\LpCarreiras;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Verifica se existe alguma página publicada com o template da LP Carreiras.
 */
function lp_carreiras_template_exists(): bool
{
	$pages = get_pages([
		'meta_key'   => '_wp_page_template',
		'meta_value' => 'template-lp-start-carreiras.php',
		'post_status' => 'publish',
		'number'     => 1, // só precisa saber se existe 1
	]);

	return ! empty($pages);
}

/**
 * Registra a Options Page de topo no admin, condicionalmente.
 */
function register_lp_carreiras_options_page(): void
{
	if (! function_exists('acf_add_options_page')) {
		return;
	}

	if (! lp_carreiras_template_exists()) {
		return;
	}

	acf_add_options_page([
		'page_title'  => __('Configurações - LP Start Carreiras'),
		'menu_title'  => __('Configurações - LP Start Carreiras'),
		'menu_slug'   => 'lp-start-carreiras-options',
		'icon_url'    => 'dashicons-edit-page',
		'capability'  => 'edit_posts',
		'position'    => '4.6',
		'redirect'    => false,
	]);
}

add_action('acf/init', __NAMESPACE__ . '\\register_lp_carreiras_options_page');
