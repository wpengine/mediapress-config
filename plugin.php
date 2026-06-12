<?php
/**
 * Plugin Name:       MediaPress Config
 * Plugin URI:        https://wpengine.com
 * Description:       Configuration plugin for MediaPress.
 * Author:            WP Engine
 * Author URI:        https://wpengine.com
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Text Domain:       mediapress-config
 */

namespace MediaPress_Config;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once rtrim( __DIR__ ) . '/vendor/autoload.php';

/**
 * Runs the plugin setup sequence.
 */
add_action( 'plugins_loaded', __NAMESPACE__ . '\\setup', 0 );

/**
 * Register WP-CLI commands. Runs immediately because WP-CLI defines
 * WP_CLI before any plugin loads.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	new Scaffold_Content_CLI();
}
