<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles post terms block display functionality.
 */
class Post_Terms {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'add_primary_category' ] );
		add_filter( 'render_block_core/post-terms', [ $this, 'modify_post_terms_render' ], 10, 2 );
	}

	/**
	 * Add the primary category to the REST API response.
	 *
	 * @return void
	 */
	public function add_primary_category() {
		register_rest_field(
			'post',
			'yoast_wpseo_primary_category',
			[
				'get_callback' => function ( $callback_object ) {
					$yoast_primary = $this->get_primary_term_id( $callback_object['id'], 'category' );
					return (int) $yoast_primary;
				},
				'schema'       => [
					'description' => __( 'Primary category', 'mediapress-config' ),
					'type'        => 'integer',
				],
			]
		);
	}

	/**
	 * Modify the rendering of post-terms blocks.
	 *
	 * @param string              $block_content The block content.
	 * @param array<string,mixed> $block         The full block, including name and attributes.
	 *
	 * @return string Modified block content.
	 */
	public function modify_post_terms_render( $block_content, $block ) {
		$attrs    = $block['attrs'] ?? array();
		$taxonomy = $attrs['term'] ?? 'category';
		$post_id  = get_the_ID();

		if ( ! empty( $attrs['showOnlyPrimaryTerm'] ) ) {
			$block_content = $this->show_only_primary_term( $block_content, $post_id, $taxonomy );
			return $block_content;
		}

		return $block_content;
	}

	/**
	 * Show only the primary term or the first matching term based on the current query context.
	 *
	 * @param string    $block_content The block content.
	 * @param int|false $post_id       Current post ID.
	 * @param string    $taxonomy      Taxonomy slug.
	 *
	 * @return string Modified block content.
	 */
	private function show_only_primary_term( $block_content, $post_id, $taxonomy ) {
		if ( ! $post_id ) {
			return $block_content;
		}

		$primary_term_id = $this->get_primary_term_id( $post_id, $taxonomy );

		if ( ! $primary_term_id ) {
			return $block_content;
		}

		$rebuilt_content = $this->build_singular_term( $block_content, $primary_term_id, $taxonomy );

		return $rebuilt_content ? $rebuilt_content : $block_content;
	}

	/**
	 * Rebuild the block content for a single primary term.
	 *
	 * @param string $block_content The original block content.
	 * @param int    $term_id       The term ID to display.
	 * @param string $taxonomy      The taxonomy slug.
	 *
	 * @return string Modified block content with the primary term link.
	 */
	private function build_singular_term( $block_content, $term_id, $taxonomy ) {
		$term = get_term( $term_id, $taxonomy );
		if ( ! $term || is_wp_error( $term ) ) {
			return $block_content; // Invalid term object.
		}

		$term_link = get_term_link( $term, $taxonomy );
		if ( is_wp_error( $term_link ) ) {
			return $block_content; // Cannot get term link.
		}

		// Rebuild HTML for the single primary term.
		$rel_attribute = ( 'post_tag' === $taxonomy ) ? ' rel="tag"' : '';
		$link_html     = sprintf(
			'<a href="%1$s"%2$s>%3$s</a>',
			esc_url( $term_link ),
			$rel_attribute,
			esc_html( $term->name )
		);

		// Attempt to preserve original wrapper class.
		$processor     = new \WP_HTML_Tag_Processor( $block_content );
		$wrapper_class = '';
		if ( $processor->next_tag() ) {
			$wrapper_class = $processor->get_attribute( 'class' ) ?? '';
		}
		$wrapper_class = trim( ( $wrapper_class ? $wrapper_class . ' ' : '' ) . 'wp-block-post-terms' );

		// Return the rebuilt content.
		return sprintf(
			'<div class="%1$s">%2$s</div>',
			esc_attr( $wrapper_class ),
			$link_html
		);
	}

	/**
	 * Get the primary term ID for a given post and taxonomy using Yoast SEO.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy slug.
	 * @return int|null Primary term ID or null if not found.
	 */
	public function get_primary_term_id( $post_id, $taxonomy ) {
		$primary_term_id = null;

		// Check Yoast SEO meta.
		$yoast_meta_key = '_yoast_wpseo_primary_' . $taxonomy;
		$yoast_primary  = get_post_meta( $post_id, $yoast_meta_key, true );
		if ( ! empty( $yoast_primary ) && is_numeric( $yoast_primary ) ) {
			$primary_term_id = (int) $yoast_primary;
		}

		// Ensure the found term ID is actually assigned to the post for the given taxonomy.
		if ( $primary_term_id ) {
			$term_exists = has_term( $primary_term_id, $taxonomy, $post_id );
			if ( ! $term_exists ) {
				$primary_term_id = null;
			}
		}

		// Fallback to the first term in that taxonomy if no primary term is set.
		if ( ! $primary_term_id ) {
			$terms = get_the_terms( $post_id, $taxonomy );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$first_term      = reset( $terms );
				$primary_term_id = (int) $first_term->term_id;
			}
		}

		return $primary_term_id ? (int) $primary_term_id : null;
	}
}
