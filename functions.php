<?php

// Funções para Limpar o Header
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'start_post_rel_link', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');


//retirar estilo padrão da barra admin
add_action('get_header', 'my_filter_head');


function my_filter_head()
{
	remove_action('wp_head', '_admin_bar_bump_cb');
}

add_theme_support('post-thumbnails');

function custom_admin_footer_text()
{
	echo 'Desenvolvido por <a href="https://insanydesign.com" target="_blank">Insany Design</a>';
}

add_filter('admin_footer_text', 'custom_admin_footer_text');


// Função para verificar se um link é externo e adicionar o atributo target="_blank" se necessário
function print_external_link($url, $title, $classes = '', $data = '')
{
	$parsed_current_url = parse_url(home_url());
	$parsed_link_url = parse_url($url);
	$is_external = isset($parsed_link_url['host']) && isset($parsed_current_url['host']) && $parsed_link_url['host'] !== $parsed_current_url['host'];
	$target_attribute = $is_external ? 'target="_blank"' : '';
	$additional_classes = esc_attr($classes);
	$additional_data = esc_attr($data);
?>
	<a href="<?php echo esc_url($url); ?>" title="<?php echo esc_attr($title); ?>"
		class="<?php echo $additional_classes; ?>" data-arrow="<?php echo $additional_data; ?>" <?php echo $target_attribute; ?>><?php echo esc_html($title); ?></a>
	<?php
}

// Função para imprimir uma imagem com alt, title e classes adicionais
function print_image($image_id, $alt = '', $title = '', $classes = '')
{
	$image_url = wp_get_attachment_image_url($image_id, 'full');

	if ($image_url) {
		$additional_classes = esc_attr($classes);
	?>
		<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($alt); ?>"
			title="<?php echo esc_attr($title); ?>" class="<?php echo $additional_classes; ?>">
	<?php
	}
}

// Function to calculate read time
function calculate_read_time($content)
{
	$word_count = str_word_count(strip_tags($content));
	$reading_speed = 200;
	$read_time_minutes = ceil($word_count / $reading_speed);

	return $read_time_minutes;
}

function post_read_time_shortcode()
{
	$post_content = get_post_field('post_content', get_the_ID());
	$read_time = calculate_read_time($post_content);
	return $read_time . ' min' . ($read_time > 1 ? 's' : '');
}
add_shortcode('read_time', 'post_read_time_shortcode');

function exclude_pages_except_ids($query)
{
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	if ($query->is_search()) {

		$query->set('post_type', 'none');
	}
}
add_action('pre_get_posts', 'exclude_pages_except_ids');


function add_custom_post($query)
{
	if ($query->is_search && !is_admin()) {
		// Adicione os seus custom post types aqui
		$custom_post_types = array('videos', 'univelcast');

		$query->set('post_type', array_merge(array('post', 'page'), $custom_post_types));
	}
	return $query;
}
add_filter('pre_get_posts', 'add_custom_post');


function display_post_category()
{
	global $post;
	$categories = get_the_category($post->ID);
	if (!empty($categories)) {
		$category = $categories[0];
		$category_name = $category->name;
		return $category_name;
	}
	return '';
}
add_shortcode('post_category', 'display_post_category');


//custom de videos
function custom_post_type_videos()
{
	register_post_type(
		'videos',
		array(
			'label' => 'Videos',
			'description' => 'Videos',
			'public' => true,
			'show_ui' => true,
			'show_in_menu' => true,
			'menu_icon' => 'dashicons-format-video',
			'capability_type' => 'post',
			'map_meta_cap' => true,
			'hierarchical' => false,
			'rewrite' => array('slug' => 'videos-univel', 'with_front' => true),
			'query_var' => true,
			'supports' => array('title', 'editor', 'page-attributes', 'post-formats', 'thumbnail', 'tags'),
			'taxonomies' => array('post_tag'),
			'show_in_rest' => true,

			'labels' => array(
				'name' => 'Vídeos',
				'singular_name' => 'Vídeos',
				'menu_name' => 'Vídeos',
				'add_new' => 'Adicionar Novo',
				'add_new_item' => 'Adicionar Novo Vídeo',
				'edit' => 'Editar',
				'edit_item' => 'Editar Vídeo',
				'new_item' => 'Novo Vídeo',
				'view' => 'Ver Vídeo',
				'view_item' => 'Ver Vídeos',
				'search_items' => 'Procurar Vídeos',
				'not_found' => 'Nenhum Vídeo Encontrado',
				'not_found_in_trash' => 'Nenhum Vídeo Encontrado no Lixo',
			)
		)
	);
}
add_action('init', 'custom_post_type_videos');

