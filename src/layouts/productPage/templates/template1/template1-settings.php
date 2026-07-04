<?php
/**
 * Single Product Template1 Specific Settings
 *
 * This file contains settings specifically designed for Template1 single product layout.
 * Template1 features:
 * - Product gallery with main image and thumbnails
 * - Product info with badges, title, rating, price, description
 * - Product options (color, size variations)
 * - Purchase section with quantity selector and add to cart
 * - Features section with service highlights
 * - Related products carousel
 */

if (!defined('ABSPATH')) {
    exit;
}

$layoutglut_productpage_styling = "shopg_productpage_settings_template1";


// Live Preview Section
AGLAYOUTGLUT::createMetabox(
	'shopg_product_page_live_preview',
	array(
		'title' => __( 'Preview - Demo Mode', 'layoutglut' ),
		'post_type' => 'productpage',
		'context' => 'normal',
	)
);
AGLAYOUTGLUT::createSection(
	'shopg_product_page_live_preview',
	array(
		'fields' => array(
			array(
				'type' => 'preview',
			),
		),
	)
);

// Main Single Product Styling Settings
AGLAYOUTGLUT::createMetabox(
    $layoutglut_productpage_styling,
    array(
        'title' => esc_html__('Template1 Single Product Settings', 'layoutglut'),
        'post_type' => 'productpage',
        'context' => 'side',
    )
);


