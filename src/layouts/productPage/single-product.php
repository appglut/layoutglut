<?php
/**
 * Custom Single Product Template for LayoutGlut
 * Works with both classic and block themes
 */

if (!defined('ABSPATH')) {
    exit;
}

// For block themes, manually output head and body opening
if (wp_is_block_theme()) {
    // Block theme - we need to handle things differently
    // The template_include filter will have already loaded the theme's template
    // We just need to render our content
} else {
    get_header();
}

global $layoutglut_custom_layout, $product;

// Validate product exists
if (!$product || !is_a($product, 'WC_Product')) {
    $product = wc_get_product(get_the_ID());
}

// Check if product and layout exist
if (!$product || empty($layoutglut_custom_layout)) {
    echo '<div class="woocommerce">' . esc_html__('Product not found or no layout assigned.', 'layoutglut') . '</div>';
    if (!wp_is_block_theme()) {
        get_footer();
    }
    return;
}

// Get layout data
$layout = $layoutglut_custom_layout;
$layout_template = sanitize_text_field($layout['layout_template'] ?? 'template1');
$layout_id = intval($layout['id'] ?? 0);
$layout_settings = maybe_unserialize($layout['layout_settings'] ?? array());

// Validate template
$allowed_templates = array('template1', 'template2');
if (!in_array($layout_template, $allowed_templates, true)) {
    echo '<div class="woocommerce">' . esc_html__('Invalid template.', 'layoutglut') . '</div>';
    if (!wp_is_block_theme()) {
        get_footer();
    }
    return;
}

// Build correct template file paths
$template_path = plugin_dir_path(__FILE__) . 'templates/' . $layout_template . '/';
$template_markup_path = $template_path . $layout_template . 'Markup.php';
$template_style_path = $template_path . $layout_template . 'Style.php';

// Check template files exist
if (!file_exists($template_markup_path) || !file_exists($template_style_path)) {
    /* translators: %s: Template file path */
    echo '<div class="woocommerce">' . sprintf(esc_html__('Template files not found at: %s', 'layoutglut'), esc_html($template_path)) . '</div>';
    if (!wp_is_block_theme()) {
        get_footer();
    }
    return;
}

// Build class names
$markup_class = 'Layoutglut\\layouts\\productPage\\templates\\' . $layout_template . '\\' . $layout_template . 'Markup';
$style_class = 'Layoutglut\\layouts\\productPage\\templates\\' . $layout_template . '\\' . $layout_template . 'Style';

// Include template files
require_once $template_markup_path;
require_once $template_style_path;

// Check classes exist
if (!class_exists($markup_class) || !class_exists($style_class)) {
    echo '<div class="woocommerce">' . esc_html__('Template classes not found.', 'layoutglut') . '</div>';
    if (!wp_is_block_theme()) {
        get_footer();
    }
    return;
}

// Enqueue styles
if (!wp_style_is('layoutglut-main', 'enqueued')) {
    wp_enqueue_style('layoutglut-main');
}

if (!wp_style_is('layoutglut-dynamic-css', 'registered')) {
    wp_register_style('layoutglut-dynamic-css', false, array('layoutglut-main'), LAYOUTGLUT_VERSION);
}

if (!wp_style_is('layoutglut-dynamic-css', 'enqueued')) {
    wp_enqueue_style('layoutglut-dynamic-css');
}

// Set up globals
$GLOBALS['layoutglut_layout_settings'] = $layout_settings;
$GLOBALS['layoutglut_layout_id'] = $layout_id;
$GLOBALS['layoutglut_layout_name'] = $layout['layout_name'] ?? '';
$GLOBALS['layoutglut_current_product'] = $product;

// Initialize style class and generate CSS
$style_instance = new $style_class();

if (method_exists($style_instance, 'dynamicCss')) {
    $dynamic_css = $style_instance->dynamicCss($layout_id);
    if (!empty($dynamic_css)) {
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS is generated from sanitized settings values, all CSS properties and values are validated during construction
        wp_add_inline_style('layoutglut-dynamic-css', $dynamic_css );
    }
}

// Initialize markup class
$markup_instance = new $markup_class($layout_settings, false);

// Render custom layout
echo '<div class="layoutglut-product-page-container">';

if (method_exists($markup_instance, 'layout_render')) {
    $template_data = array(
        'layout_id' => $layout_id,
        'layout_name' => $layout['layout_name'] ?? '',
        'settings' => $layout_settings
    );
    $markup_instance->layout_render($template_data);
}

echo '</div>';

// Clean up globals
unset($GLOBALS['layoutglut_layout_settings']);
unset($GLOBALS['layoutglut_layout_id']);
unset($GLOBALS['layoutglut_layout_name']);
unset($GLOBALS['layoutglut_current_product']);

if (!wp_is_block_theme()) {
    get_footer();
}
