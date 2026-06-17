<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

use Masterminds\HTML5;

/**
 * Adds lazy loading to image blocks missing the loading attribute.
 */
class Image_Lazy_Load {

	/**
	 * The number of featured images to display before applying lazy loading.
	 */
	private const FEATURED_IMAGE_MINIMUM_DISPLAY_LAZY_LOADING = 5;

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_filter( 'render_block_core/image', [ $this, 'add_lazy_loading' ] );
		add_filter( 'mediapress_config_output_buffer', [ $this, 'block_post_featured_image_lazy_loading' ], 10 );
	}

	/**
	 * Add lazy loading attribute to image blocks, skipping featured images.
	 *
	 * @param string $block_content The block content.
	 *
	 * @return string Modified block content with lazy loading.
	 */
	public function add_lazy_loading( string $block_content ): string {
		if ( empty( $block_content ) ) {
			return $block_content;
		}

		// Skip post featured images as they're handled by the `block_post_featured_image_lazy_loading` method below.
		if ( str_contains( $block_content, 'wp-block-post-featured-image' ) ) {
			return $block_content;
		}

		$processor = new \WP_HTML_Tag_Processor( $block_content );

		if ( $processor->next_tag( [ 'tag_name' => 'img' ] ) ) {
			if ( null === $processor->get_attribute( 'loading' ) ) {
				$processor->set_attribute( 'loading', 'lazy' );
			}

			return $processor->get_updated_html();
		}

		return $block_content;
	}

	/**
	 * Add lazy loading to post featured images after the 5th image on the page.
	 *
	 * @param string $content The full HTML content of the page.
	 *
	 * @return string Modified HTML content with lazy loading added to post featured images.
	 */
	public function block_post_featured_image_lazy_loading( string $content ): string {
		if ( is_admin() || wp_is_json_request() || defined( 'REST_REQUEST' ) ) {
			return $content;
		}

		$html5 = new HTML5(
			[
				'disable_html_ns' => true,
			]
		);

		$dom   = $html5->loadHTML( $content );
		$xpath = new \DOMXPath( $dom );

		$tags = $xpath->query( '//figure[contains(concat(" ", normalize-space(@class), " "), " wp-block-post-featured-image ")]//img' );

		if ( false === $tags || 0 === $tags->length ) {
			return $html5->saveHTML( $dom );
		}

		/**
		 * Filter to determine the featured image lazy loading offset.
		 *
		 * @param int $lazy_load_offset The number of featured images to skip before adding lazy loading.
		 */
		$lazy_load_offset = apply_filters( 'mediapress_config_featured_image_lazy_offset', self::FEATURED_IMAGE_MINIMUM_DISPLAY_LAZY_LOADING );

		$index = 0;

		foreach ( $tags as $tag ) {
			if ( ! $tag instanceof \DOMElement ) {
				continue;
			}

			++$index;

			if ( $index <= $lazy_load_offset ) {
				if ( $tag->hasAttribute( 'loading' ) ) {
					$tag->removeAttribute( 'loading' );
				}
				continue;
			}

			if ( ! $tag->hasAttribute( 'loading' ) ) {
				$tag->setAttribute( 'loading', 'lazy' );
			}
		}

		return $html5->saveHTML( $dom );
	}
}
