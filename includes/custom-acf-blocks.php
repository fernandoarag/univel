<?php

namespace Univel\Inc;

/**
 * Representa a configuração de assets de um bloco ACF.
 */
class BlockAssets
{
	public function __construct(
		public readonly ?string $css = null,
		public readonly ?string $js = null,
		public readonly array $localize = []
	) {}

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
	public function __construct(
		public readonly string $name,
		public readonly string $title,
		public readonly string $description,
		public readonly string $renderTemplate,
		public readonly string $mode = 'preview',
		public readonly string|array $icon = [
			'src' => 'block-default',
			'foreground' => '#000000',
			'background' => '#FFFFFF'
		],
		public readonly array $supports = ['mode' => false, 'anchor' => true],
		public readonly ?BlockAssets $assets = null
	) {}

	public function toAcfArray(): array
	{
		return [
			'name'            => $this->name,
			'title'           => $this->title,
			'description'     => $this->description,
			'render_template' => $this->renderTemplate,
			'mode'            => $this->mode,
			'icon'						=> $this->icon,
			'supports'        => $this->supports,
		];
	}
}

/**
 * Responsável por enfileirar os assets de um bloco ACF no frontend.
 */
class BlockAssetsEnqueuer
{
	private string $templateUri;
	private string $themeVersion;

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
	public const BLOCKS_PATH = 'includes/blocks/';
	public const BLOCKS_START_CARREIRAS_PATH = self::BLOCKS_PATH . 'StartCarreiras/';

	private BlockAssetsEnqueuer $assetsEnqueuer;

	/** @var BlockConfig[] */
	private array $blocks;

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
			if (!$block->assets?->hasAssets()) {
				continue;
			}

			// && has_block("acf/{$block->name}", $post)
			if ($post) {
				$this->assetsEnqueuer->enqueue($block);
			}
		}
	}

	/**
	 * @return BlockConfig[]
	 */
	private function buildBlocksConfig(): array
	{
		// $ajaxUrl = admin_url('admin-ajax.php');

		return [
			new BlockConfig(
				name: 'start-carreiras-banner',
				title: __('Start Carreiras - Banner'),
				description: 'Este bloco renderiza o banner da LP Start Carreiras.',
				renderTemplate: self::BLOCKS_START_CARREIRAS_PATH . 'banner/block.php',
				mode: 'edit',
				icon: [
					'foreground' => '#000000',
					'background' => '#FFFFFF',
					'src' => 'cover-image'
				],
				assets: new BlockAssets(
					js: 'StartCarreiras/banner/scripts.js',
					css: 'StartCarreiras/banner/styles.min.css',
				)
			),
			new BlockConfig(
				name: 'start-carreiras-about',
				title: __('Start Carreiras - Sobre'),
				description: 'Este bloco renderiza a seção "Sobre" da LP Start Carreiras.',
				renderTemplate: self::BLOCKS_START_CARREIRAS_PATH . 'about/block.php',
				mode: 'edit',
				icon: [
					'foreground' => '#000000',
					'background' => '#FFFFFF',
					'src' => 'text'
				],
				assets: new BlockAssets(
					// js: 'StartCarreiras/about/scripts.js',
					css: 'StartCarreiras/about/styles.min.css',
				)
			),
			new BlockConfig(
				name: 'start-carreiras-video',
				title: __('Start Carreiras - Vídeo'),
				description: 'Este bloco renderiza a seção "Vídeo" da LP Start Carreiras.',
				renderTemplate: self::BLOCKS_START_CARREIRAS_PATH . 'video/block.php',
				mode: 'edit',
				icon: [
					'foreground' => '#000000',
					'background' => '#FFFFFF',
					'src' => 'format-video'
				],
				assets: new BlockAssets(
					// js: 'StartCarreiras/video/scripts.js',
					css: 'StartCarreiras/video/styles.min.css',
				)
			),
			new BlockConfig(
				name: 'start-carreiras-partners',
				title: __('Start Carreiras - Parceiros'),
				description: 'Este bloco renderiza a seção "Parceiros" da LP Start Carreiras.',
				renderTemplate: self::BLOCKS_START_CARREIRAS_PATH . 'partners/block.php',
				mode: 'edit',
				icon: [
					'foreground' => '#000000',
					'background' => '#FFFFFF',
					'src' => 'networking'
				],
				assets: new BlockAssets(
					// js: 'StartCarreiras/partners/scripts.js',
					css: 'StartCarreiras/partners/styles.min.css',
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
