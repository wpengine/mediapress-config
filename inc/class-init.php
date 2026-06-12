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
}
