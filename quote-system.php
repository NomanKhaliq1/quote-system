<?php
/**
 * Plugin Name: Quote System
 * Description: Replaces WooCommerce Cart with a Request for Quote system.
 * Version: 1.0.0
 * Author: Noman Khaliq
 * Text Domain: quote-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define Constants
define( 'QS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'QS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include Loader
require_once QS_PLUGIN_DIR . 'includes/class-qs-loader.php';

// Initialize Plugin
function qs_init() {
	$loader = new QS_Loader();
	$loader->run();
}
add_action( 'plugins_loaded', 'qs_init' );