function custom_post_type_univelcast()
{
	register_post_type(
		'univelcast',
		array(
			'label' => 'Univelcasts',
			'description' => 'Univelcast',
			'public' => true,
			'show_ui' => true,
			'show_in_menu' => true,
			'menu_icon' => 'dashicons-microphone',
			'capability_type' => 'post',
			'map_meta_cap' => true,
			'hierarchical' => false,
			'rewrite' => array('slug' => 'univelcasts', 'with_front' => true),
			'query_var' => true,
			'supports' => array('title', 'editor', 'page-attributes', 'post-formats', 'thumbnail', 'tags'),
			'taxonomies' => array('post_tag'),
			'show_in_rest' => true,

			'labels' => array(
				'name' => 'Univelcasts',
				'singular_name' => 'Univelcast',
				'menu_name' => 'Univelcast',
				'add_new' => 'Adicionar Novo',
				'add_new_item' => 'Adicionar Novo Univelcast',
				'edit' => 'Editar',
				'edit_item' => 'Editar Univelcast',
				'new_item' => 'Novo Univelcast',
				'view' => 'Ver Univelcast',
				'view_item' => 'Ver Univelcast',
				'search_items' => 'Procurar Univelcast',
				'not_found' => 'Nenhum Univelcast Encontrado',
				'not_found_in_trash' => 'Nenhum Univelcast Encontrado no Lixo',
			)
		)
	);
}
add_action('init', 'custom_post_type_univelcast');


if (function_exists('acf_add_options_page')) {
	acf_add_options_page(
		[
			'page_title' => 'Configurações Gerais',
			'menu_title' => 'Configurações Gerais',
			'menu_slug' => 'configuracoes-gerais',
			'position' => '4.5',
			'capability' => 'edit_posts',
			'icon_url' => 'dashicons-edit-page',
			'redirect' => false
		]
	);

	acf_add_options_page(
		[
			'page_title' => 'Cursos Univel',
			'menu_title' => 'Cursos Univel',
			'menu_slug' => 'cursos-univel',
			'position' => '4.5',
			'capability' => 'edit_posts',
			'icon_url' => get_template_directory_uri() . '/assets/icons/icon-course.svg',
			'redirect' => false
		]
	);
}

//pagination
function pagination($pages = '', $range = 9)
{
	$showitems = ($range * 2) + 1;
	global $paged;
	if (empty($paged))
		$paged = 1;
	if ($pages == '') {
		global $wp_query;
		$pages = $wp_query->max_num_pages;
		if (!$pages) {
			$pages = 1;
		}
	}
	if (1 != $pages) {
		if ($paged > 1 && $showitems < $pages)
			echo "<a class='prev' href='" . get_pagenum_link($paged - 1) . "'>Anterior</a>";
		for ($i = 1; $i <= $pages; $i++) {
			if (1 != $pages && (!($i >= $paged + $range + 1 || $i <= $paged - $range - 1) || $pages <= $showitems)) {
				echo ($paged == $i) ? "<span class=\"current\">" . $i . "</span>" : "<a href='" . get_pagenum_link($i) . "' class=\"inactive\">" . $i . "</a>";
			}
		}
		if ($paged < $pages && $showitems < $pages)
			echo "<a class='next' href=\"" . get_pagenum_link($paged + 1) . "\">Próximo</a>";
	}
}

