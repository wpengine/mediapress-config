<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Customisations for WP Engine Smart Search.
 */
class Smart_Search {

	/**
	 * Settings constructor.
	 */
	public function __construct() {
		add_filter( 'wpe_smartsearch/extra_fields', [ $this, 'extend_smart_search_index_meta_fields' ], 10, 2 );
		add_filter( 'wpe_smartsearch/extra_search_config_fields', [ $this, 'extend_smart_search_configuration_fields' ], 10, 2 );
	}

	/**
	 * Return the custom meta field configuration for Smart Search.
	 *
	 * @return array<string, array{is_indexed: bool, is_configurable: bool, enabled_post_types: string[]}> The meta field configuration.
	 */
	private function get_smart_search_meta_field_configuration(): array {
		$meta_field_config = [
			'mediapress_config_featured_quote' => [
				'is_indexed'         => true,
				'is_configurable'    => true,
				'enabled_post_types' => [ 'post' ],
			],
		];

		/**
		 * Filter the Smart Search meta field configuration.
		 *
		 * Allows plugins and themes to register additional meta fields for indexing
		 * and configuration in WP Engine Smart Search.
		 *
		 * @param array<string, array{is_indexed: bool, is_configurable: bool, enabled_post_types: string[]}> $meta_field_config The meta field configuration.
		 */
		return apply_filters( 'mediapress_config_smart_search_meta_field_config', $meta_field_config );
	}

	/**
	 * Expand the fields indexed for Smart Search.
	 *
	 * @param array<string> $fields The indexed fields.
	 * @param \WP_Post      $post   The Post object.
	 *
	 * @return array The updated fields to include in the Smart Search content index.
	 */
	public function extend_smart_search_index_meta_fields( array $fields, \WP_Post $post ): array {
		$meta_field_configuration = $this->get_smart_search_meta_field_configuration();

		foreach ( $meta_field_configuration as $meta_key => $config ) {
			// Skip if not enabled for indexing.
			if ( ! $config['is_indexed'] ) {
				continue;
			}

			// Skip if current post type not in enabled post types.
			if ( ! in_array( $post->post_type, $config['enabled_post_types'], true ) ) {
				continue;
			}

			// Add the meta value to indexed fields.
			$meta_value = get_post_meta( $post->ID, $meta_key, true );
			if ( ! empty( $meta_value ) ) {
				$fields[ $meta_key ] = $meta_value;
			}
		}

		return $fields;
	}

	/**
	 * Expand the configurable fields for Smart Search.
	 *
	 * @param array<string> $fields    The available configuration fields.
	 * @param string        $post_type The post type.
	 *
	 * @return array The updated fields to include in the Smart Search configuration UI.
	 */
	public function extend_smart_search_configuration_fields( array $fields, string $post_type ): array {
		$meta_field_configuration = $this->get_smart_search_meta_field_configuration();

		foreach ( $meta_field_configuration as $meta_key => $config ) {
			// Skip if not enabled for configuration UI.
			if ( ! $config['is_configurable'] ) {
				continue;
			}

			// Skip if current post type not in enabled post types.
			if ( ! in_array( $post_type, $config['enabled_post_types'], true ) ) {
				continue;
			}

			// Add the meta key to configuration fields.
			$fields[] = $meta_key;
		}

		return $fields;
	}
}
