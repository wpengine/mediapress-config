<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Initializes the plugin.
 */
class Init {

	/**
	 * Init constructor.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_block_editor_assets' ] );
		add_filter( 'mediapress_theme_brand_logo_text', [ $this, 'brand_logo_text' ] );
	}

	/**
	 * Override the mediapress-theme fallback brand text shown when no Site Logo is set.
	 *
	 * @param string $text The default brand text from the theme.
	 */
	public function brand_logo_text( string $text ): string {
		return 'Newsroom';
	}

	/**
	 * Filters the path to the fields config.
	 *
	 * @param string $path The path to the fields config.
	 * @return string
	 */
	public function fields_config_path( string $path ): string {
		return $path;
	}

	/**
	 * Filters the path to the checklist config.
	 *
	 * @param string $path The path to the checklist config.
	 * @return string
	 */
	public function checklist_config_path( string $path ): string {
		return $path;
	}

	/**
	 * Add SVG icons to the social sharing platforms.
	 *
	 * @param array<string,array<string,string>> $platforms The platforms config.
	 * @return array<string,array<string,string>>
	 */
	public function add_platform_icons( array $platforms ): array {
		return $platforms;
	}

	/**
	 * Add the share button block to the allowed blocks for live entries.
	 *
	 * @param array<string,mixed> $settings The live editor settings.
	 * @return array<string,mixed>
	 */
	public function allow_share_button_in_entries( array $settings ): array {
		return $settings;
	}

	/**
	 * Enqueue the frontend assets.
	 *
	 * @return void
	 */
	public function enqueue_frontend_assets(): void {
		$asset = require Plugin::get_dir() . '/build/frontend.asset.php';

		wp_enqueue_script(
			'mediapress-config-frontend',
			Plugin::get_url() . '/build/frontend.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_enqueue_style(
			'mediapress-config-frontend',
			Plugin::get_url() . '/build/frontend.css',
			[],
			$asset['version']
		);
	}

	/**
	 * Enqueue the block editor assets.
	 *
	 * @return void
	 */
	public function enqueue_block_editor_assets(): void {
		$asset = require Plugin::get_dir() . '/build/editor.asset.php';

		wp_enqueue_script(
			'mediapress-config-editor',
			Plugin::get_url() . '/build/editor.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_enqueue_style(
			'mediapress-config-editor',
			Plugin::get_url() . '/build/editor.css',
			[],
			$asset['version']
		);
	}

	/**
	 * Customise the Live News timestamp absolute formatting.
	 */
	public function mediapress_live_custom_timestamp_formatting() {}
}
