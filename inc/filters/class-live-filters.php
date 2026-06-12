<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

use WP_Post;

/**
 * Scaffold for the MediaPress Live (live blog) Pro module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Live_Filters {

	public function __construct() {
		add_filter( 'mediapress_live_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_live_allowed_block_types', [ $this, 'allowed_block_types' ] );
		add_filter( 'mediapress_live_entry_timestamp_format', [ $this, 'entry_timestamp_format' ], 10, 2 );
		add_filter( 'mediapress_live_editor_settings', [ $this, 'editor_settings' ], 10, 2 );
	}

	/**
	 * Post types the live module attaches to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Block types allowed inside the live blog editor.
	 *
	 * Add e.g. 'mediapress/share-button' to allow it in live entries.
	 *
	 * @param string[] $block_types
	 *
	 * @return string[]
	 */
	public function allowed_block_types( array $block_types ): array {
		return $block_types;
	}

	/**
	 * PHP date format string for live entry timestamps.
	 *
	 * @param string              $format Default format (e.g. 'g:i a').
	 * @param array<string,mixed> $post   The live entry post array.
	 */
	public function entry_timestamp_format( string $format, array $post ): string {
		return $format;
	}

	/**
	 * Block editor settings used inside the live blog editor.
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
