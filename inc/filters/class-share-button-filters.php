<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Share Button Pro module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Share_Button_Filters {

	public function __construct() {
		add_filter( 'mediapress_share_button_block_platforms', [ $this, 'block_platforms' ] );
	}

	/**
	 * Social sharing platforms available in the share button block.
	 *
	 * Each entry typically looks like:
	 *   'twitter' => [ 'label' => 'Twitter', 'icon' => '<svg...>', 'url' => 'https://...' ]
	 *
	 * @param array<string,array<string,string>> $platforms
	 *
	 * @return array<string,array<string,string>>
	 */
	public function block_platforms( array $platforms ): array {
		return $platforms;
	}
}
