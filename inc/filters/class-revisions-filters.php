<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

use WP_Post;

/**
 * Scaffold for the MediaPress Revisions module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Revisions_Filters {

	public function __construct() {
		add_filter( 'mediapress_revisions_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_revisions_editor_settings', [ $this, 'editor_settings' ], 10, 2 );
	}

	/**
	 * Post types the revisions module attaches to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Block editor settings used when viewing a revision.
	 *
	 * @param array<string,mixed> $settings
	 * @param WP_Post             $post
	 *
	 * @return array<string,mixed>
	 */
	public function editor_settings( array $settings, WP_Post $post ): array {
		return $settings;
	}
}
