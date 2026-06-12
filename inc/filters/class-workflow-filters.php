<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

use WP_Post;

/**
 * Scaffold for the MediaPress Workflow module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Workflow_Filters {

	public function __construct() {
		add_filter( 'mediapress_workflow_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_workflow_meta_keys', [ $this, 'meta_keys' ], 10, 2 );
		add_filter( 'mediapress_workflow_taxonomies', [ $this, 'taxonomies' ], 10, 2 );
		add_filter( 'mediapress_workflow_hide_draft_copies', [ $this, 'hide_draft_copies' ] );
	}

	/**
	 * Post types the workflow module attaches to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Meta keys to clone from the original post when creating a draft copy.
	 *
	 * @param string[] $meta_keys Default: the standard revision meta keys.
	 * @param WP_Post  $post      The source post being copied.
	 *
	 * @return string[]
	 */
	public function meta_keys( array $meta_keys, WP_Post $post ): array {
		return $meta_keys;
	}

	/**
	 * Taxonomies to clone when creating a draft copy.
	 *
	 * @param string[] $taxonomies
	 * @param WP_Post  $post       The source post being copied.
	 *
	 * @return string[]
	 */
	public function taxonomies( array $taxonomies, WP_Post $post ): array {
		return $taxonomies;
	}

	/**
	 * Whether to hide draft copies from admin queries (e.g. the post list table).
	 *
	 * @param bool $hide Default false.
	 */
	public function hide_draft_copies( bool $hide ): bool {
		return $hide;
	}
}
