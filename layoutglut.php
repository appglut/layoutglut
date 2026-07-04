<?php
/*
 * Plugin Name: Layoutglut
 * Description: Custom solutions for WooCommerce product pages, shop pages, and archive pages — build unique layouts for your store
 * Version: 1.0.0
 * Author: AppGlut
 * Author URI: https://www.appglut.com
 * Plugin URI: https://wordpress.org/plugins/layoutglut/
 * License: GPLv2 or later
 * Text Domain: layoutglut
 * Domain Path: /languages
 * Requires Plugins: woocommerce
 */

defined( 'ABSPATH' ) or die;

define( 'LAYOUTGLUT_NAME', 'Layoutglut' );
define( 'LAYOUTGLUT_VERSION', '1.0.0' );
define( 'LAYOUTGLUT_BASENAME', plugin_basename( __FILE__ ) );
define( 'LAYOUTGLUT_PATH', plugin_dir_path( __FILE__ ) );
define( 'LAYOUTGLUT_URL', plugin_dir_url( __FILE__ ) );
define( 'LAYOUTGLUT_ADMIN_IMAGES', plugin_dir_url( __FILE__ ) . 'src/library/model/assets/images/' );
define( 'LAYOUTGLUT_DIRNAME', dirname( plugin_basename( __FILE__ ) ) );
define( 'LAYOUTGLUT_SLUG', dirname( plugin_basename( __FILE__ ) ) );

// Pro upgrade URLs
define( 'LAYOUTGLUT_PRICING_URL', 'https://www.appglut.com' );
define( 'LAYOUTGLUT_PRO_URL', 'https://www.appglut.com' );
define( 'LAYOUTGLUT_UPGRADE_URL', 'https://www.appglut.com' );

// Autoloader for class loading
require __DIR__ . '/autoloader.php';


// Hook into WooCommerce initialization
add_action( 'woocommerce_init', 'layoutglut_plugin_initialize' );


function layoutglut_plugin_initialize() {
	// Ensure that WooCommerce is loaded before proceeding
	if ( class_exists( 'WooCommerce' ) ) {
		// Run Layoutglut initialization
		Layoutglut\LayoutglutBase::get_instance();
		// Initialize Module Manager
		Layoutglut\ModuleManager::get_instance();

	}
}


