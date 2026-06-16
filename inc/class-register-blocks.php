<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles the registration of custom blocks.
 */
class Register_Blocks {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_blocks' ] );
	}

	/**
	 * Register blocks
	 *
	 * @return void
	 */
	public function register_blocks(): void {
		$blocks_path = Plugin::get_dir() . '/build/blocks';
		$blocks_dir  = glob( $blocks_path . '/*', GLOB_ONLYDIR );

		if ( ! $blocks_dir ) {
			return;
		}

		foreach ( $blocks_dir as $block_dir ) {
			register_block_type( $block_dir );
		}
	}
}
