<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles block render enhancements and functionality.
 */
class Render_Block {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'render_block_core/post-featured-image', [ $this, 'render_featured_image_caption' ], 11, 2 );
		add_filter( 'render_block_data', [ $this, 'render_post_type_sidebar_template_part' ] );
		add_filter( 'render_block_core/query', [ $this, 'add_router_region' ], 10, 2 );
	}

	/**
	 * Injects data-wp-router-region onto non-inherit Query Loop blocks so the
	 * Interactivity API router knows which DOM region to swap on soft navigation.
	 *
	 * @param string       $block_content The block content.
	 * @param array<mixed> $block         The full block, including name and attributes.
	 *
	 * @return string Modified block content.
	 */
	public function add_router_region( string $block_content, array $block ): string {
		$query_id = $block['attrs']['queryId'] ?? null;
		$inherit  = $block['attrs']['query']['inherit'] ?? false;

		if ( null === $query_id || $inherit ) {
			return $block_content;
		}

		$processor = new \WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag() ) {
			$processor->set_attribute( 'data-wp-interactive', 'core/query' );
			$processor->set_attribute( 'data-wp-context', wp_json_encode( [ 'queryId' => $query_id ] ) );
			$processor->set_attribute( 'data-wp-router-region', 'query-' . $query_id );
		}
		return $processor->get_updated_html();
	}

	/**
	 * Modify the rendering of post-featured-image blocks to add caption support.
	 *
	 * @param string       $block_content The block content.
	 * @param array<mixed> $block         The full block, including name and attributes.
	 *
	 * @return string|null Modified block content.
	 */
	public function render_featured_image_caption( string $block_content, array $block ): string|null {
		if ( ! is_single() || ! is_main_query() ) {
			return $block_content;
		}

		if ( empty( $block_content ) ) {
			return $block_content;
		}

		$post_id = get_the_ID();
		if ( ! $post_id ) {
			return $block_content;
		}

		$caption_disabled = get_post_meta( $post_id, 'featured_image_caption_disabled', true );
		$template_enabled = $block['attrs']['showCaption'] ?? true;

		if ( $caption_disabled || ! $template_enabled ) {
			return $block_content;
		}

		$caption = get_post_meta( $post_id, 'featured_image_caption_override', true );

		if ( empty( $caption ) ) {
			$image_id = self::get_image_id_for_caption( $post_id, $block );
			if ( ! $image_id ) {
				return $block_content;
			}

			$caption = wp_get_attachment_caption( $image_id );
		}

		if ( empty( $caption ) ) {
			return $block_content;
		}

		// Use HTML Tag Processor to add the caption to the existing figure.
		$processor = new \WP_HTML_Tag_Processor( $block_content );

		if ( $processor->next_tag( [ 'tag_name' => 'figure' ] ) ) {
			// Find the closing </figure> tag and insert the caption before it.
			$updated_content = preg_replace(
				'/<\/figure>$/',
				sprintf( '<figcaption class="wp-element-caption">%s</figcaption></figure>', wp_kses_post( $caption ) ),
				$block_content
			);

			return $updated_content;
		}

		return $block_content;
	}

	/**
	 * Get the correct image ID for the caption based on MediaPress variations.
	 *
	 * @param int          $post_id The post ID.
	 * @param array<mixed> $block   The block data.
	 *
	 * @return int|null The image ID to use for the caption, or null if not found.
	 */
	public function get_image_id_for_caption( int $post_id, array $block ): ?int {
		// Check if MediaPress variation is being used.
		$variation = $block['attrs']['mediaPressMediaFeaturedImageVariation'] ?? null;

		if ( $variation && class_exists( '\MediaPress\Media\Featured_Image_Variations' ) ) {
			// Get variation data using MediaPress meta key.
			$variation_data     = get_post_meta( $post_id, \MediaPress\Media\Featured_Image_Variations::META_KEY, true );
			$selected_variation = $variation_data[ $variation ] ?? null;

			// If variation has a replacement image ID, use that for the caption.
			if ( $selected_variation && isset( $selected_variation['id'] ) ) {
				return $selected_variation['id'];
			}
		}

		$thumbnail_id = get_post_thumbnail_id( $post_id );

		return $thumbnail_id ? $thumbnail_id : null;
	}

	/**
	 * Determine the sidebar template part to display based on Post Type.
	 *
	 * @param array<mixed> $block The full block, including name and attributes.
	 *
	 * @return array Modified sidebar template part.
	 */
	public function render_post_type_sidebar_template_part( array $block ): array {
		if (
			( $block['blockName'] ?? '' ) !== 'core/template-part'
			|| ( $block['attrs']['slug'] ?? '' ) !== 'sidebar'
			|| ! is_singular()
		) {
			return $block;
		}

		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return $block;
		}

		// Get the directory where template parts live.
		$parts_dir = get_block_theme_folders()['wp_template_part'];

		// Determine the template part to query exists.
		$post_type = get_post_type( $post->ID );
		$slug      = "sidebar-post-{$post_type}";

		if ( locate_template( "{$parts_dir}/{$slug}.html" ) ) {
			$block['attrs']['slug'] = $slug;
			return $block;
		}

		// Fallback to standard sidebar template part.
		return $block;
	}
}
