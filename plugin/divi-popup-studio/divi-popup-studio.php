<?php
/**
 * Plugin Name: Divi Popup Studio
 * Description: Turns Divi sections and rows into lightbox-style popups with per-element triggers and global display defaults.
 * Version: 0.2.22
 * Author: Bartosz "Bart" Klemensowski
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: divi-popup-studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DPS_VERSION', '0.2.22' );
define( 'DPS_PLUGIN_FILE', __FILE__ );
define( 'DPS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DPS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DPS_SETTINGS_OPTION', 'dps_settings' );

require_once DPS_PLUGIN_DIR . 'includes/class-dps-plugin.php';

add_action( 'plugins_loaded', array( 'DPS_Plugin', 'init' ) );
