<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Authors module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Authors_Filters {

	public function __construct() {
		add_filter( 'mediapress_authors_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_authors_taxonomy_args', [ $this, 'taxonomy_args' ] );
		add_filter( 'mediapress_authors_disable_core_author_page', [ $this, 'disable_core_author_page' ] );
		add_filter( 'mediapress_authors_should_create_author', [ $this, 'should_create_author' ], 10, 3 );
		add_filter( 'mediapress_authors_excluded_user_roles', [ $this, 'excluded_user_roles' ] );
	}

	/**
	 * Post types the authors taxonomy attaches to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Arguments passed to register_taxonomy() for the mediapress_author taxonomy.
	 *
	 * @param array<string,mixed> $args
	 *
	 * @return array<string,mixed>
	 */
	public function taxonomy_args( array $args ): array {
		return $args;
	}

	/**
	 * Whether to short-circuit WordPress's default author archive pages.
	 *
	 * @param bool $disabled Default true.
	 */
	public function disable_core_author_page( bool $disabled ): bool {
		return $disabled;
	}

	/**
	 * Whether to auto-create an author term when a new user registers.
	 *
	 * @param bool                $should_create Default: true unless role is "subscriber".
	 * @param int                 $user_id       The newly registered user ID.
	 * @param array<string,mixed> $user_data     The user data array submitted on registration.
	 */
	public function should_create_author( bool $should_create, int $user_id, array $user_data ): bool {
		return $should_create;
	}

	/**
	 * User roles excluded when creating or assigning authors.
	 *
	 * @param string[] $roles Default ['Subscriber'].
	 *
	 * @return string[]
	 */
	public function excluded_user_roles( array $roles ): array {
		return $roles;
	}
}