function add_custom_script()
{
	if (is_page()) {
	?>
		<script type="text/javascript">
			document.addEventListener('DOMContentLoaded', function() {
				var pageTitle = document.title;
				var pageTitleInput = document.querySelector('[name="page-title"]');
				if (pageTitleInput) {
					pageTitleInput.value = pageTitle;
				}
			});
		</script>
<?php
	}
}
add_action('wp_footer', 'add_custom_script');

function register_my_menus()
{
	register_nav_menus(
		array(
			'institucional' => __('Institucional'),
			'oportunidades' => __('Oportunidades'),
			'viver-univel-header' => __('Viver Univel | Header'),
			'atendimento' => __('Atendimento'),
			'informacoes-academicas' => __('Informações Acadêmicas'),
			'recursos-e-servicos' => __('Recursos e Serviços'),
			'graduacao-ead' => __('Graduação EAD'),
			'graduacao-presencial' => __('Graduação Presencial'),
			'hibrido' => __('Híbrido'),
			'formas-de-ingresso' => __('Formas de Ingresso'),
			'bolsas-e-financiamento' => __('Bolsas e Financiamento'),
			'estude-na-univel' => __('Estude na Univel'),
			'menu-blog' => __('Menu Blog'),
		)
	);
}
add_action('init', 'register_my_menus');


function custom_add_menu_description($item_output, $item, $depth, $args)
{
	if (!empty($item->description)) {

		$pos = strpos($item_output, '</a>');

		$item_output = substr_replace($item_output, '<span class="menu-description">' . esc_html($item->description) . '</span>', $pos, 0);
	}
	return $item_output;
}
add_filter('walker_nav_menu_start_el', 'custom_add_menu_description', 10, 4);

//get pages

function get_pages_by_template($template_name)
{
	$args = array(
		'post_type' => 'page',
		'meta_key' => '_wp_page_template',
		'meta_value' => $template_name,
		'posts_per_page' => -1
	);

	$query = new WP_Query($args);

	$pages = [];

	if ($query->have_posts()) {
		while ($query->have_posts()) {
			$query->the_post();
			$pages[] = array(
				'title' => get_the_title(),
				'url' => get_permalink()
			);
		}
	}

	wp_reset_postdata();

	return $pages;
}

function getVersion($disableCache = false)
{
	if ($disableCache) {
		return wp_generate_uuid4();
	}

	return wp_get_theme()->get('Version');
}

// ----------------------------------------------------------------------------------------------------
/* Scripts no Header */

function univel_header_scripts()
{
	$version = getVersion(true);
	$assets_directory = get_template_directory_uri();

	if (is_page_template(["template-lp-start-carreiras.php"])) {
		wp_enqueue_style('font-poppins', "https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap", [], $version);

		wp_enqueue_style('themecss', "{$assets_directory}/css/main/main.min.css", [], $version);

		wp_enqueue_style('lp-start-carreiras', "{$assets_directory}/css/pages/lp-start-carreiras.min.css", ['themecss'], $version);
	}
}
add_action('wp_enqueue_scripts', 'univel_header_scripts');


// ----------------------------------------------------------------------------------------------------
/* Scripts no Footer */

function univel_footer_scripts()
{
	$templates = "templates";
	$version = getVersion(true);
	$assets_directory = get_template_directory_uri();

	if (is_page_template(["template-lp-start-carreiras.php"])) {
		wp_enqueue_script_module('lp-start-carreiras', "{$assets_directory}/js/pages/lp-start-carreiras.js", [], $version);
	}
}
add_action('wp_footer', 'univel_footer_scripts');

// ----------------------------------------------------------------------------------------------------
/* Inclusão de Arquivos do Tema */

$path = (object) [
	'inc' => dirname(__FILE__) . '/includes',
];

/* ACF Custom Blocks - Register */
require_once "{$path->inc}/custom-acf-blocks.php";

// Carregar módulo LP Start Carreiras
require_once "{$path->inc}/lp-start-carreiras-options.php";
?>