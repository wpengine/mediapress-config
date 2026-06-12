<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Checklist module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Checklist_Filters {

	public function __construct() {
		add_filter( 'mediapress_checklist_config_path', [ $this, 'config_path' ] );
		add_filter( 'mediapress_checklist_config', [ $this, 'config' ] );
	}

	/**
	 * Path to the checklist JSON configuration file.
	 *
	 * Return an absolute path to a custom JSON file to override the plugin's
	 * default checklist configuration.
	 *
	 * @param string $path Default ''.
	 */
	public function config_path( string $path ): string {
		return $path;
	}

	/**
	 * Parsed checklist configuration array, after the JSON file has been loaded.
	 *
	 * @param array<string,mixed> $config
	 *
	 * @return array<string,mixed>
	 */
	public function config( array $config ): array {
		return $config;
	}
}
