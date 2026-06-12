<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Comments module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Comments_Filters {

	public function __construct() {
		add_filter( 'mediapress_comments_supported_post_types', [ $this, 'supported_post_types' ] );
	}

	/**
	 * Post types the comments customisations apply to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}
}
