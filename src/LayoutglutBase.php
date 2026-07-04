<?php
namespace Layoutglut;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Layoutglut\layouts\AllLayouts;
use Layoutglut\layouts\productPage\chooseTemplates as ProductPageTemplates;
use Layoutglut\layouts\productPage\dataManage as ProductPageDataManage;


use Layoutglut\layouts\shopLayout\chooseTemplates as ShopLayoutTemplates;
use Layoutglut\layouts\shopLayout\dataManage as ShopLayoutDataManage;




class LayoutglutBase {

	// Declare properties to fix PHP 8.2+ deprecation warnings
	public $menu_slug;

	public function __construct() {

		// Initialize core components
		LayoutglutDatabase::Layoutglut_initialize();
		LayoutglutRegisterScripts::get_instance();
		LayoutglutRegisterMenu::get_instance();
		AllLayouts::get_instance();


		ProductPageDataManage::get_instance();
		ProductPageTemplates::get_instance();
		
		
		ShopLayoutTemplates::get_instance();
		ShopLayoutDataManage::get_instance();
	


		// Add actions
		add_action( 'init', array( $this, 'layoutglutInitialFunctions' ), 9 );
		add_filter( 'update_footer', array( $this, 'layoutglut_admin_footer_version' ), 999 );

		// Hook the redirection function into admin_init
		add_action( 'admin_init', array( $this, 'layoutglut_redirect_after_activation' ) );
	}

	public function layoutglut_redirect_after_activation() {
		if ( ! get_option( 'layoutglut_plugin_first_activation_redirect' ) ) {
			// Set the option to ensure this runs only once
			update_option( 'layoutglut_plugin_first_activation_redirect', true );

			// Redirect to the welcome page after activation
			wp_safe_redirect( admin_url( 'admin.php?page=layoutglut-welcome' ) );
			exit;
		}
	}

	public function layoutglutInitialFunctions() {
		// Load required files
		require_once LAYOUTGLUT_PATH . 'src/ModuleManager.php';
		require_once LAYOUTGLUT_PATH . 'src/library/model/classes/setup.class.php';
		require_once LAYOUTGLUT_PATH . 'src/layouts/productPage/productPageLayout-settings.php';
   	    require_once LAYOUTGLUT_PATH . 'src/layouts/shopLayout/shopLayouts-config.php';
	}

	public function layoutglut_admin_footer_version() {
		return '<span id="layoutglut-footer-version" style="display: none;">Layoutglut ' . LAYOUTGLUT_VERSION . '</span>';
	}

	public static function get_instance() {
		static $instance;

		if ( is_null( $instance ) ) {
			$instance = new self();
		}
		return $instance;
	}
}