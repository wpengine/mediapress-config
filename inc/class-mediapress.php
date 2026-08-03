<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Customisations for MediaPress Core.
 */
class MediaPress {

	/**
	 * Settings constructor.
	 */
	public function __construct() {
		add_filter( 'mediapress_fields_config', [ $this, 'register_mediapress_fields' ] );
		add_filter( 'mediapress_media_featured_image_variations_config', [ $this, 'featured_image_variations' ] );
		add_filter( 'mediapress_media_featured_image_variations_flag', '__return_true' );
		add_filter( 'mediapress_media_featured_image_variations_cloudflare_domain', [ $this, 'set_image_variations_cloudflare_domain' ] );
		add_filter( 'mediapress_ads_config_path', [ $this, 'ads_config_path' ] );
	}

	/**
	 * Register additional fields and field groups for MediaPress Fields.
	 *
	 * @param array{'fieldGroups'?: array<mixed>, 'fields'?: array<mixed>} $config The current fields config.
	 *
	 * @return array{'fieldGroups': array<mixed>, 'fields': array<mixed>} The new config with byline field added.
	 */
	public function register_mediapress_fields( $config ): array {
		if ( ! isset( $config['fieldGroups'] ) ) {
			$config['fieldGroups'] = [];
		}

		if ( ! isset( $config['fields'] ) ) {
			$config['fields'] = [];
		}

		// Register the Featured Content field group for Posts and assign contained fields.
		$config['fieldGroups'][] = [
			'name'    => 'featured_content',
			'label'   => __( 'Featured Content', 'mediapress' ),
			'context' => [
				'type' => 'postType',
				'key'  => [ 'post', 'reviews' ],
			],
			'fields'  => [
				'mediapress_config_featured_quote',
				'mediapress_config_featured_quote_avatar',
			],
		];

		// Register the Featured Quote field.
		$config['fields'][] = [
			'name'        => 'mediapress_config_featured_quote',
			'type'        => 'textarea',
			'label'       => __( 'Featured Quote', 'mediapress' ),
			'description' => __( 'The featured quote of this article', 'mediapress' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_featured_quote',
			],
		];

		// Register the Featured Quote Avatar field.
		$config['fields'][] = [
			'name'        => 'mediapress_config_featured_quote_avatar',
			'type'        => 'image',
			'label'       => __( 'Featured Quote Avatar', 'mediapress' ),
			'description' => __( 'The featured quote avatar of this article', 'mediapress' ),
			'source'      => [
				'type' => 'postMeta',
				'key'  => 'mediapress_config_featured_quote_avatar',
			],
		];

		return $config;
	}

	/**
	 * Filters the featured image variations config.
	 *
	 * Requires MediaPress.
	 *
	 * @param array $config The featured image variations config.
	 *
	 * @return array
	 */
	public function featured_image_variations( array $config ): array {
		// Clear the default config.
		$config = [];

		// Set up featured image variations.
		$config['post'] = [
			'label'            => __( 'Post', 'mediapress-config' ),
			'aspectRatio'      => 16 / 9,
			'aspectRatioLabel' => '16:9',
		];

		$config['post-featured-standard'] = [
			'label'            => __( 'Featured Standard', 'mediapress-config' ),
			'aspectRatio'      => 16 / 9,
			'aspectRatioLabel' => '16:9',
		];

		$config['post-featured-square'] = [
			'label'            => __( 'Featured Square', 'mediapress-config' ),
			'aspectRatio'      => 1 / 1,
			'aspectRatioLabel' => '1:1',
		];

		$config['post-featured-tall'] = [
			'label'            => __( 'Featured Tall', 'mediapress-config' ),
			'aspectRatio'      => 4 / 5,
			'aspectRatioLabel' => '4:5',
		];

		return $config;
	}

	/**
	 * Filters the path to the ads config.
	 *
	 * @param string $path The default ads config path.
	 *
	 * @return string
	 */
	public function ads_config_path( string $path ): string {
		return __DIR__ . '/../config/ads.json';
	}

	/**
	 * Sets the Cloudflare domain for image variations.
	 *
	 * @return string
	 */
	public function set_image_variations_cloudflare_domain(): string {
		if ( defined( 'CLOUDFLARE_IMG_DOMAIN' ) && CLOUDFLARE_IMG_DOMAIN ) {
			return CLOUDFLARE_IMG_DOMAIN;
		}

		return 'demo.img.dev.local';
	}
}
