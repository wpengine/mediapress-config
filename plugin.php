<?php
/**
 * Plugin Name:       MediaPress Config
 * Plugin URI:        https://bigbite.net
 * Description:       Configuration plugin for MediaPress.
 * Author:            Big Bite
 * Author URI:        https://bigbite.net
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
