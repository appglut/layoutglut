<?php
namespace Layoutglut\layouts\productPage;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Asset registration for productPage
 */

class ProductPageAssets {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        // Load shared tabs script on both frontend and admin
        add_action('wp_enqueue_scripts', [$this, 'enqueue_shared_tabs_script']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_shared_tabs_script']);
    }
    
    public function enqueue_frontend_assets() {
        $plugin_url = plugin_dir_url(__FILE__);
        
        // Enqueue CSS
        if (file_exists(__DIR__ . '/assets/style.css')) {
            wp_enqueue_style(
                'productPage-style',
                $plugin_url . 'assets/style.css',
                [],
                filemtime(__DIR__ . '/assets/style.css')
            );
        }
        
        // Main product page layout JS
        if (file_exists(__DIR__ . '/assets/productPageLayouts.js')) {
            wp_enqueue_script(
                'layoutglut-product-page',
                $plugin_url . 'assets/productPageLayouts.js',
                ['jquery'],
                filemtime(__DIR__ . '/assets/productPageLayouts.js'),
                true
            );
            
            // Localize script with secure layout_id and nonce
            $this->localize_product_page_script();
        }
        
        // Generic script
        if (file_exists(__DIR__ . '/assets/script.js')) {
            wp_enqueue_script(
                'productPage-script',
                $plugin_url . 'assets/script.js',
                ['jquery'],
                filemtime(__DIR__ . '/assets/script.js'),
                true
            );
        }
    }
    
    public function enqueue_admin_assets($hook) {
        $plugin_url = plugin_dir_url(__FILE__);
        
        // Enqueue admin CSS
        if (file_exists(__DIR__ . '/assets/admin-style.css')) {
            wp_enqueue_style(
                'productPage-admin-style',
                $plugin_url . 'assets/admin-style.css',
                [],
                filemtime(__DIR__ . '/assets/admin-style.css')
            );
        }
        
        // Enqueue admin JS
        if (file_exists(__DIR__ . '/assets/productPageLayouts.js')) {
            wp_enqueue_script(
                'productPage-admin-script',
                $plugin_url . 'assets/productPageLayouts.js',
                ['jquery'],
                filemtime(__DIR__ . '/assets/productPageLayouts.js'),
                true
            );

            // Localize script for admin as well
            $this->localize_admin_script();
        }
    }
    
    /**
     * Localize product page script with secure data
     */
    private function localize_product_page_script() {
        // Get secure layout_id (simplified version for module)
        $layout_id = 0;

        if (is_admin() && current_user_can('manage_options')) {
            // Try multiple sources for layout_id
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin preview parameter with capability check
            if (isset($_GET['layout_id'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin preview parameter with capability check
                $layout_id = absint(sanitize_text_field(wp_unslash($_GET['layout_id'])));
            }
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin parameter with capability check
            elseif (isset($_GET['post'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin parameter with capability check
                $layout_id = absint(sanitize_text_field(wp_unslash($_GET['post'])));
            }
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            elseif (isset($_POST['layout_id'])) {
           // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            $layout_id = absint(sanitize_text_field(wp_unslash($_POST['layout_id'])));
            }
          // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            elseif (isset($_POST['post'])) {
           // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            $layout_id = absint(sanitize_text_field(wp_unslash($_POST['post'])));
            }
        }

        // Create nonce for AJAX calls
        $nonce = wp_create_nonce('layoutglut_ajax_nonce');

        wp_localize_script('layoutglut-product-page', 'layoutglut_product_page_vars', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'layout_id' => $layout_id,
            'nonce' => $nonce,
        ]);
    }

    /**
     * Localize admin script with secure data
     */
    private function localize_admin_script() {
        // Get secure layout_id (simplified version for module)
        $layout_id = 0;

        if (is_admin() && current_user_can('manage_options')) {
            // Try multiple sources for layout_id
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin preview parameter with capability check
            if (isset($_GET['layout_id'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin preview parameter with capability check
                $layout_id = absint(sanitize_text_field(wp_unslash($_GET['layout_id'])));
            }
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin parameter with capability check
            elseif (isset($_GET['post'])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin parameter with capability check
                $layout_id = absint(sanitize_text_field(wp_unslash($_GET['post'])));
            }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            elseif (isset($_POST['layout_id'])) {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            $layout_id = absint(sanitize_text_field(wp_unslash($_POST['layout_id'])));
            }
         // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            elseif (isset($_POST['post'])) {
         // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing --
            $layout_id = absint(sanitize_text_field(wp_unslash($_POST['post'])));
            }
        }

        // Create nonce for AJAX calls
        $nonce = wp_create_nonce('layoutglut_ajax_nonce');

        wp_localize_script('productPage-admin-script', 'layoutglut_product_page_vars', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'layout_id' => $layout_id,
            'nonce' => $nonce,
        ]);
    }

    /**
     * Enqueue shared tabs script for all templates
     * This universal tabs handler works in modals, AJAX content, and regular pages
     */
    public function enqueue_shared_tabs_script() {
        // Path to shared tabs script in productPage assets
        $tabs_script_path = __DIR__ . '/assets/productPage-tabs.js';
        $tabs_script_url = plugin_dir_url(__FILE__) . 'assets/productPage-tabs.js';

        if (file_exists($tabs_script_path)) {
            wp_enqueue_script(
                'layoutglut-tabs',
                $tabs_script_url,
                [],
                filemtime($tabs_script_path),
                true // Load in footer
            );
        }
    }
}

// Initialize the assets class
new \Layoutglut\layouts\productPage\ProductPageAssets();
