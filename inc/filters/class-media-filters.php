<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Media module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Media_Filters {

	public function __construct() {
		add_filter( 'mediapress_media_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_media_featured_image_variations_config', [ $this, 'featured_image_variations_config' ] );
		add_filter( 'mediapress_media_featured_image_variations_cloudflare_domain', [ $this, 'featured_image_variations_cloudflare_domain' ], 10, 2 );
		add_filter( 'mediapress_media_featured_image_variations_use_photon', [ $this, 'featured_image_variations_use_photon' ] );
		add_filter( 'mediapress_media_featured_image_variations_cropped_url', [ $this, 'featured_image_variations_cropped_url' ], 10, 5 );
	}

	/**
	 * Post types the media module attaches to.
	 *
	 * @param string[] $post_types Default ['post','page'].
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Featured image variations configuration.
	 *
	 * @param array<string,mixed> $config
	 *
	 * @return array<string,mixed>
	 */
	public function featured_image_variations_config( array $config ): array {
		return $config;
	}

	/**
	 * Cloudflare domain used for image-resizing URLs.
	 *
	 * Return a string like 'images.example.com' to enable Cloudflare image resizing
	 * for featured image variations.
	 *
	 * @param string $domain   Default ''.
	 * @param string $orig_src Original image src URL.
	 */
	public function featured_image_variations_cloudflare_domain( string $domain, string $orig_src ): string {
		return $domain;
	}

	/**
	 * Whether to use Jetpack's Photon CDN for image resizing.
	 *
	 * @param bool $use_photon Default: is Photon enabled site-wide.
	 */
	public function featured_image_variations_use_photon( bool $use_photon ): bool {
		return $use_photon;
	}

	/**
	 * Final cropped image URL for a featured image variation.
	 *
	 * @param string                       $src         Generated URL (the default).
	 * @param string                       $orig_src    Original image src URL.
	 * @param array{x?:float,y?:float,width?:float,height?:float} $crop_values Crop coordinates.
	 * @param float                        $width       Output width.
	 * @param float                        $height      Output height.
	 */
	public function featured_image_variations_cropped_url( string $src, string $orig_src, array $crop_values, float $width, float $height ): string {
		return $src;
	}
}
