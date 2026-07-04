<?php
namespace Layoutglut;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LayoutglutRegisterScripts {

    private $load_assets = false;
    public $wishOptions;

    public function __construct() {

        $this->wishOptions = get_option( 'aglayoutglut_wishlist_options' );
        
        // Include all module asset registration files
        $this->include_module_assets();

        add_action( 'admin_init', [ $this, 'layoutglut_check_admin_pages' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'layoutglut_conditionally_enqueue_assets' ], 9999 );
        add_action( 'admin_enqueue_scripts', [ $this, 'layoutglut_conditionally_enqueue_assets' ], 9999 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueueTemplatePreviewAssets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueueEnhancementTemplateAssets' ] );

        // Register virtual handles for dynamic inline CSS/JS (printed in footer)
        add_action( 'wp_enqueue_scripts', [ $this, 'register_dynamic_handles' ], 5 );
        add_action( 'admin_enqueue_scripts', [ $this, 'register_dynamic_handles' ], 5 );
        add_action( 'wp_footer', [ $this, 'print_dynamic_assets' ], 99 );
        add_action( 'admin_footer', [ $this, 'print_dynamic_assets' ], 99 );
    }
    
    /**
     * Include all module asset registration files
     */
    private function include_module_assets() {
        $module_assets = [
         
          LAYOUTGLUT_PATH . 'src/layouts/shopLayout/assets.php',
          LAYOUTGLUT_PATH . 'src/layouts/productPage/assets.php',
        
        ];
        
        foreach ($module_assets as $asset_file) {
            if (file_exists($asset_file)) {
                require_once $asset_file;
            }
        }
    }

    public function layoutglut_check_admin_pages() {
        // Security check for admin pages
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Verify nonce for admin pages that modify data - FIXED: Proper sanitization and unslashing
        if (isset($_GET['action']) && !isset($_GET['_wpnonce'])) {
            return;
        }
        
        if (isset($_GET['action']) && isset($_GET['_wpnonce'])) {
            $nonce = sanitize_text_field(wp_unslash($_GET['_wpnonce']));
            if (!wp_verify_nonce($nonce, 'layoutglut_admin_nonce')) {
                return;
            }
        }
        
        $this->load_assets = true;

    }

    public function layoutglut_conditionally_enqueue_assets() {
        // Always load Font Awesome (safe to load globally)
        wp_enqueue_style( 'layoutglut-fontawesome', LAYOUTGLUT_URL . 'src/library/model/assets/css/all.min.css', [], LAYOUTGLUT_VERSION, 'all' );

        // Load main assets
        $this->layoutglut_plugin_css();
        $this->layoutglut_plugin_js();

       if ( is_singular() ) {
		global $post;

		// Extract shortcodes with attributes
		$shortcode_pattern = get_shortcode_regex( [ 'shopg_shop_layout' ] );
		if ( preg_match_all( '/' . $shortcode_pattern . '/s', $post->post_content, $matches ) ) {
			foreach ( $matches[3] as $shortcode_attrs ) {
				$atts = shortcode_parse_atts( $shortcode_attrs );
				if ( isset( $atts['id'] ) ) {
					$shortcode_id = absint( $atts['id'] );

					$dynamic_style = new \Layoutglut\layouts\shopLayout\dynamicStyle();
					$dynamic_css = $dynamic_style->dynamicCss( $shortcode_id );

					if ( ! empty( $dynamic_css ) ) {
						wp_add_inline_style( 'layoutglut-main', $dynamic_css );
					}
				}
			}
		}
	}
    }

    public function layoutglut_plugin_css() {
        // Load main plugin stylesheet - use filemtime for cache busting
        $style_css_path = LAYOUTGLUT_PATH . 'global-assets/css/style.css';
        wp_enqueue_style(
            'layoutglut-main',
            LAYOUTGLUT_URL . 'global-assets/css/style.css',
            [],
            file_exists( $style_css_path ) ? filemtime( $style_css_path ) : LAYOUTGLUT_VERSION
        );

        // Load centralized notification stylesheet - use filemtime for cache busting
        $notification_css_path = LAYOUTGLUT_PATH . 'global-assets/css/layoutglut-notification.css';
        wp_enqueue_style(
            'layoutglut-notification',
            LAYOUTGLUT_URL . 'global-assets/css/layoutglut-notification.css',
            [],
            file_exists( $notification_css_path ) ? filemtime( $notification_css_path ) : LAYOUTGLUT_VERSION
        );
    }

    public function layoutglut_plugin_js() {
        // Core dependencies
        wp_enqueue_script( 'jquery' );
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
        wp_enqueue_script( 'jquery-ui-core' );
        wp_enqueue_script( 'jquery-ui-sortable' );
        wp_enqueue_script( 'jquery-ui-draggable' );

        // Load centralized notification utility - must load before other scripts that use it
        $notification_script_path = LAYOUTGLUT_PATH . 'global-assets/js/layoutglut-notification.js';
        wp_enqueue_script(
            'layoutglut-notification',
            LAYOUTGLUT_URL . 'global-assets/js/layoutglut-notification.js',
            [],
            file_exists( $notification_script_path ) ? filemtime( $notification_script_path ) : LAYOUTGLUT_VERSION,
            true
        );

        $admin_script_path = LAYOUTGLUT_PATH . 'global-assets/js/layoutglut-admin.js';
        wp_enqueue_script(
                'layoutglut-admin-script',
                LAYOUTGLUT_URL . 'global-assets/js/layoutglut-admin.js',
                ['jquery', 'layoutglut-notification'],
                file_exists( $admin_script_path ) ? filemtime( $admin_script_path ) : LAYOUTGLUT_VERSION,
                true
            );
    }

    /**
     * Enqueue CSS and JS for template preview functionality
     * Used by: Product Page, Cart, Order Complete, My Account template galleries, and all showcase modules
     */
    public function enqueueTemplatePreviewAssets( $hook ) {
        // Only load on the templates page
        $page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : '';
        if ( $page !== 'layoutglut_layouts' && $page !== 'layoutglut_showcases' ) {
            return;
        }

        // Verify nonce for admin operations
        if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_admin_action' ) ) {
            return;
        }

        // Enqueue centralized CSS
        wp_enqueue_style(
            'layoutglut-template-html-demo',
            LAYOUTGLUT_URL . 'global-assets/css/template-html-demo.css',
            array(),
            LAYOUTGLUT_VERSION
        );

        // Enqueue centralized JS
        wp_enqueue_script(
            'layoutglut-template-html-demo',
            LAYOUTGLUT_URL . 'global-assets/js/template-html-demo.js',
            array(),
            LAYOUTGLUT_VERSION,
            true
        );

        // Enqueue shared tabs script - universal tabs handler for all templates
        // Works in modals, AJAX loaded content, and regular pages
        $tabs_script_path = LAYOUTGLUT_PATH . 'src/layouts/productPage/assets/productPage-tabs.js';
        $tabs_script_url = LAYOUTGLUT_URL . 'src/layouts/productPage/assets/productPage-tabs.js';

        wp_enqueue_script(
            'layoutglut-tabs',
            $tabs_script_url,
            array(),
            file_exists( $tabs_script_path ) ? filemtime( $tabs_script_path ) : time(),
            true
        );

        // Localize script with ajax URL and nonce for template demo functionality
        wp_localize_script('layoutglut-template-html-demo', 'layoutglut_admin_vars', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('layoutglut_admin_nonce')
        ));
    }

    /**
     * Enqueue CSS and JS for enhancement template galleries
     * Used by: Product Badges, Product Comparison, Product Quick View
     */
    public function enqueueEnhancementTemplateAssets( $hook ) {
        // Only load on the enhancements page
        $page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : '';
        if ( $page !== 'layoutglut_enhancements' ) {
            return;
        }

        // Verify nonce for admin operations
        if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_admin_action' ) ) {
            return;
        }

        // Enqueue centralized CSS (same template gallery styles)
        wp_enqueue_style(
            'layoutglut-template-html-demo',
            LAYOUTGLUT_URL . 'global-assets/css/template-html-demo.css',
            array(),
            LAYOUTGLUT_VERSION
        );

        // Enqueue centralized JS
        wp_enqueue_script(
            'layoutglut-template-html-demo',
            LAYOUTGLUT_URL . 'global-assets/js/template-html-demo.js',
            array(),
            LAYOUTGLUT_VERSION,
            true
        );

        // Enqueue shared tabs script - universal tabs handler for all templates
        // Works in modals, AJAX loaded content, and regular pages
        $tabs_script_path = LAYOUTGLUT_PATH . 'src/layouts/productPage/assets/productPage-tabs.js';
        $tabs_script_url = LAYOUTGLUT_URL . 'src/layouts/productPage/assets/productPage-tabs.js';

        wp_enqueue_script(
            'layoutglut-tabs',
            $tabs_script_url,
            array(),
            file_exists( $tabs_script_path ) ? filemtime( $tabs_script_path ) : time(),
            true
        );

        // Localize script with ajax URL and nonce for template demo functionality
        wp_localize_script('layoutglut-template-html-demo', 'layoutglut_admin_vars', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('layoutglut_admin_nonce')
        ));
    }

    /**
     * Securely get layout_id with proper validation - FIXED: Added nonce verification
     */
    private function layoutglut_get_secure_layout_id() {
        // Only get layout_id in admin context with proper permissions
        if (!is_admin() || !current_user_can('manage_options')) {
            return 0;
        }

        // FIXED: Added nonce verification for GET requests
        if (isset($_GET['page']) && isset($_GET['layout_id'])) {
            // For layout editing pages, we should verify nonce if it's provided
            if (isset($_GET['_wpnonce'])) {
                $nonce = sanitize_text_field(wp_unslash($_GET['_wpnonce']));
                if (!wp_verify_nonce($nonce, 'layoutglut_admin_nonce')) {
                    return 0;
                }
            }
        }

        // Verify page context - FIXED: Added proper sanitization
        if (!isset($_GET['page'])) {
            return 0;
        }
        
        $page = sanitize_text_field(wp_unslash($_GET['page']));
        if (!in_array($page, ['layoutglut_layouts', 'layoutglut_enhancements', 'layoutglut_showcases'], true)) {
            return 0;
        }

        // Get and validate layout_id - FIXED: Added proper sanitization
        $layout_id = isset($_GET['layout_id']) ? absint(wp_unslash($_GET['layout_id'])) : 0;
        
        // Additional validation: check if layout_id exists in database
        if ($layout_id > 0 && !$this->layoutglut_layout_exists($layout_id)) {
            return 0;
        }

        return $layout_id;
    }

    /**
     * Check if layout exists in database - FIXED: Proper prepared statements
     */
    private function layoutglut_layout_exists($layout_id) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'layoutglut_product_page_layout';

        // Check cache first
        $cache_key = "layoutglut_layout_exists_{$layout_id}";
        $cached_result = wp_cache_get( $cache_key, 'layoutglut_layouts' );

        if ( false !== $cached_result ) {
            return (bool) $cached_result;
        }

        // FIXED: Check if table exists with proper prepared statement
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table existence check
        $table_exists = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = %s AND table_name = %s",
                DB_NAME,
                $table_name
            )
        );

        if (!$table_exists) {
            return false;
        }

        // FIXED: Proper prepared statement for counting records
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table query
        $exists = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}layoutglut_product_page_layout WHERE id = %d",
                $layout_id
            )
        );

        $layout_exists = $exists > 0;

        // Cache for 15 minutes
        wp_cache_set( $cache_key, $layout_exists, 'layoutglut_layouts', 15 * MINUTE_IN_SECONDS );

        return $layout_exists;
    }

  
    /**
     * Validate admin page access with proper nonce handling
     */
    private function layoutglut_validate_admin_access() {
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            return false;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Page parameter validation only, no data modification
        if (!isset($_GET['page'])) {
            return false;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Page parameter validation only, no data modification
        $page = sanitize_text_field(wp_unslash($_GET['page']));
        $allowed_pages = ['layoutglut_layouts', 'layoutglut_enhancements', 'layoutglut_showcases'];
        
        if (!in_array($page, $allowed_pages, true)) {
            return false;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checking for action existence before nonce verification
        $has_get_action = isset($_GET['action']);
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Checking for action existence before nonce verification  
        $has_post_action = isset($_POST['action']);
        
        if ($has_get_action || $has_post_action) {
            $nonce_field = '_wpnonce';
            
            if ($has_post_action) {
                // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verification performed below
                if (!isset($_POST[$nonce_field])) {
                    return false;
                }
                // phpcs:ignore WordPress.Security.NonceVerification.Missing -- This is the nonce verification
                $nonce = sanitize_text_field(wp_unslash($_POST[$nonce_field]));
            } else {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce verification performed below
                if (!isset($_GET[$nonce_field])) {
                    return false;
                }
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This is the nonce verification
                $nonce = sanitize_text_field(wp_unslash($_GET[$nonce_field]));
            }
            
            if (!wp_verify_nonce($nonce, 'layoutglut_admin_nonce')) {
                return false;
            }
        }

        return true;
    }

    /**
     * Register virtual handles for dynamic inline CSS/JS
     * Template files use wp_add_inline_style('layoutglut-dynamic-css', ...) and
     * wp_add_inline_script('layoutglut-dynamic-js', ...) to add content.
     * Assets are printed in the footer after all template code has run.
     */
    public function register_dynamic_handles() {
        wp_register_style( 'layoutglut-dynamic-css', false, [ 'layoutglut-main' ], LAYOUTGLUT_VERSION );
        // Register template-specific style handles
        wp_register_style( 'layoutglut-template1-css', false, [ 'layoutglut-dynamic-css' ], LAYOUTGLUT_VERSION );
        wp_register_style( 'layoutglut-template2-css', false, [ 'layoutglut-dynamic-css' ], LAYOUTGLUT_VERSION );
        wp_register_script( 'layoutglut-dynamic-js', false, [ 'jquery' ], LAYOUTGLUT_VERSION, true );
    }

    /**
     * Print accumulated dynamic inline CSS and JS in the footer
     */
    public function print_dynamic_assets() {
        wp_enqueue_style( 'layoutglut-dynamic-css' );
        wp_print_styles( 'layoutglut-dynamic-css' );
        // Enqueue template-specific styles
        wp_enqueue_style( 'layoutglut-template1-css' );
        wp_print_styles( 'layoutglut-template1-css' );
        wp_enqueue_style( 'layoutglut-template2-css' );
        wp_print_styles( 'layoutglut-template2-css' );
        wp_enqueue_script( 'layoutglut-dynamic-js' );
        wp_print_scripts( 'layoutglut-dynamic-js' );
    }

    public static function get_instance() {
        static $instance = null;

        if ( is_null( $instance ) ) {
            $instance = new self();
        }

        return $instance;
    }
}