<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Scaffold for top-level MediaPress Core filters (not module-specific).
 *
 * Each method is a no-op stub that returns the value unchanged. Replace the
 * stub body to customise, or remove the matching add_filter call to opt out.
 */
class Core_Filters {

	public function __construct() {
		add_filter( 'mediapress_media_featured_image_variations_flag', [ $this, 'media_featured_image_variations_flag' ] );
		add_filter( 'mediapress_rest_setup_items', [ $this, 'rest_setup_items' ] );
	}

	/**
	 * Feature flag for the Media Featured Image Variations functionality.
	 *
	 * Defined in inc/class-feature-flags.php.
	 *
	 * @param bool $enabled Default false.
	 */
	public function media_featured_image_variations_flag( bool $enabled ): bool {
		return $enabled;
	}

	/**
	 * Setup items returned by the MediaPress REST setup endpoint.
	 *
	 * Defined in inc/class-rest-setup-controller.php.
	 *
	 * @param array<int,mixed> $items Default [].
	 *
	 * @return array<int,mixed>
	 */
	public function rest_setup_items( array $items ): array {
		return $items;
	}
}
