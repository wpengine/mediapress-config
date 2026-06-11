<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Plugin class.
 */
class Plugin {
	/**
	 * Get the plugin directory.
	 *
	 * @return string
	 */
	public static function get_dir() {
		return rtrim( dirname( __DIR__ ), '/' );
	}

	/**
	 * Get the plugin url.
	 *
	 * @return string
	 */
	public static function get_url() {
		return rtrim( plugin_dir_url( __DIR__ ), '/' );
	}
}
