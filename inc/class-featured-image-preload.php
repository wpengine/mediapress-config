<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Preloads the featured image on singular posts, homepage/front page, and
 * supported archive views (e.g. blog and category archives) to improve LCP.
 *
 * Outputs a <link rel="preload"> tag in the document head to reduce resource
 * load delay for the critical LCP image in these contexts.
 */
class Featured_Image_Preload {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_head', [ $this, 'preload_featured_image' ], 1 );
	}

	/**
	 * Preload the featured image for singular posts and archive pages to improve LCP.
	 *
	 * Outputs a <link rel="preload"> tag with srcset so the browser can begin
	 * downloading the featured image before the browser encounters it in the HTML.
	 * Works on singular posts and on homepage/front page (first page only).
	 *
	 * @return void
	 */
	public function preload_featured_image(): void {
		$context = $this->determine_preload_context();

		if ( null === $context ) {
			return;
		}

		$post_id = $this->get_post_id_for_context( $context );

		if ( ! $post_id ) {
			return;
		}

		/**
		 * Filter whether to preload the featured image.
		 *
		 * @param bool $allow_preload Whether to allow preloading. Default true.
		 * @param int  $post_id       The current post ID.
		 */
		if ( ! apply_filters( 'mediapress_config_allow_preload_featured_image', true, $post_id ) ) {
			return;
		}

		$featured_image_id = get_post_thumbnail_id( $post_id );

		if ( ! $featured_image_id ) {
			return;
		}

		$image_size = $this->get_preload_image_size( $post_id, $context );
		$image      = wp_get_attachment_image_src( $featured_image_id, $image_size );

		if ( ! $image ) {
			return;
		}

		list( $image_src, $image_width, $image_height ) = $image;

		$image_meta = wp_get_attachment_metadata( $featured_image_id );

		if ( ! is_array( $image_meta ) ) {
			return;
		}

		$image_meta = $this->prepare_image_metadata( $image_meta );

		$sizes = 'archive' === $context ? $this->get_archive_image_sizes_attribute() : null;

		$this->output_preload_tag( $image_src, $image_width, $image_height, $image_meta, $sizes );
	}

	/**
	 * Determine the preload context for the current request.
	 *
	 * Identifies whether we should preload on a singular post, archive page, or not at all.
	 *
	 * @return string|null Returns 'singular' for single posts, 'archive' for archives, or null to skip preloading.
	 */
	private function determine_preload_context(): ?string {
		if ( is_singular( 'post' ) ) {
			return 'singular';
		}

		// Preload on homepage/front page and category archives.
		if ( ( is_home() || is_front_page() || is_category() ) && ! is_paged() ) {
			/**
			 * Filter whether to enable preloading on archive pages.
			 *
			 * @param bool $enabled Whether to enable archive preloading. Default true.
			 */
			$enabled = apply_filters( 'mediapress_config_preload_on_archive', true );
			return $enabled ? 'archive' : null;
		}

		return null;
	}

	/**
	 * Get the post ID for the given context.
	 *
	 * For singular context, returns the current post ID.
	 * For archive context, gets the first post from manual selection (homepage) or main query (category).
	 *
	 * @param string $context The preload context ('singular' or 'archive').
	 * @return int|null The post ID, or null if not available.
	 */
	private function get_post_id_for_context( string $context ): ?int {
		if ( 'singular' === $context ) {
			$post_id = get_the_ID();
			return $post_id ? $post_id : null;
		}

		if ( 'archive' === $context ) {
			global $wp_query;

			if ( is_front_page() ) {
				$page_on_front = (int) get_option( 'page_on_front' );
				return $this->get_first_post_from_page_content( $page_on_front );
			}

			if ( is_home() ) {
				$page_for_posts = (int) get_option( 'page_for_posts' );
				if ( $page_for_posts > 0 ) {
					$post_id = $this->get_first_post_from_page_content( $page_for_posts );
					if ( $post_id ) {
						return $post_id;
					}
				}
			}

			// Category/tag archives or posts index fallback: Get first post from main query.
			if ( isset( $wp_query->posts[0] ) && $wp_query->posts[0] instanceof \WP_Post ) {
				return $wp_query->posts[0]->ID;
			}
		}

		return null;
	}

	/**
	 * Get the first post ID from page content by parsing Query blocks.
	 *
	 * Looks for core/query blocks with manual post selection and returns the first post ID.
	 *
	 * @param int $page_id The page ID to parse.
	 * @return int|null The first post ID, or null if not found.
	 */
	private function get_first_post_from_page_content( int $page_id ): ?int {
		$page = get_post( $page_id );
		if ( ! $page || ! $page->post_content ) {
			return null;
		}

		$blocks = parse_blocks( $page->post_content );

		return $this->find_first_query_post( $blocks );
	}

	/**
	 * Recursively search blocks for the first Query block with manually selected posts.
	 *
	 * @param array<int|string, mixed> $blocks Array of parsed blocks.
	 * @return int|null The first post ID, or null if not found.
	 */
	private function find_first_query_post( array $blocks ): ?int {
		foreach ( $blocks as $block ) {
			if ( 'core/query' === ( $block['blockName'] ?? '' ) ) {
				$attrs    = $block['attrs'] ?? [];
				$query    = $attrs['query'] ?? [];
				$post_ids = $query['include'] ?? [];

				if ( is_array( $post_ids ) && ! empty( $post_ids ) ) {
					return (int) $post_ids[0];
				}
			}

			if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
				$result = $this->find_first_query_post( $block['innerBlocks'] );
				if ( $result ) {
					return $result;
				}
			}
		}

		return null;
	}

	/**
	 * Get the sizes attribute for archive image preloading.
	 *
	 * Optimizes for mobile LCP by telling the browser which image size to fetch
	 * based on viewport width.
	 *
	 * @return string The sizes attribute value.
	 */
	private function get_archive_image_sizes_attribute(): string {
		/**
		 * Filter the sizes attribute for archive image preloading.
		 *
		 * @param string $sizes Default: '(max-width: 1000px) 100vw, 1000px'.
		 */
		return apply_filters( 'mediapress_config_preload_archive_image_sizes', '(max-width: 1000px) 100vw, 1000px' );
	}

	/**
	 * Get the appropriate image size for preloading based on context and template.
	 *
	 * Determines the correct image size based on the context and current template.
	 * This must match the sizeSlug of the featured image rendered by the theme.
	 *
	 * Archive context uses 'medium' to match the card-featured pattern.
	 * Singular context: Full-bleed and listicle templates use 'full', standard posts use 'medium'.
	 * If theme rendering changes, update this logic or use the filter to override.
	 *
	 * @param int    $post_id The current post ID.
	 * @param string $context The preload context ('singular' or 'archive').
	 * @return string The image size to use for preloading.
	 */
	private function get_preload_image_size( int $post_id, string $context ): string {
		if ( 'archive' === $context ) {
			$size = 'medium';
		} else {
			$is_image_full_bleed = is_page_template( 'single-full-bleed' ) || is_page_template( 'single-listicle' );
			$size                = $is_image_full_bleed ? 'full' : 'medium';
		}

		/**
		 * Filter the image size to use for preloading.
		 *
		 * @param string $size    Image size to preload. Default varies by context.
		 * @param int    $post_id The current post ID.
		 * @param string $context The preload context ('singular' or 'archive').
		 */
		return apply_filters(
			'mediapress_config_preload_featured_image_size',
			$size,
			$post_id,
			$context
		);
	}

	/**
	 * Prepare image metadata by removing excess sizes.
	 *
	 * Removes sizes that are too large for the featured image rendering context
	 * to ensure the srcset only includes appropriate sizes.
	 *
	 * @param array<string, mixed> $image_meta The image metadata array.
	 * @return array<string, mixed> The prepared image metadata.
	 */
	private function prepare_image_metadata( array $image_meta ): array {
		$excess_sizes = [ 'post-thumbnail', '1536x1536', '2048x2048' ];
		foreach ( $excess_sizes as $size ) {
			if ( isset( $image_meta['sizes'][ $size ] ) ) {
				unset( $image_meta['sizes'][ $size ] );
			}
		}
		return $image_meta;
	}

	/**
	 * Output the preload link tag.
	 *
	 * Generates and outputs a <link rel="preload"> tag with srcset if available,
	 * or a simple preload tag if srcset cannot be generated.
	 *
	 * @param string               $image_src    The image source URL.
	 * @param int                  $image_width  The image width.
	 * @param int                  $image_height The image height.
	 * @param array<string, mixed> $image_meta   The prepared image metadata.
	 * @param string|null          $sizes        Optional sizes attribute for responsive images.
	 * @return void
	 */
	private function output_preload_tag( string $image_src, int $image_width, int $image_height, array $image_meta, ?string $sizes = null ): void {
		$size_array = [ $image_width, $image_height ];
		$srcset     = wp_calculate_image_srcset( $size_array, $image_src, $image_meta );

		if ( $srcset ) {
			if ( $sizes ) {
				printf(
					'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="%s" fetchpriority="high" />' . "\n",
					esc_url( $image_src ),
					esc_attr( $srcset ),
					esc_attr( $sizes )
				);
			} else {
				printf(
					'<link rel="preload" as="image" href="%s" imagesrcset="%s" fetchpriority="high" />' . "\n",
					esc_url( $image_src ),
					esc_attr( $srcset )
				);
			}
		} else {
			printf(
				'<link rel="preload" as="image" href="%s" fetchpriority="high" />' . "\n",
				esc_url( $image_src )
			);
		}
	}
}
