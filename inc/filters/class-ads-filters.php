<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Ads Pro module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Ads_Filters {

	public function __construct() {
		add_filter( 'mediapress_ads_slot_rules', [ $this, 'slot_rules' ] );
		add_filter( 'mediapress_ads_config_path', [ $this, 'config_path' ] );
	}

	/**
	 * Rules describing how ad slots are populated and gated.
	 *
	 * @param array<int,mixed> $rules Default [].
	 *
	 * @return array<int,mixed>
	 */
	public function slot_rules( array $rules ): array {
		return $rules;
	}

	/**
	 * Path to the ads JSON configuration file.
	 *
	 * @param string $path Default: bundled example-config.json from the Ads module.
	 */
	public function config_path( string $path ): string {
		return $path;
	}
}
