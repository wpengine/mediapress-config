<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Fields module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 *
 * NOTE: `mediapress_fields_config` is also hooked by class-mediapress.php to
 * register the Featured Quote field. Both callbacks will run.
 */
class Fields_Filters {

	public function __construct() {
		add_filter( 'mediapress_fields_supported_post_types', [ $this, 'supported_post_types' ] );
		add_filter( 'mediapress_fields_field_groups', [ $this, 'field_groups' ], 10, 3 );
		add_filter( 'mediapress_fields_config_path', [ $this, 'config_path' ] );
		add_filter( 'mediapress_fields_config', [ $this, 'config' ] );
		add_filter( 'mediapress_fields_settings_page_args', [ $this, 'settings_page_args' ] );
	}

	/**
	 * Post types the fields module attaches to.
	 *
	 * @param string[] $post_types
	 *
	 * @return string[]
	 */
	public function supported_post_types( array $post_types ): array {
		return $post_types;
	}

	/**
	 * Field groups resolved for a given context.
	 *
	 * @param array<int,mixed> $field_groups Resolved groups (with data) for the context.
	 * @param string           $type         Context type (e.g. 'postType', 'taxonomy').
	 * @param string           $key          Context key (e.g. post type slug).
	 *
	 * @return array<int,mixed>
	 */
	public function field_groups( array $field_groups, string $type, string $key ): array {
		return $field_groups;
	}

	/**
	 * Path to the fields JSON configuration file.
	 *
	 * @param string $path Default ''.
	 */
	public function config_path( string $path ): string {
		return $path;
	}

	/**
	 * Parsed fields configuration after the JSON file has been loaded.
	 *
	 * @param array{'fieldGroups'?: array<mixed>, 'fields'?: array<mixed>} $config
	 *
	 * @return array{'fieldGroups'?: array<mixed>, 'fields'?: array<mixed>}
	 */
	public function config( array $config ): array {
		return $config;
	}

	/**
	 * Arguments passed when registering the Fields settings admin page.
	 *
	 * @param array<string,mixed> $args
	 *
	 * @return array<string,mixed>
	 */
	public function settings_page_args( array $args ): array {
		return $args;
	}
}
