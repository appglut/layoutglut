<?php
if (!defined('ABSPATH')) {
    die;
}

// Dynamic template loading based on selected template
function layoutglut_load_template_settings_dynamically() {
    global $wpdb;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
    $layout_id = isset($_GET['layout_id']) ? absint($_GET['layout_id']) : 0;
    if ($layout_id === 0 && isset($_POST['shopg_shop_layoutid'])) {// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
        $layout_id = absint($_POST['shopg_shop_layoutid']);// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
    }

    if ($layout_id === 0) {
        // Default to template1 if no layout ID found
        require_once LAYOUTGLUT_PATH . 'src/layouts/productPage/templates/template1/template1-settings.php';
        return;
    }

    // Get layout template from database
    $cache_key = "layoutglut_layout_template_{$layout_id}";
    $layout_template = wp_cache_get($cache_key, 'layoutglut_layouts');

    if (false === $layout_template) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Direct query required for custom table operation
        $layout_template = $wpdb->get_var(
            $wpdb->prepare("SELECT layout_template FROM {$wpdb->prefix}layoutglut_product_page_layout WHERE id = %d", $layout_id)
        );
        wp_cache_set($cache_key, $layout_template, 'layoutglut_layouts', 30 * MINUTE_IN_SECONDS);
    }

    // Load settings based on template (free version only)
    switch ($layout_template) {
        case 'template2':
            require_once LAYOUTGLUT_PATH . 'src/layouts/productPage/templates/template2/template2-settings.php';
            break;
        case 'template1':
        default:
            require_once LAYOUTGLUT_PATH . 'src/layouts/productPage/templates/template1/template1-settings.php';
            break;
    }
}

// Add action hook to load template settings at the right time
add_action('layoutglut_layout_metaboxes', function($context) {
    if ($context === 'layoutglut') {
        layoutglut_load_template_settings_dynamically();
    }
}, 10);

// Also register for WordPress admin init as backup
add_action('admin_init', function() {
// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
if (isset($_GET['page']) && $_GET['page'] === 'layoutglut_layouts' &&
        isset($_GET['view']) && $_GET['view'] === 'product_page' &&// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
        isset($_GET['action']) && $_GET['action'] === 'edit') {// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
        layoutglut_load_template_settings_dynamically();
    }
}, 15);

// Immediate load for direct access (as fallback)
if (is_admin() &&
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
    (isset($_GET['layout_id']) || (isset($_POST['shopg_shop_layoutid']) && !empty($_POST['shopg_shop_layoutid'])))) {
    layoutglut_load_template_settings_dynamically();
}

/**
 * Helper function to get current layout template
 * Can be used by other parts of the system
 */
function layoutglut_get_current_layout_template() {
    static $current_template = null;

    if ($current_template !== null) {
        return $current_template;
    }

    global $wpdb;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing
    $layout_id = isset($_GET['layout_id']) ? absint($_GET['layout_id']) :
                 (isset($_POST['shopg_shop_layoutid']) ? absint($_POST['shopg_shop_layoutid']) : 0);// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing

    if ($layout_id === 0) {
        $current_template = 'template1'; // Default
        return $current_template;
    }

    // Get template from database with caching
    $cache_key = "layoutglut_current_template_{$layout_id}";
    $current_template = wp_cache_get($cache_key, 'layoutglut_layouts');

    if (false === $current_template) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Direct query required for custom table operation
        $current_template = $wpdb->get_var(
            $wpdb->prepare("SELECT layout_template FROM {$wpdb->prefix}layoutglut_product_page_layout WHERE id = %d", $layout_id)
        );
        $current_template = $current_template ?: 'template1'; // Fallback
        wp_cache_set($cache_key, $current_template, 'layoutglut_layouts', 30 * MINUTE_IN_SECONDS);
    }

    return $current_template;
}


