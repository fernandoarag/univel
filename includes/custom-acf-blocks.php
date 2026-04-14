<?php

namespace Univel\Inc;

/**
 * Representa a configuração de assets de um bloco ACF.
 */
class BlockAssets
{
	/** @var string|null */
	public $css;

	/** @var string|null */
	public $js;

	/** @var array */
	public $localize;

	public function __construct(
		$css = null,
		$js = null,
		array $localize = []
	) {
		$this->css     = $css;
		$this->js      = $js;
		$this->localize = $localize;
	}

	public function hasAssets(): bool
	{
		return $this->css !== null || $this->js !== null;
	}
}

/**
 * Representa a configuração de um bloco ACF.
 */
class BlockConfig
{
	/** @var string */
	public $name;

	/** @var string */
	public $title;

	/** @var string */
	public $description;

	/** @var string */
	public $renderTemplate;

	/** @var string */
	public $mode;

	/** @var string|array */
	public $icon;

	/** @var array */
	public $supports;

	/** @var BlockAssets|null */
	public $assets;

	public function __construct(
		$name,
		$title,
		$description,
		$renderTemplate,
		$mode = 'preview',
		$icon = ['src' => 'block-default', 'foreground' => '#000000', 'background' => '#FFFFFF'],
		array $supports = ['mode' => false, 'anchor' => true],
		$assets = null
	) {
		$this->name           = $name;
		$this->title          = $title;
		$this->description    = $description;
		$this->renderTemplate = $renderTemplate;
		$this->mode           = $mode;
		$this->icon           = $icon;
		$this->supports       = $supports;
		$this->assets         = $assets;
	}

	public function toAcfArray(): array
	{
		return [
			'name'            => $this->name,
			'title'           => $this->title,
			'description'     => $this->description,
			'render_template' => $this->renderTemplate,
			'mode'            => $this->mode,
			'icon'            => $this->icon,
			'supports'        => $this->supports,
		];
	}
}

/**
 * Responsável por enfileirar os assets de um bloco ACF no frontend.
 */
class BlockAssetsEnqueuer
{
	/** @var string */
	private $templateUri;

	/** @var string */
	private $themeVersion;

	public function __construct()
	{
		$this->templateUri  = get_template_directory_uri();
		$this->themeVersion = getVersion(true);
	}

	public function enqueue(BlockConfig $block): void
	{
		if ($block->assets === null || !$block->assets->hasAssets()) {
			return;
		}

		$this->enqueueCss($block);
		$this->enqueueJs($block);
	}

	private function enqueueCss(BlockConfig $block): void
	{
		if ($block->assets->css === null) {
			return;
		}

		wp_enqueue_style(
			"block-{$block->name}",
			$this->buildAssetUrl($block->assets->css),
			[],
			$this->themeVersion
		);
	}

	private function enqueueJs(BlockConfig $block): void
	{
		if ($block->assets->js === null) {
			return;
		}

		$handle = "block-{$block->name}";

		wp_enqueue_script_module(
			$handle,
			$this->buildAssetUrl($block->assets->js),
			[],
			$this->themeVersion
		);

		$this->localizeScript($handle, $block->assets->localize);
	}

	private function localizeScript(string $handle, array $localizeData): void
	{
		foreach ($localizeData as $objectName => $data) {
			wp_localize_script($handle, $objectName, $data);
		}
	}

	private function buildAssetUrl(string $relativePath): string
	{
		return "{$this->templateUri}/" . Custom_ACF_Blocks::BLOCKS_PATH . $relativePath;
	}
}

/**
 * Responsável por registrar os blocos ACF e enfileirar seus assets.
 */
class Custom_ACF_Blocks
{
	const BLOCKS_PATH = 'includes/blocks/';
	const BLOCKS_START_CARREIRAS_PATH = 'includes/blocks/StartCarreiras/';

	/** @var BlockAssetsEnqueuer */
	private $assetsEnqueuer;

	/** @var BlockConfig[] */
	private $blocks;

