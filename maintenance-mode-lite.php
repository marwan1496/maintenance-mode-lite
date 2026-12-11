<?php
/**
 * Plugin Name:       Maintenance Mode Lite
 * Plugin URI:        https://github.com/marwan1496/maintenance-mode-lite
 * Description:       One-click coming soon or maintenance page with automatic administrator bypass.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Marwan Shokry
 * Author URI:        https://github.com/marwan1496
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       maintenance-mode-lite
 *
 * @package Maintenance_Mode_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMLITE_VERSION', '1.0.0' );
define( 'MMLITE_FILE', __FILE__ );
define( 'MMLITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMLITE_URL', plugin_dir_url( __FILE__ ) );

require_once MMLITE_DIR . 'includes/class-mmlite-settings.php';
require_once MMLITE_DIR . 'includes/class-mmlite-frontend.php';
require_once MMLITE_DIR . 'includes/class-mmlite-admin.php';

/**
 * Boots the plugin.
 *
 * @return void
 */
function mmlite_run() {
	( new MMLITE_Frontend() )->init();
	( new MMLITE_Admin() )->init();
}
add_action( 'plugins_loaded', 'mmlite_run' );