// Create fields array with overwrite option
$layoutglut_all_fields1 = array(
    array(
        'id'      => 'overwrite-all-products',
        'type'    => 'switcher',
        'title'   => __("Overwrite All Products", 'layoutglut'),
        'default' => false
    ),
    array(
        'id' => 'overwrite-specific-products',
        'type'        => 'select_products',
        'title'       => __("Overwrite Specific Products", 'layoutglut'),
        'placeholder' => __("Select products", 'layoutglut'),
        'chosen'      => true,
        'multiple'    => true,
        'options' => 'select_products'
    ),
    array(
                'id' => 'product-page-settings',
                'type' => 'tabbed',
                'title' => __('Template1 Configuration', 'layoutglut'),
                'tabs' => array(

                    // ==================== PRODUCT GALLERY SETTINGS ====================
                    array(
                        'title' => __('Product Gallery', 'layoutglut'),
                        'icon' => 'fas fa-images',
                        'fields' => array(

                            // Main Image Settings
                            array(
                                'id' => 'main_image_settings',
                                'type' => 'fieldset',
                                'title' => __('Main Image Display', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'main_image_background',
                                        'type' => 'color',
                                        'title' => __('Main Image Background', 'layoutglut'),
                                        'default' => '#f9fafb',
                                    ),
                                    array(
                                        'id' => 'main_image_object_fit',
                                        'type' => 'select',
                                        'title' => __('Image Fit Mode', 'layoutglut'),
                                        'options' => array(
                                            'cover' => __('Cover (Fill Container)', 'layoutglut'),
                                            'contain' => __('Contain (Show Full Image)', 'layoutglut'),
                                            'fill' => __('Fill (Stretch Image)', 'layoutglut'),
                                        ),
                                        'default' => 'cover',
                                    ),
                                    array(
                                        'id' => 'main_image_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Main Image Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 8,
                                    ),
                                    array(
                                        'id' => 'main_image_border_color',
                                        'type' => 'color',
                                        'title' => __('Main Image Border Color', 'layoutglut'),
                                        'default' => '#e5e7eb',
                                    ),
                                    array(
                                        'id' => 'main_image_border_width',
                                        'type' => 'slider',
                                        'title' => __('Main Image Border Width', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 5,
                                        'step' => 1,
                                        'default' => 1,
                                    ),
                                    array(
                                        'id' => 'main_image_padding',
                                        'type' => 'slider',
                                        'title' => __('Main Image Padding', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 50,
                                        'step' => 2,
                                        'default' => 14,
                                    ),
                                    array(
                                        'id' => 'enable_shimmer_effect',
                                        'type' => 'switcher',
                                        'title' => __('Enable Shimmer Effect', 'layoutglut'),
                                        'default' => false,
                                    ),
                                    array(
                                        'id' => 'shimmer_speed',
                                        'type' => 'slider',
                                        'title' => __('Shimmer Animation Speed', 'layoutglut'),
                                        'unit' => 's',
                                        'min' => 1,
                                        'max' => 10,
                                        'step' => 0.5,
                                        'default' => 3,
                                        'dependency' => array('enable_shimmer_effect', '==', true),
                                    ),
                                    array(
                                        'id' => 'shimmer_opacity',
                                        'type' => 'slider',
                                        'title' => __('Shimmer Opacity', 'layoutglut'),
                                        'unit' => '%',
                                        'min' => 5,
                                        'max' => 50,
                                        'step' => 5,
                                        'default' => 20,
                                        'dependency' => array('enable_shimmer_effect', '==', true),
                                    ),
                                    array(
                                        'id' => 'main_image_shadow',
                                        'type' => 'switcher',
                                        'title' => __('Enable Image Shadow', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'main_image_shadow_color',
                                        'type' => 'color',
                                        'title' => __('Shadow Color', 'layoutglut'),
                                        'default' => 'rgba(0,0,0,0.1)',
                                        'dependency' => array('main_image_shadow', '==', true),
                                    ),
                                    array(
                                        'id' => 'main_image_margin_bottom',
                                        'type' => 'slider',
                                        'title' => __('Main Image Bottom Margin', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 50,
                                        'step' => 2,
                                        'default' => 20,
                                    ),
                                    array(
                                        'id' => 'main_image_hover_scale',
                                        'type' => 'switcher',
                                        'title' => __('Enable Hover Scale Effect', 'layoutglut'),
                                        'default' => false,
                                    ),
                                    array(
                                        'id' => 'main_image_hover_scale_value',
                                        'type' => 'slider',
                                        'title' => __('Hover Scale Value', 'layoutglut'),
                                        'unit' => 'x',
                                        'min' => 1.02,
                                        'max' => 1.15,
                                        'step' => 0.01,
                                        'default' => 1.05,
                                        'dependency' => array('main_image_hover_scale', '==', true),
                                    ),
                                    array(
                                        'id' => 'main_image_hover_brightness',
                                        'type' => 'switcher',
                                        'title' => __('Enable Hover Brightness', 'layoutglut'),
                                        'default' => false,
                                    ),
                                    array(
                                        'id' => 'main_image_hover_brightness_value',
                                        'type' => 'slider',
                                        'title' => __('Hover Brightness Level', 'layoutglut'),
                                        'unit' => '%',
                                        'min' => 100,
                                        'max' => 130,
                                        'step' => 5,
                                        'default' => 110,
                                        'dependency' => array('main_image_hover_brightness', '==', true),
                                    ),
                                ),
                            ),

                            // Thumbnail Settings
                            array(
                                'id' => 'thumbnail_settings',
                                'type' => 'fieldset',
                                'title' => __('Thumbnail Gallery', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'show_thumbnails',
                                        'type' => 'switcher',
                                        'title' => __('Show Thumbnail Gallery', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'thumbnail_alignment',
                                        'type' => 'select',
                                        'title' => __('Thumbnail Alignment', 'layoutglut'),
                                        'options' => array(
                                            'flex-start' => __('Left', 'layoutglut'),
                                            'center' => __('Center', 'layoutglut'),
                                            'flex-end' => __('Right', 'layoutglut'),
                                        ),
                                        'default' => 'flex-start',
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Thumbnail Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 15,
                                        'step' => 1,
                                        'default' => 6,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_spacing',
                                        'type' => 'slider',
                                        'title' => __('Thumbnail Spacing', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 4,
                                        'max' => 20,
                                        'step' => 2,
                                        'default' => 8,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_size',
                                        'type' => 'slider',
                                        'title' => __('Thumbnail Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 60,
                                        'max' => 150,
                                        'step' => 5,
                                        'default' => 80,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_opacity',
                                        'type' => 'slider',
                                        'title' => __('Inactive Thumbnail Opacity', 'layoutglut'),
                                        'unit' => '%',
                                        'min' => 20,
                                        'max' => 100,
                                        'step' => 5,
                                        'default' => 70,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_hover_scale',
                                        'type' => 'switcher',
                                        'title' => __('Enable Hover Scale Effect', 'layoutglut'),
                                        'default' => true,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_border_width',
                                        'type' => 'slider',
                                        'title' => __('Thumbnail Border Width', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 5,
                                        'step' => 1,
                                        'default' => 2,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_border_color',
                                        'type' => 'color',
                                        'title' => __('Thumbnail Border Color', 'layoutglut'),
                                        'default' => 'transparent',
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_active_border',
                                        'type' => 'color',
                                        'title' => __('Active Thumbnail Border', 'layoutglut'),
                                        'default' => '#667eea',
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_hover_border',
                                        'type' => 'color',
                                        'title' => __('Thumbnail Hover Border', 'layoutglut'),
                                        'default' => '#2563eb',
                                        'dependency' => array('show_thumbnails', '==', true),
                                    ),
                                    array(
                                        'id' => 'thumbnail_gallery_margin_top',
                                        'type' => 'slider',
                                        'title' => __('Thumbnail Gallery Top Margin', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 40,
                                        'step' => 2,
                                        'default' => 16,
                                        'dependency' => array('show_thumbnails', '==', true),
                                    )
                                ),
                            ),

                            // Gallery Interaction Settings
                            array(
                                'id' => 'gallery_interaction_settings',
                                'type' => 'fieldset',
                                'title' => __('Gallery Interaction', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_image_lightbox',
                                        'type' => 'switcher',
                                        'title' => __('Enable Lightbox on Click', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'main_image_cursor',
                                        'type' => 'select',
                                        'title' => __('Image Cursor Style', 'layoutglut'),
                                        'options' => array(
                                            'pointer' => __('Pointer (Click to Zoom)', 'layoutglut'),
                                            'zoom-in' => __('Zoom In', 'layoutglut'),
                                            'default' => __('Default', 'layoutglut'),
                                        ),
                                        'default' => 'zoom-in',
                                    ),
                                    array(
                                        'id' => 'enable_image_hover_zoom',
                                        'type' => 'switcher',
                                        'title' => __('Enable Hover Zoom Effect', 'layoutglut'),
                                        'default' => false,
                                    ),
                                    array(
                                        'id' => 'hover_zoom_level',
                                        'type' => 'slider',
                                        'title' => __('Hover Zoom Level', 'layoutglut'),
                                        'unit' => 'x',
                                        'min' => 1.5,
                                        'max' => 3,
                                        'step' => 0.1,
                                        'default' => 2,
                                        'dependency' => array('enable_image_hover_zoom', '==', true),
                                    ),
                                ),
                            ),

                        ),
                    ),

                    // ==================== PRODUCT INFO SETTINGS ====================
                    array(
                        'title' => __('Product Info', 'layoutglut'),
                        'icon' => 'fas fa-info-circle',
                        'fields' => array(

                            // Product Badges Module
                            array(
                                'id' => 'badges_integration',
                                'type' => 'fieldset',
                                'title' => __('Product Badges Module', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_badges',
                                        'type' => 'switcher',
                                        'title' => __('Enable Product Badges', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'badge_layout_id',
                                        'type' => 'select_badge_layouts',
                                        'title' => __('Select Badge Layout', 'layoutglut'),
                                        'placeholder' => __('Select a badge layout', 'layoutglut'),
                                        'default' => '',
                                        'dependency' => array('enable_badges', '==', true),
                                    ),
                                    array(
                                        'id' => 'badge_position',
                                        'type' => 'select',
                                        'title' => __('Badge Position', 'layoutglut'),
                                        'options' => array(
                                            'on_product_image' => __('On Product Image', 'layoutglut'),
                                            'before_product_title' => __('Before Product Title', 'layoutglut'),
                                            'after_product_title' => __('After Product Title', 'layoutglut'),
                                            'before_price' => __('Before Price', 'layoutglut'),
                                        ),
                                        'default' => 'on_product_image',
                                        'dependency' => array('enable_badges', '==', true),
                                    ),
                                ),
                            ),

                             // Product Custom Fields Module
                            array(
                                'id' => 'custom_fields_integration',
                                'type' => 'fieldset',
                                'title' => __('Product Custom Fields Module', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_custom_fields',
                                        'type' => 'switcher',
                                        'title' => __('Enable Custom Fields', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'custom_fields_layout_id',
                                        'type' => 'select_custom_fields',
                                        'title' => __('Select Custom Fields Layout', 'layoutglut'),
                                        'placeholder' => __('Select a custom field', 'layoutglut'),
                                        'default' => '',
                                        'dependency' => array('enable_custom_fields', '==', true),
                                    ),
                                    array(
                                        'id' => 'custom_fields_position',
                                        'type' => 'select',
                                        'title' => __('Custom Fields Position', 'layoutglut'),
                                        'options' => array(
                                            'after_product_title' => __('After Product Title', 'layoutglut'),
                                            'before_price' => __('Before Price', 'layoutglut'),
                                            'after_description' => __('After Description', 'layoutglut'),
                                            'after_add_to_cart' => __('After Add to Cart', 'layoutglut'),
                                        ),
                                        'default' => 'after_description',
                                        'dependency' => array('enable_custom_fields', '==', true),
                                    ),
                                ),
                            ),

                            // Product Title
                            array(
                                'id' => 'product_title_settings',
                                'type' => 'fieldset',
                                'title' => __('Product Title', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'product_title_color',
                                        'type' => 'color',
                                        'title' => __('Title Color', 'layoutglut'),
                                        'default' => '#111827',
                                    ),
                                    array(
                                        'id' => 'product_title_font_size',
                                        'type' => 'slider',
                                        'title' => __('Title Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 20,
                                        'max' => 48,
                                        'step' => 2,
                                        'default' => 32,
                                    ),
                                    array(
                                        'id' => 'product_title_font_weight',
                                        'type' => 'select',
                                        'title' => __('Title Font Weight', 'layoutglut'),
                                        'options' => array(
                                            '400' => __('Normal', 'layoutglut'),
                                            '500' => __('Medium', 'layoutglut'),
                                            '600' => __('Semi Bold', 'layoutglut'),
                                            '700' => __('Bold', 'layoutglut'),
                                            '800' => __('Extra Bold', 'layoutglut'),
                                        ),
                                        'default' => '700',
                                    ),
                                ),
                            ),

                            // Rating Section
                            array(
                                'id' => 'rating_settings',
                                'type' => 'fieldset',
                                'title' => __('Rating Section', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'show_rating',
                                        'type' => 'switcher',
                                        'title' => __('Show Product Rating', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'star_color',
                                        'type' => 'color',
                                        'title' => __('Star Color', 'layoutglut'),
                                        'default' => '#fbbf24',
                                        'dependency' => array('show_rating', '==', true),
                                    ),
                                    array(
                                        'id' => 'rating_text_color',
                                        'type' => 'color',
                                        'title' => __('Rating Text Color', 'layoutglut'),
                                        'default' => '#6b7280',
                                        'dependency' => array('show_rating', '==', true),
                                    ),
                                    array(
                                        'id' => 'rating_font_size',
                                        'type' => 'slider',
                                        'title' => __('Rating Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 12,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 14,
                                        'dependency' => array('show_rating', '==', true),
                                    ),
                                ),
                            ),

                            // Price Section
                            array(
                                'id' => 'price_settings',
                                'type' => 'fieldset',
                                'title' => __('Price Display', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'current_price_color',
                                        'type' => 'color',
                                        'title' => __('Current Price Color', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'current_price_font_size',
                                        'type' => 'slider',
                                        'title' => __('Current Price Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 20,
                                        'max' => 40,
                                        'step' => 2,
                                        'default' => 28,
                                    ),
                                    array(
                                        'id' => 'price_background_color',
                                        'type' => 'color',
                                        'title' => __('Price Background Color', 'layoutglut'),
                                        'default' => 'transparent',
                                    ),
                                    array(
                                        'id' => 'original_price_color',
                                        'type' => 'color',
                                        'title' => __('Original Price Color', 'layoutglut'),
                                        'default' => '#9ca3af',
                                    ),
                                   
                                ),
                            ),

                            // Description Settings
                            array(
                                'id' => 'description_settings',
                                'type' => 'fieldset',
                                'title' => __('Product Description', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'show_description',
                                        'type' => 'switcher',
                                        'title' => __('Show Product Description', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'description_color',
                                        'type' => 'color',
                                        'title' => __('Description Text Color', 'layoutglut'),
                                        'default' => '#6b7280',
                                        'dependency' => array('show_description', '==', true),
                                    ),
                                    array(
                                        'id' => 'description_font_size',
                                        'type' => 'slider',
                                        'title' => __('Description Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 12,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 16,
                                        'dependency' => array('show_description', '==', true),
                                    ),
                                    array(
                                        'id' => 'description_line_height',
                                        'type' => 'slider',
                                        'title' => __('Description Line Height', 'layoutglut'),
                                        'unit' => '',
                                        'min' => 1.2,
                                        'max' => 2.0,
                                        'step' => 0.1,
                                        'default' => 1.6,
                                        'dependency' => array('show_description', '==', true),
                                    ),
                                ),
                            ),

                        ),
                    ),

                    // ==================== PRODUCT ATTRIBUTES SETTINGS ====================
                    array(
                        'title' => __('Product Attributes', 'layoutglut'),
                        'icon' => 'fas fa-cogs',
                        'fields' => array(

                            // Product Swatches Module
                            array(
                                'id' => 'swatches_integration',
                                'type' => 'fieldset',
                                'title' => __('Product Swatches Module', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_swatches',
                                        'type' => 'switcher',
                                        'title' => __('Enable Product Swatches', 'layoutglut'),
                                        'desc' => __('Replace default variation dropdowns with visual swatches', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'swatches_position',
                                        'type' => 'select',
                                        'title' => __('Swatches Position', 'layoutglut'),
                                        'options' => array(
                                            'replace_attributes' => __('Replace Default Attributes', 'layoutglut'),
                                            'after_attributes' => __('After Default Attributes', 'layoutglut'),
                                            'before_add_to_cart' => __('Before Add to Cart', 'layoutglut'),
                                        ),
                                        'default' => 'replace_attributes',
                                        'dependency' => array('enable_swatches', '==', true),
                                    ),
                                ),
                            ),
                        ),
                    ),

                    // ==================== PURCHASE SECTION SETTINGS ====================
                    array(
                        'title' => __('Purchase Section', 'layoutglut'),
                        'icon' => 'fas fa-shopping-cart',
                        'fields' => array(

                            // Quantity Selector
                            array(
                                'id' => 'quantity_selector_settings',
                                'type' => 'fieldset',
                                'title' => __('Quantity Selector', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'quantity_button_background',
                                        'type' => 'color',
                                        'title' => __('Quantity Button Background', 'layoutglut'),
                                        'default' => '#f3f4f6',
                                    ),
                                    array(
                                        'id' => 'quantity_button_text_color',
                                        'type' => 'color',
                                        'title' => __('Quantity Button Text Color', 'layoutglut'),
                                        'default' => '#374151',
                                    ),
                                    array(
                                        'id' => 'quantity_input_background',
                                        'type' => 'color',
                                        'title' => __('Quantity Input Background', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'quantity_input_border',
                                        'type' => 'color',
                                        'title' => __('Quantity Input Border', 'layoutglut'),
                                        'default' => '#d1d5db',
                                    ),
                                    array(
                                        'id' => 'quantity_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Quantity Control Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 15,
                                        'step' => 1,
                                        'default' => 6,
                                    ),
                                ),
                            ),

                            // Add to Cart Button
                            array(
                                'id' => 'add_to_cart_settings',
                                'type' => 'fieldset',
                                'title' => __('Add to Cart Button', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'cart_button_background',
                                        'type' => 'color',
                                        'title' => __('Button Background Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'cart_button_text_color',
                                        'type' => 'color',
                                        'title' => __('Button Text Color', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'cart_button_hover_background',
                                        'type' => 'color',
                                        'title' => __('Button Hover Background', 'layoutglut'),
                                        'default' => '#5a67d8',
                                    ),
                                    array(
                                        'id' => 'cart_button_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Button Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 8,
                                    ),
                                    array(
                                        'id' => 'cart_button_font_size',
                                        'type' => 'slider',
                                        'title' => __('Button Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 14,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 16,
                                    ),
                                    array(
                                        'id' => 'cart_button_font_weight',
                                        'type' => 'select',
                                        'title' => __('Button Font Weight', 'layoutglut'),
                                        'options' => array(
                                            '400' => __('Normal', 'layoutglut'),
                                            '500' => __('Medium', 'layoutglut'),
                                            '600' => __('Semi Bold', 'layoutglut'),
                                            '700' => __('Bold', 'layoutglut'),
                                        ),
                                        'default' => '600',
                                    ),
                                ),
                            ),

                            // Wishlist Module
                            array(
                                'id' => 'wishlist_integration',
                                'type' => 'fieldset',
                                'title' => __('Wishlist Module', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_wishlist',
                                        'type' => 'switcher',
                                        'title' => __('Enable Wishlist Button', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'wishlist_position',
                                        'type' => 'select',
                                        'title' => __('Wishlist Button Position', 'layoutglut'),
                                        'options' => array(
                                            'after_add_to_cart' => __('After Add to Cart Button', 'layoutglut'),
                                            'before_add_to_cart' => __('Before Add to Cart Button', 'layoutglut'),
                                            'after_product_title' => __('After Product Title', 'layoutglut'),
                                            'before_price' => __('Before Price', 'layoutglut'),
                                        ),
                                        'default' => 'after_add_to_cart',
                                        'dependency' => array('enable_wishlist', '==', true),
                                    ),
                                ),
                            ),

                            // Product Comparison Module
                            array(
                                'id' => 'comparison_integration',
                                'type' => 'fieldset',
                                'title' => __('Product Comparison Module', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'enable_comparison',
                                        'type' => 'switcher',
                                        'title' => __('Enable Product Comparison', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'comparison_layout_id',
                                        'type' => 'select_comparison_layouts',
                                        'title' => __('Select Comparison Layout', 'layoutglut'),
                                        'placeholder' => __('Select a comparison layout', 'layoutglut'),
                                        'default' => '',
                                        'dependency' => array('enable_comparison', '==', true),
                                    ),
                                    array(
                                        'id' => 'comparison_position',
                                        'type' => 'select',
                                        'title' => __('Comparison Button Position', 'layoutglut'),
                                        'options' => array(
                                            'after_add_to_cart' => __('After Add to Cart Button', 'layoutglut'),
                                            'with_wishlist' => __('Next to Wishlist Button', 'layoutglut'),
                                            'before_add_to_cart' => __('Before Add to Cart Button', 'layoutglut'),
                                        ),
                                        'default' => 'after_add_to_cart',
                                        'dependency' => array('enable_comparison', '==', true),
                                    ),
                                ),
                            ),
                        ),
                    ),

                    // ==================== FEATURES SECTION SETTINGS ====================
                    array(
                        'title' => __('Features Section', 'layoutglut'),
                        'icon' => 'fas fa-star',
                        'fields' => array(

                            // Features Layout
                            array(
                                'id' => 'features_layout_settings',
                                'type' => 'fieldset',
                                'title' => __('Features Section Layout', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'show_features_section',
                                        'type' => 'switcher',
                                        'title' => __('Show Features Section', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'features_section_title',
                                        'type' => 'text',
                                        'title' => __('Features Section Title', 'layoutglut'),
                                        'default' => __('Why Choose Us', 'layoutglut'),
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'show_features_section_title',
                                        'type' => 'switcher',
                                        'title' => __('Show Section Title', 'layoutglut'),
                                        'default' => false,
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_section_title_color',
                                        'type' => 'color',
                                        'title' => __('Section Title Color', 'layoutglut'),
                                        'default' => '#111827',
                                        'dependency' => array('show_features_section_title', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_background_color',
                                        'type' => 'color',
                                        'title' => __('Features Background Color', 'layoutglut'),
                                        'default' => '#f9fafb',
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Features Section Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 12,
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_grid_columns',
                                        'type' => 'select',
                                        'title' => __('Features Grid Columns', 'layoutglut'),
                                        'options' => array(
                                            '1' => __('1 Column', 'layoutglut'),
                                            '2' => __('2 Columns', 'layoutglut'),
                                            '3' => __('3 Columns', 'layoutglut'),
                                            '4' => __('4 Columns', 'layoutglut'),
                                            '5' => __('5 Columns', 'layoutglut'),
                                            '6' => __('6 Columns', 'layoutglut'),
                                        ),
                                        'default' => '4',
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_padding',
                                        'type' => 'slider',
                                        'title' => __('Features Section Padding', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 10,
                                        'max' => 60,
                                        'step' => 2,
                                        'default' => 24,
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                    array(
                                        'id' => 'features_gap',
                                        'type' => 'slider',
                                        'title' => __('Gap Between Features', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 10,
                                        'max' => 40,
                                        'step' => 2,
                                        'default' => 20,
                                        'dependency' => array('show_features_section', '==', true),
                                    ),
                                ),
                            ),

                            // Dynamic Features List
                            array(
                                'id' => 'features_list',
                                'type' => 'fieldset',
                                'title' => __('Features List', 'layoutglut'),
                                'dependency' => array('show_features_section', '==', true),
                                'fields' => array(
                                    array(
                                        'id' => 'product_features',
                                        'type' => 'repeater',
                                        'title' => __('Product Features', 'layoutglut'),
                                        'button_title' => __('Add New Feature', 'layoutglut'),
                                        'max' => 12,
                                        'fields' => array(
                                            array(
                                                'id' => 'feature_icon_type',
                                                'type' => 'select',
                                                'title' => __('Icon Type', 'layoutglut'),
                                                'options' => array(
                                                    'fontawesome' => __('Font Awesome Icon', 'layoutglut'),
                                                    'image' => __('Custom Image', 'layoutglut'),
                                                ),
                                                'default' => 'fontawesome',
                                            ),
                                            array(
                                                'id' => 'feature_fontawesome_icon',
                                                'type' => 'icon',
                                                'title' => __('Font Awesome Icon', 'layoutglut'),
                                                'default' => 'fas fa-star',
                                                'dependency' => array('feature_icon_type', '==', 'fontawesome'),
                                            ),
                                            array(
                                                'id' => 'feature_custom_image',
                                                'type' => 'media',
                                                'title' => __('Custom Icon Image', 'layoutglut'),
                                                'dependency' => array('feature_icon_type', '==', 'image'),
                                            ),
                                            array(
                                                'id' => 'feature_title',
                                                'type' => 'text',
                                                'title' => __('Feature Title', 'layoutglut'),
                                                'default' => __('Feature Title', 'layoutglut'),
                                            ),
                                            array(
                                                'id' => 'feature_description',
                                                'type' => 'textarea',
                                                'title' => __('Feature Description', 'layoutglut'),
                                                'default' => __('Feature description goes here...', 'layoutglut'),
                                                'rows' => 3,
                                            ),
                                            array(
                                                'id' => 'feature_link_enabled',
                                                'type' => 'switcher',
                                                'title' => __('Enable Feature Link', 'layoutglut'),
                                                'default' => false,
                                            ),
                                            array(
                                                'id' => 'feature_link_url',
                                                'type' => 'text',
                                                'title' => __('Feature Link URL', 'layoutglut'),
                                                'dependency' => array('feature_link_enabled', '==', true),
                                            ),
                                            array(
                                                'id' => 'feature_link_target',
                                                'type' => 'select',
                                                'title' => __('Link Target', 'layoutglut'),
                                                'options' => array(
                                                    '_self' => __('Same Window', 'layoutglut'),
                                                    '_blank' => __('New Window', 'layoutglut'),
                                                ),
                                                'default' => '_self',
                                                'dependency' => array('feature_link_enabled', '==', true),
                                            ),
                                        ),
                                        'default' => array(
                                            array(
                                                'feature_icon_type' => 'fontawesome',
                                                'feature_fontawesome_icon' => 'fas fa-shipping-fast',
                                                'feature_title' => __('Free Shipping', 'layoutglut'),
                                                'feature_description' => __('Free shipping on orders over $50', 'layoutglut'),
                                                'feature_link_enabled' => false,
                                            ),
                                            array(
                                                'feature_icon_type' => 'fontawesome',
                                                'feature_fontawesome_icon' => 'fas fa-undo',
                                                'feature_title' => __('Easy Returns', 'layoutglut'),
                                                'feature_description' => __('30-day hassle-free returns', 'layoutglut'),
                                                'feature_link_enabled' => false,
                                            ),
                                            array(
                                                'feature_icon_type' => 'fontawesome',
                                                'feature_fontawesome_icon' => 'fas fa-shield-alt',
                                                'feature_title' => __('Secure Payment', 'layoutglut'),
                                                'feature_description' => __('100% secure payment processing', 'layoutglut'),
                                                'feature_link_enabled' => false,
                                            ),
                                            array(
                                                'feature_icon_type' => 'fontawesome',
                                                'feature_fontawesome_icon' => 'fas fa-headset',
                                                'feature_title' => __('24/7 Support', 'layoutglut'),
                                                'feature_description' => __('Round-the-clock customer support', 'layoutglut'),
                                                'feature_link_enabled' => false,
                                            ),
                                        ),
                                    ),
                                ),
                            ),

                            // Feature Items Styling
                            array(
                                'id' => 'feature_items_styling',
                                'type' => 'fieldset',
                                'title' => __('Feature Items Styling', 'layoutglut'),
                                'dependency' => array('show_features_section', '==', true),
                                'fields' => array(
                                    array(
                                        'id' => 'feature_item_alignment',
                                        'type' => 'select',
                                        'title' => __('Feature Item Alignment', 'layoutglut'),
                                        'options' => array(
                                            'left' => __('Left Aligned', 'layoutglut'),
                                            'center' => __('Center Aligned', 'layoutglut'),
                                            'right' => __('Right Aligned', 'layoutglut'),
                                        ),
                                        'default' => 'center',
                                    ),
                                    array(
                                        'id' => 'feature_icon_size',
                                        'type' => 'slider',
                                        'title' => __('Feature Icon Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 20,
                                        'max' => 80,
                                        'step' => 2,
                                        'default' => 32,
                                    ),
                                    array(
                                        'id' => 'feature_icon_color',
                                        'type' => 'color',
                                        'title' => __('Feature Icon Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'feature_icon_background',
                                        'type' => 'color',
                                        'title' => __('Feature Icon Background', 'layoutglut'),
                                        'default' => 'transparent',
                                    ),
                                    array(
                                        'id' => 'feature_icon_padding',
                                        'type' => 'slider',
                                        'title' => __('Feature Icon Padding', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 30,
                                        'step' => 2,
                                        'default' => 8,
                                    ),
                                    array(
                                        'id' => 'feature_icon_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Feature Icon Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 50,
                                        'step' => 1,
                                        'default' => 8,
                                    ),
                                    array(
                                        'id' => 'feature_icon_display_mode',
                                        'type' => 'select',
                                        'title' => __('Icon Display Mode', 'layoutglut'),
                                        'options' => array(
                                            'icon_only' => __('Icon Only', 'layoutglut'),
                                            'icon_with_background' => __('Icon with Background', 'layoutglut'),
                                            'icon_circle' => __('Icon in Circle', 'layoutglut'),
                                        ),
                                        'default' => 'icon_with_background',
                                    ),
                                    array(
                                        'id' => 'feature_icon_width',
                                        'type' => 'slider',
                                        'title' => __('Icon Container Width', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 32,
                                        'max' => 80,
                                        'step' => 2,
                                        'default' => 48,
                                    ),
                                    array(
                                        'id' => 'feature_icon_height',
                                        'type' => 'slider',
                                        'title' => __('Icon Container Height', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 32,
                                        'max' => 80,
                                        'step' => 2,
                                        'default' => 48,
                                    ),
                                    array(
                                        'id' => 'feature_title_color',
                                        'type' => 'color',
                                        'title' => __('Feature Title Color', 'layoutglut'),
                                        'default' => '#111827',
                                    ),
                                    array(
                                        'id' => 'feature_title_font_size',
                                        'type' => 'slider',
                                        'title' => __('Feature Title Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 12,
                                        'max' => 24,
                                        'step' => 1,
                                        'default' => 16,
                                    ),
                                    array(
                                        'id' => 'feature_title_font_weight',
                                        'type' => 'select',
                                        'title' => __('Feature Title Font Weight', 'layoutglut'),
                                        'options' => array(
                                            '400' => __('Normal', 'layoutglut'),
                                            '500' => __('Medium', 'layoutglut'),
                                            '600' => __('Semi Bold', 'layoutglut'),
                                            '700' => __('Bold', 'layoutglut'),
                                        ),
                                        'default' => '600',
                                    ),
                                    array(
                                        'id' => 'feature_title_margin_top',
                                        'type' => 'slider',
                                        'title' => __('Title Top Margin', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 30,
                                        'step' => 1,
                                        'default' => 12,
                                    ),
                                    array(
                                        'id' => 'feature_description_color',
                                        'type' => 'color',
                                        'title' => __('Feature Description Color', 'layoutglut'),
                                        'default' => '#6b7280',
                                    ),
                                    array(
                                        'id' => 'feature_description_font_size',
                                        'type' => 'slider',
                                        'title' => __('Feature Description Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 10,
                                        'max' => 18,
                                        'step' => 1,
                                        'default' => 14,
                                    ),
                                    array(
                                        'id' => 'feature_description_line_height',
                                        'type' => 'slider',
                                        'title' => __('Description Line Height', 'layoutglut'),
                                        'unit' => '',
                                        'min' => 1.2,
                                        'max' => 2.0,
                                        'step' => 0.1,
                                        'default' => 1.5,
                                    ),
                                    array(
                                        'id' => 'feature_description_margin_top',
                                        'type' => 'slider',
                                        'title' => __('Description Top Margin', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 6,
                                    ),
                                ),
                            ),

                            // Feature Link Styling
                            array(
                                'id' => 'feature_link_styling',
                                'type' => 'fieldset',
                                'title' => __('Feature Link Styling', 'layoutglut'),
                                'dependency' => array('show_features_section', '==', true),
                                'fields' => array(
                                    array(
                                        'id' => 'feature_link_color',
                                        'type' => 'color',
                                        'title' => __('Feature Link Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'feature_link_hover_color',
                                        'type' => 'color',
                                        'title' => __('Feature Link Hover Color', 'layoutglut'),
                                        'default' => '#5a67d8',
                                    ),
                                    array(
                                        'id' => 'feature_link_decoration',
                                        'type' => 'select',
                                        'title' => __('Feature Link Decoration', 'layoutglut'),
                                        'options' => array(
                                            'none' => __('None', 'layoutglut'),
                                            'underline' => __('Underline', 'layoutglut'),
                                        ),
                                        'default' => 'none',
                                    ),
                                ),
                            ),
                        ),
                    ),

                    // ==================== PRODUCT TABS SETTINGS ====================
                    array(
                        'title' => __('Product Tabs', 'layoutglut'),
                        'icon' => 'fas fa-clone',
                        'fields' => array(
                            array(
                                'id' => 'product_tabs_list',
                                'type' => 'repeater',
                                'title' => __('Product Tabs', 'layoutglut'),
                                'button_title' => __('Add New Tab', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'tab_icon',
                                        'type' => 'icon',
                                        'title' => __('Tab Icon', 'layoutglut'),
                                        'default' => 'fas fa-info-circle',
                                    ),
                                    array(
                                        'id' => 'tab_title',
                                        'type' => 'text',
                                        'title' => __('Tab Title', 'layoutglut'),
                                        'default' => __('Custom Tab', 'layoutglut'),
                                    ),
                                    array(
                                        'id' => 'tab_content',
                                        'type' => 'wp_editor',
                                        'title' => __('Tab Content', 'layoutglut'),
                                        'default' => __('Your tab content goes here...', 'layoutglut'),
                                    ),
                                ),
                                'default' => array(
                                    array(
                                        'tab_icon' => 'fas fa-shipping-fast',
                                        'tab_title' => __('Shipping Info', 'layoutglut'),
                                        'tab_content' => __('Free shipping on all orders over $50. Delivery within 3-5 business days.', 'layoutglut'),
                                    ),
                                    array(
                                        'tab_icon' => 'fas fa-undo',
                                        'tab_title' => __('Returns', 'layoutglut'),
                                        'tab_content' => __('30-day hassle-free returns on all products.', 'layoutglut'),
                                    ),
                                ),
                            ),

                            // Tab Icon Styling
                            array(
                                'id' => 'tab_icon_styling',
                                'type' => 'fieldset',
                                'title' => __('Tab Icon Styling', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'tab_icon_size',
                                        'type' => 'slider',
                                        'title' => __('Tab Icon Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 12,
                                        'max' => 24,
                                        'step' => 1,
                                        'default' => 16,
                                    ),
                                    array(
                                        'id' => 'tab_icon_color',
                                        'type' => 'color',
                                        'title' => __('Tab Icon Color', 'layoutglut'),
                                        'default' => '#6b7280',
                                    ),
                                    array(
                                        'id' => 'tab_icon_hover_color',
                                        'type' => 'color',
                                        'title' => __('Tab Icon Hover Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'tab_icon_active_color',
                                        'type' => 'color',
                                        'title' => __('Tab Icon Active Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                ),
                            ),

                            // Tab Title Styling
                            array(
                                'id' => 'tab_title_styling',
                                'type' => 'fieldset',
                                'title' => __('Tab Title Styling', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'tab_title_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Color', 'layoutglut'),
                                        'default' => '#374151',
                                    ),
                                    array(
                                        'id' => 'tab_title_hover_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Hover Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'tab_title_active_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Active Color', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'tab_title_background_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Background Color', 'layoutglut'),
                                        'default' => '#f3f4f6',
                                    ),
                                    array(
                                        'id' => 'tab_title_hover_background_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Hover Background Color', 'layoutglut'),
                                        'default' => '#e5e7eb',
                                    ),
                                    array(
                                        'id' => 'tab_title_active_background_color',
                                        'type' => 'color',
                                        'title' => __('Tab Title Active Background Color', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'tab_title_font_size',
                                        'type' => 'slider',
                                        'title' => __('Tab Title Font Size', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 12,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 15,
                                    ),
                                    array(
                                        'id' => 'tab_title_font_weight',
                                        'type' => 'select',
                                        'title' => __('Tab Title Font Weight', 'layoutglut'),
                                        'options' => array(
                                            '400' => __('Normal', 'layoutglut'),
                                            '500' => __('Medium', 'layoutglut'),
                                            '600' => __('Semi Bold', 'layoutglut'),
                                            '700' => __('Bold', 'layoutglut'),
                                        ),
                                        'default' => '500',
                                    ),
                                ),
                            ),
                        ),
                    ),

                    // ==================== RELATED PRODUCTS SETTINGS ====================
                    array(
                        'title' => __('Related Products', 'layoutglut'),
                        'icon' => 'fas fa-th-large',
                        'fields' => array(

                            // Related Products Layout
                            array(
                                'id' => 'related_products_layout',
                                'type' => 'fieldset',
                                'title' => __('Related Products Section', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'show_related_products',
                                        'type' => 'switcher',
                                        'title' => __('Show Related Products', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'related_section_title',
                                        'type' => 'text',
                                        'title' => __('Section Title', 'layoutglut'),
                                        'default' => __('You Might Also Like', 'layoutglut'),
                                        'dependency' => array('show_related_products', '==', true),
                                    ),
                                    array(
                                        'id' => 'related_section_title_color',
                                        'type' => 'color',
                                        'title' => __('Section Title Color', 'layoutglut'),
                                        'default' => '#111827',
                                        'dependency' => array('show_related_products', '==', true),
                                    ),
                                    array(
                                        'id' => 'related_products_per_row',
                                        'type' => 'select',
                                        'title' => __('Products Per Row', 'layoutglut'),
                                        'options' => array(
                                            '2' => __('2 Products', 'layoutglut'),
                                            '3' => __('3 Products', 'layoutglut'),
                                            '4' => __('4 Products', 'layoutglut'),
                                        ),
                                        'default' => '4',
                                        'dependency' => array('show_related_products', '==', true),
                                    ),
                                ),
                            ),

                            // Product Cards
                            array(
                                'id' => 'related_product_cards',
                                'type' => 'fieldset',
                                'title' => __('Product Cards', 'layoutglut'),
                                'fields' => array(
                                    array(
                                        'id' => 'product_card_background',
                                        'type' => 'color',
                                        'title' => __('Product Card Background', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'product_card_border_color',
                                        'type' => 'color',
                                        'title' => __('Product Card Border Color', 'layoutglut'),
                                        'default' => '#e5e7eb',
                                    ),
                                    array(
                                        'id' => 'product_card_border_radius',
                                        'type' => 'slider',
                                        'title' => __('Product Card Border Radius', 'layoutglut'),
                                        'unit' => 'px',
                                        'min' => 0,
                                        'max' => 20,
                                        'step' => 1,
                                        'default' => 8,
                                    ),
                                    array(
                                        'id' => 'product_card_hover_shadow',
                                        'type' => 'switcher',
                                        'title' => __('Enable Card Hover Shadow', 'layoutglut'),
                                        'default' => true,
                                    ),
                                    array(
                                        'id' => 'quick_add_button_background',
                                        'type' => 'color',
                                        'title' => __('Quick Add Button Background', 'layoutglut'),
                                        'default' => '#667eea',
                                    ),
                                    array(
                                        'id' => 'quick_add_button_text_color',
                                        'type' => 'color',
                                        'title' => __('Quick Add Button Text Color', 'layoutglut'),
                                        'default' => '#ffffff',
                                    ),
                                    array(
                                        'id' => 'quick_add_button_hover_background',
                                        'type' => 'color',
                                        'title' => __('Quick Add Button Hover Background', 'layoutglut'),
                                        'default' => '#5a67d8',
                                    ),
                                ),
                            ),
                        ),
                    ),
                ),
            ),
        );



// Create the section with all fields
AGLAYOUTGLUT::createSection(
    $layoutglut_productpage_styling,
    array(
        'fields' => $layoutglut_all_fields1
    )
);
?>