	public function __construct()
	{
		$this->assetsEnqueuer = new BlockAssetsEnqueuer();
		$this->blocks         = $this->buildBlocksConfig();

		add_action('acf/init', [$this, 'registerBlocks']);
		add_action('wp_enqueue_scripts', [$this, 'enqueueBlocksAssets']);
	}

	public function registerBlocks(): void
	{
		if (!function_exists('acf_register_block_type')) {
			return;
		}

		foreach ($this->blocks as $block) {
			acf_register_block_type($block->toAcfArray());
		}
	}

	public function enqueueBlocksAssets(): void
	{
		global $post;

		foreach ($this->blocks as $block) {
			if (!$block->assets || !$block->assets->hasAssets()) {
				continue;
			}

			if ($post && has_block("acf/{$block->name}", $post)) {
				$this->assetsEnqueuer->enqueue($block);
			}
		}
	}

	/**
	 * @return BlockConfig[]
	 */
	private function buildBlocksConfig(): array
	{
		return [
			new BlockConfig(
				'start-carreiras-banner',
				__('Start Carreiras - Banner'),
				'Este bloco renderiza o banner da LP Start Carreiras.',
				self::BLOCKS_START_CARREIRAS_PATH . 'banner/block.php',
				'edit',
				['foreground' => '#000000', 'background' => '#FFFFFF', 'src' => 'cover-image'],
				['mode' => false, 'anchor' => true],
				new BlockAssets(
					'StartCarreiras/banner/styles.min.css',
					'StartCarreiras/banner/scripts.js'
				)
			),
			new BlockConfig(
				'start-carreiras-about',
				__('Start Carreiras - Sobre'),
				'Este bloco renderiza a seção "Sobre" da LP Start Carreiras.',
				self::BLOCKS_START_CARREIRAS_PATH . 'about/block.php',
				'edit',
				['foreground' => '#000000', 'background' => '#FFFFFF', 'src' => 'text'],
				['mode' => false, 'anchor' => true],
				new BlockAssets(
					'StartCarreiras/about/styles.min.css'
				)
			),
			new BlockConfig(
				'start-carreiras-video',
				__('Start Carreiras - Vídeo'),
				'Este bloco renderiza a seção "Vídeo" da LP Start Carreiras.',
				self::BLOCKS_START_CARREIRAS_PATH . 'video/block.php',
				'edit',
				['foreground' => '#000000', 'background' => '#FFFFFF', 'src' => 'format-video'],
				['mode' => false, 'anchor' => true],
				new BlockAssets(
					'StartCarreiras/video/styles.min.css'
				)
			),
			new BlockConfig(
				'start-carreiras-partners',
				__('Start Carreiras - Parceiros'),
				'Este bloco renderiza a seção "Parceiros" da LP Start Carreiras.',
				self::BLOCKS_START_CARREIRAS_PATH . 'partners/block.php',
				'edit',
				['foreground' => '#000000', 'background' => '#FFFFFF', 'src' => 'networking'],
				['mode' => false, 'anchor' => true],
				new BlockAssets(
					'StartCarreiras/partners/styles.min.css'
				)
			),
		];
	}
}

/**
 * Retorna as classes dinâmicas de um bloco ACF.
 */
function get_dynamic_block_classes(array $block): string
{
	if (!$block) return '';
	$align     = $block['align'] ?? '';
	$className = $block['className'] ?? '';

	return trim("{$className} {$align}");
}

/**
 * Retorna o ID dinâmico de um bloco ACF.
 * Prioridade: anchor > section_id (ACF field) > fallback com UUID.
 */
function get_dynamic_block_ID(array $block): string
{
	if (!$block) return '';
	$anchor = $block['anchor'] ?? '';
	$name   = $block['name'] ?? 'block';
	$id     = $block['id'] ?? get_field('section_id') ?? '';

	return $anchor ?: ($id ?: "{$name}-" . wp_generate_uuid4());
}

new Custom_ACF_Blocks();
