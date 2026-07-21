<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Handles the Monetization related features.
 */
class Monetization {

	/**
	 * Cached value for whether Monetization package is enabled.
	 *
	 * @var bool|null
	 */
	private ?bool $monetization_enabled = null;

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_monetization_block_pattern_categories' ] );
	}

	/**
	 * Determines whether Monetization package is enabled.
	 *
	 * Uses a per-request cache so the check is only done once.
	 *
	 * @return bool
	 */
	private function is_monetization_enabled(): bool {
		if ( null !== $this->monetization_enabled ) {
			return $this->monetization_enabled;
		}

		// Check if monetization package is enabled via WordPress option.
		$this->monetization_enabled = (bool) get_option( 'mediapress_package_enabled_monetization', false );

		return $this->monetization_enabled;
	}

	/**
	 * Register Monetization Block Pattern Categories.
	 *
	 * @return void
	 */
	public function register_monetization_block_pattern_categories(): void {
		if ( ! $this->is_monetization_enabled() ) {
			return;
		}

		$block_pattern_categories = [
			'monetization' => [
				'label' => __( 'Monetization', 'mediapress-theme' ),
			],
		];

		foreach ( $block_pattern_categories as $name => $properties ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}
