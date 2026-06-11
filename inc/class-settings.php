<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Registers the plugin's settings page under the Settings menu.
 */
class Settings {

	public const PAGE_SLUG       = 'mediapress-config';
	public const OPTION_GROUP    = 'mediapress_config';
	public const HOMEPAGE_OPTION = 'mediapress_config_homepage_slug';

	/**
	 * Settings constructor.
	 */
	public function __construct() {}

	/**
	 * Adds the settings submenu under the Settings menu.
	 *
	 * @return void
	 */
	public function register_menu(): void {}

	/**
	 * Registers the settings and fields.
	 *
	 * @return void
	 */
	public function register_settings(): void {}

	/**
	 * Renders the settings page.
	 *
	 * @return void
	 */
	public function render_page(): void {}
}
