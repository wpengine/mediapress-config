<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles the registration of custom meta.
 */
class Register_Meta {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_meta' ] );
	}

	/**
	 * Register meta
	 *
	 * @return void
	 */
	public function register_meta(): void {
		/**
		 * Post Featured Quote meta.
		 *
		 * Example usage with block bindings within patterns.
		 */
		register_meta(
			'post',
			'mediapress_config_featured_quote',
			[
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'label'             => __( 'Featured Quote', 'mediapress-config' ),
			]
		);

		/**
		 * Post Featured Quote Avatar meta.
		 *
		 * Example usage with block bindings within patterns.
		 */
		register_meta(
			'post',
			'mediapress_config_featured_quote_avatar',
			[
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_textarea_field',
				'label'             => __( 'Featured Quote Avatar', 'mediapress-config' ),
			]
		);
	}
}
