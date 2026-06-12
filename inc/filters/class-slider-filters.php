<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for the MediaPress Slider Pro module filters.
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Slider_Filters {

	public function __construct() {
		add_filter( 'mediapress_slider_config', [ $this, 'config' ], 10, 2 );
		add_filter( 'mediapress_slider_allowed_tags', [ $this, 'allowed_tags' ], 10, 2 );
	}

	/**
	 * Per-slider runtime configuration.
	 *
	 * @param array<string,mixed> $config
	 * @param string              $slider_id The block instance's slider ID.
	 *
	 * @return array<string,mixed>
	 */
	public function config( array $config, string $slider_id ): array {
		return $config;
	}

	/**
	 * Allowed HTML tags for sanitising user-authored slide content.
	 *
	 * @param array<string,mixed> $allowed_tags Default: wp_kses_allowed_html('post').
	 * @param string              $slider_id    The block instance's slider ID.
	 *
	 * @return array<string,mixed>
	 */
	public function allowed_tags( array $allowed_tags, string $slider_id ): array {
		return $allowed_tags;
	}
}
