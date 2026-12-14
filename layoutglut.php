<?php
/**
 * Plugin Name: LayoutGlut - PDF, Doc, Excel, Image and more File preview for WooCommerce
 * Plugin URI:  https://wordpress.org/plugins/layoutglut/
 * Description: Let customers preview product files (PDF, Word, Excel, PowerPoint, images, video and audio) on the product page, shop and archive pages before they buy.
 * Version:     3.4.0
 * Author:      AppGlut
 * Author URI:  https://appglut.com
 * License:     GPL-2.0-or-later
 * Text Domain: layoutglut
 * Domain Path: /languages
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 7.0
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

define( 'LAYOUTGLUT_VERSION', '3.4.0' );
define( 'LAYOUTGLUT_FILE', __FILE__ );
define( 'LAYOUTGLUT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LAYOUTGLUT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LAYOUTGLUT_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Version of the extension API (hooks, window.layoutglut, window.LayoutGlutViewer) that
 * LayoutGlut Pro and other add-ons build on. See EXTENDING.md.
 */
define( 'LAYOUTGLUT_EXTEND_API', 1 );

require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-settings.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-files.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-templates.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-metabox.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-frontend.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-builder.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-page.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-block-templates.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-ajax.php';
require_once LAYOUTGLUT_PLUGIN_DIR . 'includes/class-layoutglut-admin.php';

/**
 * Asset version: the file's modification time, so browsers never keep an old copy after an update.
 *
 * @param string $file Absolute path.
 * @return string
 */
function layoutglut_asset_ver( $file ) {
	return file_exists( $file ) ? LAYOUTGLUT_VERSION . '.' . filemtime( $file ) : LAYOUTGLUT_VERSION;
}

/**
 * Whether LayoutGlut Pro is active.
 *
 * @return bool
 */
function layoutglut_is_pro_enabled() {
	$active = defined( 'LAYOUTGLUT_PRO_VERSION' );
	/**
	 * Filter whether LayoutGlut Pro features are enabled.
	 *
	 * @param bool $active Whether the Pro add-on is loaded.
	 */
	return (bool) apply_filters( 'layoutglut_is_pro_enabled', $active );
}

register_activation_hook( __FILE__, 'layoutglut_activate' );

/**
 * Store default settings on first activation.
 *
 * @return void
 */
function layoutglut_activate() {
	if ( false === get_option( LayoutGlut_Settings::OPTION, false ) ) {
		add_option( LayoutGlut_Settings::OPTION, LayoutGlut_Settings::defaults() );
	}
	update_option( 'layoutglut_version', LAYOUTGLUT_VERSION );
}

// Declare compatibility with WooCommerce High-Performance Order Storage.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action( 'plugins_loaded', 'layoutglut_init', 20 );

/**
 * Boot the plugin.
 *
 * @return void
 */
function layoutglut_init() {
	load_plugin_textdomain( 'layoutglut', false, dirname( LAYOUTGLUT_PLUGIN_BASENAME ) . '/languages' ); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action(
			'admin_notices',
			static function () {
				echo '<div class="notice notice-error"><p>' . esc_html__( 'LayoutGlut needs WooCommerce to be installed and active.', 'layoutglut' ) . '</p></div>';
			}
		);
		return;
	}

	LayoutGlut_Metabox::init();
	LayoutGlut_Frontend::init();
	LayoutGlut_Page::init();
	LayoutGlut_Block_Templates::init();
	LayoutGlut_Ajax::init();
	if ( is_admin() ) {
		LayoutGlut_Admin::get_instance();
	}

	/**
	 * LayoutGlut has loaded. Add-ons register their hooks here.
	 *
	 * @param int $api Extension API version (LAYOUTGLUT_EXTEND_API).
	 */
	do_action( 'layoutglut_loaded', LAYOUTGLUT_EXTEND_API );
}

/**
 * Plugin row link to the settings screen.
 */
add_filter(
	'plugin_action_links_' . LAYOUTGLUT_PLUGIN_BASENAME,
	static function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=layoutglut-settings' ) ) . '">' . esc_html__( 'Settings', 'layoutglut' ) . '</a>' );
		if ( ! layoutglut_is_pro_enabled() ) {
			$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=layoutglut-pro-features' ) ) . '" style="color:#d97706;font-weight:600">' . esc_html__( 'Go Pro', 'layoutglut' ) . '</a>';
		}
		return $links;
	}
);
