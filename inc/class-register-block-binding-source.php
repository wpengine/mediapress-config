<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles registration of block binding sources.
 */
class Register_Block_Binding_Source {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_block_binding_sources' ] );
	}

	/**
	 * Register block binding sources.
	 *
	 * @return void
	 */
	public function register_block_binding_sources(): void {
		register_block_bindings_source(
			'mediapress-config/featured-content',
			[
				'label'              => __( 'Featured Content', 'mediapress-config' ),
				'get_value_callback' => [ $this, 'handle_block_binding_featured_content_value' ],
				'uses_context'       => [ 'postType', 'postId' ],
			]
		);
	}

	/**
	 * Handle all Featured Content block binding values.
	 *
	 * This can be extended with additional cases as more Featured Content bindings are required.
	 *
	 * @param array     $source_args    Block binding source arguments.
	 * @param \WP_Block $block_instance The block instance.
	 *
	 * @return mixed The relevant value of the meta field to be used for block binding.
	 */
	public function handle_block_binding_featured_content_value( array $source_args, \WP_Block $block_instance ): mixed {
		$post_id = $block_instance->context['postId'];
		if ( $post_id <= 0 ) {
			return null;
		}

		$binding_key = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';

		if ( '' === $binding_key ) {
			return null;
		}

		switch ( $binding_key ) {
			case 'mediapress_config_featured_quote_avatar':
				$attachment_id = (int) get_post_meta( $post_id, $binding_key, true );
				return $attachment_id > 0 ? wp_get_attachment_url( $attachment_id ) : null;

			default:
				return null;
		}
	}
}
