<?php
/**
 * Plugin Name: GWP Page URL Exporter
 * Description: Export WordPress page and custom post type URLs as PHP code snippets using esc_url and home_url.
 * Version: 1.0.0
 * Author: GRT Woo Press
 * Prefix: gwp
 * Text Domain: gwp-page-url-exporter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GWP_PUE_VERSION', '1.0.0' );
define( 'GWP_PUE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GWP_PUE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once GWP_PUE_PLUGIN_DIR . 'includes/admin/class-gwp-admin.php';
require_once GWP_PUE_PLUGIN_DIR . 'includes/admin/class-gwp-settings.php';

function gwp_pue_bootstrap() {
	new GWP_Page_URL_Exporter_Admin();
	new GWP_Page_URL_Exporter_Settings();
}
add_action( 'plugins_loaded', 'gwp_pue_bootstrap' );

