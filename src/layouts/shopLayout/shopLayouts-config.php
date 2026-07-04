<?php

if ( ! defined( 'ABSPATH' ) ) {
	die;
}

AGLAYOUTGLUT::createMetabox(
	'shopg_live_preview',
	array(
		'title' => __( 'Live Preview', 'layoutglut' ),
		'post_type' => 'layoutglut_layouts',
		'context' => 'normal',
	)
);
AGLAYOUTGLUT::createSection(
	'shopg_live_preview',
	array(
		'fields' => array(
			array(
				'type' => 'preview',
			),
		),
	)
);

$layoutglut_options_settings = "shopg_options_settings";

AGLAYOUTGLUT::createMetabox(
	$layoutglut_options_settings,
	array(
		'title' => esc_html__( 'Layout Settings', 'layoutglut' ),
		'post_type' => 'layoutglut_layouts',
		'context' => 'side',

	)
);

AGLAYOUTGLUT::createSection(
	$layoutglut_options_settings,
	array(
		'fields' => array(

			array(
				'id' => 'shopg_settings_options',
				'type' => 'tabbed',
				'tabs' => array(
					array(
						'id' => 'shopg_settings_content',
						'class' => 'shopg_settings_content',
						'title' => esc_html__( 'Content', 'layoutglut' ),
						'icon' => 'fa fa-up-down-left-right',
						'fields' => array(
							array(
								'id' => 'shopg_settings_accordion',
								'type' => 'accordion',
								'accordions' => array(
									array(
										'id' => 'shopg_settings_accordion_filter_shop_page',
										'title' => esc_html__( 'Filter Products', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'shopg-layouts-include-products',
												'type' => 'select',
												'title' => esc_html__( 'Include Products', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Product', 'layoutglut' ),
												'options' => 'post',
												'query_args' => array(
													'post_type' => 'product',
												),
											),
											array(
												'id' => 'shopg-layouts-exclude-products',
												'type' => 'select',
												'title' => esc_html__( 'Exclude Products', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Product', 'layoutglut' ),
												'options' => 'post',
												'query_args' => array(
													'post_type' => 'product',
												),
											),
											array(
												'id' => 'shopg-layouts-include-categories',
												'type' => 'select',
												'title' => esc_html__( 'Include Categories', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Category', 'layoutglut' ),
												'options' => 'categories',
												'query_args' => array(
													'taxonomy' => 'product_cat',
												),
											),
											array(
												'id' => 'shopg-layouts-exclude-categories',
												'type' => 'select',
												'title' => esc_html__( 'Exclude Categories', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Category', 'layoutglut' ),
												'options' => 'categories',
												'query_args' => array(
													'taxonomy' => 'product_cat',
												),
											),
											array(
												'id' => 'shopg-layouts-include-tags',
												'type' => 'select',
												'title' => esc_html__( 'Include Tags', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Tag', 'layoutglut' ),
												'options' => 'tags',
												'query_args' => array(
													'taxonomy' => 'product_tag',
												),
											),
											array(
												'id' => 'shopg-layouts-exclude-tags',
												'type' => 'select',
												'title' => esc_html__( 'Exclude Tags', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Tag', 'layoutglut' ),
												'options' => 'tags',
												'query_args' => array(
													'taxonomy' => 'product_tag',
												),
											),
											array(
												'id' => 'shopg-layouts-product-type',
												'type' => 'select',
												'title' => esc_html__( 'Product Type', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'placeholder' => esc_html__( 'Choose Type', 'layoutglut' ),
												'options' => 'categories',
												'query_args' => array(
													'taxonomy' => 'product_type',
												),
											),

											array(
												'id' => 'shopg-layouts-product-options',
												'type' => 'select',
												'title' => esc_html__( 'Product Options', 'layoutglut' ),
												'options' => array(
													'all-products' => esc_html__( 'All Products', 'layoutglut' ),
													'best-selling' => esc_html__( 'Best Selling Products', 'layoutglut' ),
													'recent-products' => esc_html__( 'Recent Products', 'layoutglut' ),
													'featured-products' => esc_html__( 'Featured Products', 'layoutglut' ),
													'rated-products' => esc_html__( 'Top Rated Products', 'layoutglut' ),
													'sale-products' => esc_html__( 'Sale Products', 'layoutglut' ),
													'in-stock' => esc_html__( 'In Stock Products', 'layoutglut' ),
													'out-of-stock' => esc_html__( 'Out Of Products', 'layoutglut' ),
												),
												'default' => 'all-products',
											),

											array(
												'id' => 'shopg-layouts-product-sorting',
												'type' => 'select',
												'title' => esc_html__( 'Sort Products', 'layoutglut' ),
												'options' => array(
													'title' => esc_html__( 'Product Title', 'layoutglut' ),
													'name' => esc_html__( 'Product Name (Slug)', 'layoutglut' ),
													'ID' => esc_html__( 'Product ID', 'layoutglut' ),
													'author' => esc_html__( 'Product Author', 'layoutglut' ),
													'sku' => esc_html__( 'Product SKU', 'layoutglut' ),
													'sales' => esc_html__( 'Product Sales', 'layoutglut' ),
													'price_low_to_high' => esc_html__( 'Product Price (Low to High)', 'layoutglut' ),
													'price_high_to_low' => esc_html__( 'Product Price (High to Low)', 'layoutglut' ),
													'date' => esc_html__( 'Product Date', 'layoutglut' ),
													'modified' => esc_html__( 'Product Last Modify', 'layoutglut' ),
													'ratings' => esc_html__( 'Product Ratings', 'layoutglut' ),
													'featured' => esc_html__( 'Featured Product', 'layoutglut' ),
													'stock_quantity' => esc_html__( 'Product Stock Quantity', 'layoutglut' ),
													'reviews_count' => esc_html__( 'Product Reviews Count', 'layoutglut' ),
													'random' => esc_html__( 'Random Order', 'layoutglut' ),
												),
												'default' => 'title',
											),

											array(
												'id' => 'shopg-layouts-product-order',
												'type' => 'select',
												'title' => esc_html__( 'Sort Order', 'layoutglut' ),
												'options' => array(
													'ASC' => esc_html__( 'Ascending', 'layoutglut' ),
													'DESC' => esc_html__( 'Descending', 'layoutglut' ),
												),
												'default' => 'ASC',
											),
										),
									),

									array(
										'id' => 'shopg_settings_cart_settings_shop_page',
										'title' => esc_html__( 'Cart Settings', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(
											array(
												'id' => 'show-add-to-cart',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Add To Cart', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),

											array(
												'id' => 'show-add-to-cart-text',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Add To Cart Text', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
												'dependency' => array( 'show-add-to-cart', '==', 'true' ),
											),

											array(
												'id' => 'shopg-change-cart-text',
												'type' => 'text',
												'title' => esc_html__( 'Cart Text', 'layoutglut' ),
												'default' => esc_html__( 'Add To Cart', 'layoutglut' ),
												'dependency' => array( 'show-add-to-cart|show-add-to-cart-text', '==|==', 'true|true' ),
											),

											array(
												'id' => 'shopg-change-cart-icon',
												'type' => 'icon',
												'title' => esc_html__( 'Cart Icon', 'layoutglut' ),
												'default' => 'fa fa-shopping-cart',
												'dependency' => array( 'show-add-to-cart', '==', 'true' ),
											),
											array(
												'id' => 'shopg-change-added-cart-icon',
												'type' => 'icon',
												'title' => esc_html__( 'Added Cart Icon', 'layoutglut' ),
												'default' => 'fa fa-shopping-cart',
												'dependency' => array( 'show-add-to-cart', '==', 'true' ),
											),
										),
									),
									array(
										'id' => 'shopg_settings_wishlist_settings_shop_page',
										'title' => esc_html__( 'Wishlist Module', 'layoutglut' ),
										'icon' => 'fa fa-heart',
										'fields' => array(
											array(
												'id' => 'enable_wishlist',
												'type' => 'switcher',
												'title' => esc_html__( 'Enable Wishlist Button', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
												'subtitle' => esc_html__( 'Add/remove functionality linked to main Wishlist module.', 'layoutglut' ),
											),
											array(
												'type' => 'subheading',
												'content' => esc_html__( 'Wishlist Icons', 'layoutglut' ),
												'dependency' => array( 'enable_wishlist', '==', 'true' ),
											),
											array(
												'id' => 'wishlist_add_icon',
												'type' => 'icon',
												'title' => esc_html__( 'Add Icon', 'layoutglut' ),
												'subtitle' => esc_html__( 'Icon shown when product is NOT in wishlist', 'layoutglut' ),
												'default' => 'fa-regular fa-heart',
												'dependency' => array( 'enable_wishlist', '==', 'true' ),
											),
											array(
												'id' => 'wishlist_added_icon',
												'type' => 'icon',
												'title' => esc_html__( 'Remove Icon', 'layoutglut' ),
												'subtitle' => esc_html__( 'Icon shown when product IS in wishlist (added state)', 'layoutglut' ),
												'default' => 'fa-solid fa-heart',
												'dependency' => array( 'enable_wishlist', '==', 'true' ),
											),
											array(
												'id' => 'wishlist_icon_color',
												'type' => 'color',
												'title' => esc_html__( 'Wishlist Icon Color', 'layoutglut' ),
												'dependency' => array( 'enable_wishlist', '==', 'true' ),
											),
											array(
												'id' => 'wishlist_bg_color',
												'type' => 'color',
												'title' => esc_html__( 'Wishlist Background Color', 'layoutglut' ),
												'dependency' => array( 'enable_wishlist', '==', 'true' ),
											),
										),
									),
									array(
										'id' => 'shopg_settings_compare_settings_shop_page',
										'title' => esc_html__( 'Product Comparison Module', 'layoutglut' ),
										'icon' => 'fa fa-exchange-alt',
										'fields' => array(
											array(
												'id' => 'enable_comparison',
												'type' => 'switcher',
												'title' => esc_html__( 'Enable Comparison Button', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
												'subtitle' => esc_html__( 'Add/remove functionality linked to main Comparison module. Selected layout will be displayed when user clicks comparison.', 'layoutglut' ),
											),
											array(
												'id' => 'comparison_layout_id',
												'type' => 'select_comparison_layouts',
												'title' => esc_html__( 'Select Comparison Layout', 'layoutglut' ),
												'placeholder' => esc_html__( 'Select a comparison layout', 'layoutglut' ),
												'chosen' => true,
												'dependency' => array( 'enable_comparison', '==', 'true' ),
											),
											array(
												'id' => 'comparison_icon',
												'type' => 'icon',
												'title' => esc_html__( 'Comparison Icon', 'layoutglut' ),
												'subtitle' => esc_html__( 'Icon shown when product is NOT in comparison', 'layoutglut' ),
												'default' => 'fa fa-refresh',
												'dependency' => array( 'enable_comparison', '==', 'true' ),
											),
											array(
												'id' => 'comparison_added_icon',
												'type' => 'icon',
												'title' => esc_html__( 'Added to Comparison Icon', 'layoutglut' ),
												'subtitle' => esc_html__( 'Icon shown when product IS in comparison', 'layoutglut' ),
												'default' => 'fa fa-check-circle',
												'dependency' => array( 'enable_comparison', '==', 'true' ),
											),
											array(
												'id' => 'comparison_icon_color',
												'type' => 'color',
												'title' => esc_html__( 'Comparison Icon Color', 'layoutglut' ),
												'dependency' => array( 'enable_comparison', '==', 'true' ),
											),
											array(
												'id' => 'comparison_bg_color',
												'type' => 'color',
												'title' => esc_html__( 'Comparison Background Color', 'layoutglut' ),
												'dependency' => array( 'enable_comparison', '==', 'true' ),
											),
										),
									),
									array(
										'id' => 'shopg_settings_quickview_settings_shop_page',
										'title' => esc_html__( 'Quick View Module', 'layoutglut' ),
										'icon' => 'fa fa-eye',
										'fields' => array(
											array(
												'id' => 'enable_quickview',
												'type' => 'switcher',
												'title' => esc_html__( 'Enable Quick View Button', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
												'subtitle' => esc_html__( 'Select quick view layout below. Popup will use chosen layout.', 'layoutglut' ),
											),
											array(
												'id' => 'quickview_layout_id',
												'type' => 'select_quickview_layouts',
												'title' => esc_html__( 'Select Quick View Layout', 'layoutglut' ),
												'placeholder' => esc_html__( 'Select a quick view layout', 'layoutglut' ),
												'chosen' => true,
												'dependency' => array( 'enable_quickview', '==', 'true' ),
											),
											array(
												'id' => 'quickview_icon',
												'type' => 'icon',
												'title' => esc_html__( 'Quick View Icon', 'layoutglut' ),
												'default' => 'fa-regular fa-eye',
												'dependency' => array( 'enable_quickview', '==', 'true' ),
											),
											array(
												'id' => 'quickview_icon_color',
												'type' => 'color',
												'title' => esc_html__( 'Quick View Icon Color', 'layoutglut' ),
												'dependency' => array( 'enable_quickview', '==', 'true' ),
											),
											array(
												'id' => 'quickview_bg_color',
												'type' => 'color',
												'title' => esc_html__( 'Quick View Background Color', 'layoutglut' ),
												'dependency' => array( 'enable_quickview', '==', 'true' ),
											),
										),
									),
									array(
										'id' => 'shopg_settings_badges_shop_page',
										'title' => esc_html__( 'Product Badges Module', 'layoutglut' ),
										'icon' => 'fa fa-certificate',
										'fields' => array(
											array(
												'id' => 'enable_badges',
												'type' => 'switcher',
												'title' => esc_html__( 'Enable Product Badges', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
												'subtitle' => esc_html__( 'Select badge layout from Badge modules.', 'layoutglut' ),
											),
											array(
												'id' => 'badge_layout_id',
												'type' => 'select_badge_layouts',
												'title' => esc_html__( 'Select Badge Layout', 'layoutglut' ),
												'placeholder' => esc_html__( 'Select a badge layout', 'layoutglut' ),
												'chosen' => true,
												'dependency' => array( 'enable_badges', '==', 'true' ),
											),
										),
									),
									array(
										'id' => 'shopg_settings_accordion_hide_show',
										'title' => esc_html__( 'Hide & Show', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(
											array(
												'id' => 'shopg-show-title',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Title', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),
											array(
												'id' => 'shopg-show-price',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Price', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),
											array(
												'id' => 'shopg-show-image',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Image', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),

											array(
												'id' => 'shopg-show-category',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Category', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),

											array(
												'id' => 'shopg-show-review',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Review', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),

											array(
												'id' => 'shopg-show-badge',
												'type' => 'switcher',
												'title' => esc_html__( 'Show Badge', 'layoutglut' ),
												'text_on' => esc_html__( 'Yes', 'layoutglut' ),
												'text_off' => esc_html__( 'No', 'layoutglut' ),
												'default' => true,
											),
										),
									),

								),
							),
						),
					),
					array(
						'id' => 'shopg_settings_style',
						'class' => 'shopg_settings_style',
						'title' => esc_html__( 'Style', 'layoutglut' ),
						'icon' => 'fa fa-palette',
						'fields' => array(
							array(
								'id' => 'shopg_style_settings_accordion',
								'type' => 'accordion',
								'accordions' => array(
									array(
										'id' => 'shopg_style_shop_body_settings',
										'title' => esc_html__( 'Shop Body', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'shopg-column-grid',
												'type' => 'select',
												'active_device' => true,
												'title' => __( 'Column Grid', 'layoutglut' ),
												'placeholder' => __( 'Select an option', 'layoutglut' ),
												'options' => array(
													'col-1' => __( 'Column 1', 'layoutglut' ),
													'col-2' => __( 'Column 2', 'layoutglut' ),
													'col-3' => __( 'Column 3', 'layoutglut' ),
													'col-4' => __( 'Column 4', 'layoutglut' ),
													'col-5' => __( 'Column 5', 'layoutglut' ),
													'col-6' => __( 'Column 6', 'layoutglut' ),
													'col-7' => __( 'Column 7', 'layoutglut' ),
													'col-8' => __( 'Column 8', 'layoutglut' ),
													'col-9' => __( 'Column 9', 'layoutglut' ),
													'col-10' => __( 'Column 10', 'layoutglut' ),
													'col-11' => __( 'Column 11', 'layoutglut' ),
													'col-12' => __( 'Column 12', 'layoutglut' ),
												),
												'default' => 'col-3',
											),

											array(
												'id' => 'shopg-column-gap',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Column Distance', 'layoutglut' ),
												'min' => 0,
												'max' => 500,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 10,
											),

											array(
												'id' => 'shopg-row-gap',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Row Distance', 'layoutglut' ),
												'min' => 0,
												'max' => 500,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
											),

											array(
												'id' => 'shopbody-margin',
												'type' => 'space',
												'title' => __( 'Shop Margin', 'layoutglut' ),
												'active_device' => true,
											),

											array(
												'id' => 'shopbody-padding',
												'type' => 'space',
												'title' => __( 'Shop Padding', 'layoutglut' ),
												'active_device' => true,
											),

											array(
												'id' => 'shopbody-typography',
												'type' => 'typography',
												'title' => __( 'Shop Typography', 'layoutglut' ),
												'text_transform' => true,
												'font_size' => false,
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'line_height' => false,
												'letter_spacing' => false,
												'word_spacing' => false,
												'text_align' => false,
												'color' => false,
												'hover_color' => false,
												'active_color' => false,
												'preview' => false,
											),

											array(
												'id' => 'shopbody-normal-background',
												'type' => 'color',
												'title' => __( 'Normal Background Color', 'layoutglut' ),
											),

											array(
												'id' => 'shopbody-hover-background',
												'type' => 'color',
												'title' => __( 'Hover Background Color', 'layoutglut' ),
											),

											array(
												'id' => 'shopbody-border',
												'type' => 'border',
												'title' => __( 'Shop Border', 'layoutglut' ),
											),

										),
									),
									array(
										'id' => 'shopg_settings_product_spacing',
										'title' => esc_html__( 'Product Body', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'product-margin',
												'type' => 'space',
												'title' => __( 'Product Margin', 'layoutglut' ),
												'active_device' => true,
											),

											array(
												'id' => 'product-padding',
												'type' => 'space',
												'title' => __( 'Product Padding', 'layoutglut' ),
												'active_device' => true,
											),

											array(
												'id' => 'product-normal-background',
												'type' => 'color',
												'title' => __( 'Product Background Color', 'layoutglut' ),
											),

											array(
												'id' => 'product-hover-background',
												'type' => 'color',
												'title' => __( 'Product Hover Background Color', 'layoutglut' ),
											),

											array(
												'id' => 'product-border',
												'type' => 'border',
												'title' => __( 'Product Border', 'layoutglut' ),
												'default' => array(
													'top' => '1',
													'right' => '1',
													'bottom' => '1',
													'left' => '1',
													'style' => 'solid',
													'color' => '#ddd',
													'unit' => 'px',
												),
											),

											array(
												'id' => 'product-radius',
												'type' => 'space',
												'title' => __( 'Border Radius', 'layoutglut' ),
												'active_device' => true,
											),

										),
									),
									array(
										'id' => 'shopg_settings_product_content',
										'title' => esc_html__( 'Product Content', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'product-caption-background',
												'type' => 'color',
												'title' => __( 'Product Caption Background', 'layoutglut' ),
											),

											array(
												'id' => 'product-caption-hover-background',
												'type' => 'color',
												'title' => __( 'Product Caption Hover Background', 'layoutglut' ),
											),

											array(
												'id' => 'product-content-options',
												'type' => 'button_set',
												'title' => __( 'Choose The Option', 'layoutglut' ),
												'options' => array(
													'product-title' => __( 'Product Title', 'layoutglut' ),
													'product-category' => __( 'Product Category', 'layoutglut' ),
													'product-price' => __( 'Product Price', 'layoutglut' ),
													'product-review' => __( 'Product Review', 'layoutglut' ),
												),
												'default' => 'product-title',
											),

											array(
												'id' => 'product-title',
												'type' => 'typography',
												'title' => __( 'Product Title', 'layoutglut' ),
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'text_align' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-content-options', '==', 'product-title' ),
												'default' => array(
													'color' => '#000',
													'font-size' => '15',
													'line-height' => '3',
													'letter-spacing' => '0',
												),
											),
											array(
												'id' => 'product-category',
												'type' => 'typography',
												'title' => __( 'Product Category', 'layoutglut' ),
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'text_align' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-content-options', '==', 'product-category' ),
												'default' => array(
													'color' => '#000',
													'font-size' => '15',
													'line-height' => '20',
													'letter-spacing' => '0',
												),
											),
											array(
												'id' => 'product-price',
												'type' => 'typography',
												'title' => __( 'Product Price', 'layoutglut' ),
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'text_align' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-content-options', '==', 'product-price' ),
												'default' => array(
													'color' => '#000',
													'font-size' => '15',
													'line-height' => '3',
													'letter-spacing' => '0',
												),
											),

											array(
												'id' => 'product-old-color',
												'type' => 'color',
												'title' => __( 'Price Old Color', 'layoutglut' ),
												'dependency' => array( 'product-content-options', '==', 'product-price' ),
											),

											array(
												'id' => 'product-old-hover-color',
												'type' => 'color',
												'title' => __( 'Price Old Hover Color', 'layoutglut' ),
												'dependency' => array( 'product-content-options', '==', 'product-price' ),
											),

											array(
												'id' => 'product-review-color',
												'type' => 'color',
												'title' => __( 'Product Review Color', 'layoutglut' ),
												'dependency' => array( 'product-content-options', '==', 'product-review' ),
											),

										),
									),
									array(
										'id' => 'shopg_settings_product_icons',
										'title' => esc_html__( 'Product Options', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'add-to-cart-options',
												'type' => 'button_set',
												'title' => __( 'Choose Cart Option', 'layoutglut' ),
												'options' => array(
													'cart-normal' => __( 'Cart Normal', 'layoutglut' ),
													'cart-hover' => __( 'Cart on Hover', 'layoutglut' ),
												),
												'default' => 'cart-normal',
											),
											array(
												'id' => 'add-to-cart-font-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Font Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),
											array(
												'id' => 'add-to-cart-icon-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Icon Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),
											array(
												'id' => 'add-to-cart-bg-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Background Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),

											array(
												'id' => 'add-to-cart-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Add to Cart Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 142,
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),

											array(
												'id' => 'add-to-cart-margin',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Add to Cart Margin', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),

											array(
												'id' => 'add-to-cart-padding',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Add to Cart Padding', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-normal' ),
											),
											array(
												'id' => 'add-to-cart-hover-font-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Font Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-hover' ),
											),
											array(
												'id' => 'add-to-cart-hover-icon-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Icon Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-hover' ),
											),
											array(
												'id' => 'add-to-cart-hover-bg-color',
												'type' => 'color',
												'title' => __( 'Add to Cart Background Color', 'layoutglut' ),
												'dependency' => array( 'add-to-cart-options', '==', 'cart-hover' ),
											),
											// Wishlist Options
											array(
												'id' => 'wishlist-options',
												'type' => 'button_set',
												'title' => __( 'Choose Wishlist Option', 'layoutglut' ),
												'options' => array(
													'wishlist-normal' => __( 'Wishlist Normal', 'layoutglut' ),
													'wishlist-hover' => __( 'Wishlist on Hover', 'layoutglut' ),
												),
												'default' => 'wishlist-normal',
											),
											array(
												'id' => 'wishlist-icon-color',
												'type' => 'color',
												'title' => __( 'Wishlist Icon Color', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-normal' ),
											),
											array(
												'id' => 'wishlist-bg-color',
												'type' => 'color',
												'title' => __( 'Wishlist Background Color', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-normal' ),
											),
											array(
												'id' => 'wishlist-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Wishlist Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 38,
												'dependency' => array( 'wishlist-options', '==', 'wishlist-normal' ),
											),
											array(
												'id' => 'wishlist-margin',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Wishlist Margin', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-normal' ),
											),
											array(
												'id' => 'wishlist-padding',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Wishlist Padding', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-normal' ),
											),
											array(
												'id' => 'wishlist-hover-icon-color',
												'type' => 'color',
												'title' => __( 'Wishlist Icon Color', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-hover' ),
											),
											array(
												'id' => 'wishlist-hover-bg-color',
												'type' => 'color',
												'title' => __( 'Wishlist Background Color', 'layoutglut' ),
												'dependency' => array( 'wishlist-options', '==', 'wishlist-hover' ),
											),

											// Compare Options
											array(
												'id' => 'compare-options',
												'type' => 'button_set',
												'title' => __( 'Choose Compare Option', 'layoutglut' ),
												'options' => array(
													'compare-normal' => __( 'Compare Normal', 'layoutglut' ),
													'compare-hover' => __( 'Compare on Hover', 'layoutglut' ),
												),
												'default' => 'compare-normal',
											),
											array(
												'id' => 'compare-icon-color',
												'type' => 'color',
												'title' => __( 'Compare Icon Color', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-normal' ),
											),
											array(
												'id' => 'compare-bg-color',
												'type' => 'color',
												'title' => __( 'Compare Background Color', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-normal' ),
											),
											array(
												'id' => 'compare-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Compare Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 38,
												'dependency' => array( 'compare-options', '==', 'compare-normal' ),
											),
											array(
												'id' => 'compare-margin',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Compare Margin', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-normal' ),
											),
											array(
												'id' => 'compare-padding',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Compare Padding', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-normal' ),
											),
											array(
												'id' => 'compare-hover-icon-color',
												'type' => 'color',
												'title' => __( 'Compare Icon Color', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-hover' ),
											),
											array(
												'id' => 'compare-hover-bg-color',
												'type' => 'color',
												'title' => __( 'Compare Background Color', 'layoutglut' ),
												'dependency' => array( 'compare-options', '==', 'compare-hover' ),
											),

											// Quick View Options
											array(
												'id' => 'quick-view-options',
												'type' => 'button_set',
												'title' => __( 'Choose Quick View Option', 'layoutglut' ),
												'options' => array(
													'quick-view-normal' => __( 'Quick View Normal', 'layoutglut' ),
													'quick-view-hover' => __( 'Quick View on Hover', 'layoutglut' ),
												),
												'default' => 'quick-view-normal',
											),
											array(
												'id' => 'quick-view-icon-color',
												'type' => 'color',
												'title' => __( 'Quick View Icon Color', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-normal' ),
											),
											array(
												'id' => 'quick-view-bg-color',
												'type' => 'color',
												'title' => __( 'Quick View Background Color', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-normal' ),
											),
											array(
												'id' => 'quick-view-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Quick View Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 38,
												'dependency' => array( 'quick-view-options', '==', 'quick-view-normal' ),
											),
											array(
												'id' => 'quick-view-margin',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Quick View Margin', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-normal' ),
											),
											array(
												'id' => 'quick-view-padding',
												'type' => 'space',
												'active_device' => true,
												'title' => __( 'Quick View Padding', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-normal' ),
											),
											array(
												'id' => 'quick-view-hover-icon-color',
												'type' => 'color',
												'title' => __( 'Quick View Icon Color', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-hover' ),
											),
											array(
												'id' => 'quick-view-hover-bg-color',
												'type' => 'color',
												'title' => __( 'Quick View Background Color', 'layoutglut' ),
												'dependency' => array( 'quick-view-options', '==', 'quick-view-hover' ),
											),

										),
									),
									array(
										'id' => 'shopg_settings_product_image',
										'title' => esc_html__( 'Product Image', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'image-link-option',
												'type' => 'button_set',
												'title' => __( 'Image Product Link', 'layoutglut' ),
												'options' => array(
													'enable' => __( 'Enable', 'layoutglut' ),
													'disable' => __( 'Disable', 'layoutglut' ),
												),
												'default' => 'enable',
											),

											array(
												'id' => 'image-product-open-newtab',
												'type' => 'switcher',
												'title' => __( 'Product Link Open NewTab', 'layoutglut' ),
												'text_on' => __( 'Yes', 'layoutglut' ),
												'text_off' => __( 'No', 'layoutglut' ),
												'dependency' => array( 'image-link-option', '==', 'enable' ),
												'default' => 'text_on',
											),

											array(
												'id' => 'image-padding',
												'type' => 'space',
												'title' => __( 'Image Padding', 'layoutglut' ),
												'active_device' => true,
											),

											array(
												'id' => 'image-normal-background',
												'type' => 'color',
												'title' => __( 'Image Background Color', 'layoutglut' ),
											),

											array(
												'id' => 'image-hover-background',
												'type' => 'color',
												'title' => __( 'Image Hover Background Color', 'layoutglut' ),
											),

										),
									),
									array(
										'id' => 'shopg_settings_product_badge',
										'title' => esc_html__( 'Product Badges', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(

											array(
												'id' => 'product-badges-options',
												'type' => 'button_set',
												'title' => __( 'Choose The Badge', 'layoutglut' ),
												'options' => array(
													'new' => __( 'New', 'layoutglut' ),
													'outof-stock' => __( 'Out Of Stock', 'layoutglut' ),
													'featured' => __( 'Featured', 'layoutglut' ),
													'discount' => __( 'Discount', 'layoutglut' ),
												),
												'default' => 'new',
											),

											array(
												'id' => 'new-badge-margin',
												'type' => 'space',
												'title' => __( 'New Badge Margin', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-badge-padding',
												'type' => 'space',
												'title' => __( 'New Badge Padding', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-product-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'New Badge Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-product-height',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'New Badge Height', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-product-color',
												'type' => 'color',
												'title' => __( 'New Badge Font Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-product-bgcolor',
												'type' => 'color',
												'title' => __( 'New Badge Background Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-badge-position',
												'type' => 'button_set',
												'title' => __( 'New Badge Position', 'layoutglut' ),
												'options' => array(
													'left' => __( 'Left', 'layoutglut' ),
													'center' => __( 'Middle', 'layoutglut' ),
													'right' => __( 'Right', 'layoutglut' ),
												),
												'default' => 'left',
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-badge-border',
												'type' => 'border',
												'title' => __( 'New Badge Border', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-badge-border-radius',
												'type' => 'space',
												'title' => __( 'New Badge Border Radius', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'new-badge-typography',
												'type' => 'typography',
												'title' => __( 'New Badge Typography', 'layoutglut' ),
												'text_transform' => true,
												'font_size' => false,
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'line_height' => false,
												'letter_spacing' => false,
												'word_spacing' => false,
												'text_align' => false,
												'color' => false,
												'hover_color' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-badges-options', '==', 'new' ),
											),

											array(
												'id' => 'outof-stock-badge-margin',
												'type' => 'space',
												'title' => __( 'Out-Of Stock Badge Margin', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-badge-padding',
												'type' => 'space',
												'title' => __( 'Out-Of Stock Badge Padding', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-product-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Out-Of Stock Badge Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-product-height',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Out-Of Stock Badge Height', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-product-color',
												'type' => 'color',
												'title' => __( 'Out-Of Stock Badge Font Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-product-bgcolor',
												'type' => 'color',
												'title' => __( 'Out-Of Stock Badge Background Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-badge-position',
												'type' => 'button_set',
												'title' => __( 'Out-Of Stock Badge Position', 'layoutglut' ),
												'options' => array(
													'left' => __( 'Left', 'layoutglut' ),
													'center' => __( 'Middle', 'layoutglut' ),
													'right' => __( 'Right', 'layoutglut' ),
												),
												'default' => 'left',
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-badge-border',
												'type' => 'border',
												'title' => __( 'Out-Of Stock Badge Border', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-badge-border-radius',
												'type' => 'space',
												'title' => __( 'Out-Of Stock Badge Border Radius', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'outof-stock-badge-typography',
												'type' => 'typography',
												'title' => __( 'Out-Of Stock Badge Typography', 'layoutglut' ),
												'text_transform' => true,
												'font_size' => false,
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'line_height' => false,
												'letter_spacing' => false,
												'word_spacing' => false,
												'text_align' => false,
												'color' => false,
												'hover_color' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-badges-options', '==', 'outof-stock' ),
											),

											array(
												'id' => 'featured-badge-margin',
												'type' => 'space',
												'title' => __( 'Featured Badge Margin', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-badge-padding',
												'type' => 'space',
												'title' => __( 'Featured Badge Padding', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-product-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Featured Badge Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-product-height',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Featured Badge Height', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-product-color',
												'type' => 'color',
												'title' => __( 'Featured Badge Font Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-product-bgcolor',
												'type' => 'color',
												'title' => __( 'Featured Badge Background Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-badge-position',
												'type' => 'button_set',
												'title' => __( 'Featured Badge Position', 'layoutglut' ),
												'options' => array(
													'left' => __( 'Left', 'layoutglut' ),
													'center' => __( 'Middle', 'layoutglut' ),
													'right' => __( 'Right', 'layoutglut' ),
												),
												'default' => 'left',
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-badge-border',
												'type' => 'border',
												'title' => __( 'Featured Badge Border', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-badge-border-radius',
												'type' => 'space',
												'title' => __( 'Featured Badge Border Radius', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'featured-badge-typography',
												'type' => 'typography',
												'title' => __( 'Featured Badge Typography', 'layoutglut' ),
												'text_transform' => true,
												'font_size' => false,
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'line_height' => false,
												'letter_spacing' => false,
												'word_spacing' => false,
												'text_align' => false,
												'color' => false,
												'hover_color' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-badges-options', '==', 'featured' ),
											),

											array(
												'id' => 'discount-badge-margin',
												'type' => 'space',
												'title' => __( 'Discount Badge Margin', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-padding',
												'type' => 'space',
												'title' => __( 'Discount Badge Padding', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-width',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Discount Badge Width', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-height',
												'type' => 'slider',
												'active_device' => true,
												'title' => __( 'Discount Badge Height', 'layoutglut' ),
												'min' => 0,
												'max' => 400,
												'step' => 1,
												'units' => array( 'px', '%', 'em' ),
												'default' => 25,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-color',
												'type' => 'color',
												'title' => __( 'Discount Badge Font Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-bgcolor',
												'type' => 'color',
												'title' => __( 'Discount Badge Background Color', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-position',
												'type' => 'button_set',
												'title' => __( 'Discount Badge Position', 'layoutglut' ),
												'options' => array(
													'left' => __( 'Left', 'layoutglut' ),
													'center' => __( 'Middle', 'layoutglut' ),
													'right' => __( 'Right', 'layoutglut' ),
												),
												'default' => 'left',
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-border',
												'type' => 'border',
												'title' => __( 'Discount Badge Border', 'layoutglut' ),
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-border-radius',
												'type' => 'space',
												'title' => __( 'Discount Badge Border Radius', 'layoutglut' ),
												'active_device' => true,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

											array(
												'id' => 'discount-badge-typography',
												'type' => 'typography',
												'title' => __( 'Discount Badge Typography', 'layoutglut' ),
												'text_transform' => true,
												'font_size' => false,
												'font_weights' => true,
												'font_variant' => false,
												'font_styles' => true,
												'line_height' => false,
												'letter_spacing' => false,
												'word_spacing' => false,
												'text_align' => false,
												'color' => false,
												'hover_color' => false,
												'active_color' => false,
												'preview' => false,
												'dependency' => array( 'product-badges-options', '==', 'discount' ),
											),

										),
									),

								),
							),
						),
					),
					array(
						'id' => 'shopg_display_settings',
						'class' => 'shopg_display_settings',
						'title' => esc_html__( 'Display Settings', 'layoutglut' ),
						'icon' => 'fa fa-desktop',
						'fields' => array(
							array(
								'id' => 'shopg_display_settings_accordion',
								'type' => 'accordion',
								'accordions' => array(

									array(
										'id' => 'shopg_settings_accordion_showon_page',
										'title' => esc_html__( 'Layout Application', 'layoutglut' ),
										'icon' => 'fa fa-map-marker',
										'fields' => array(

											array(
												'id' => 'select-archive-pages',
												'type' => 'select_archive_page',
												'title' => __( 'Select Archive Pages', 'layoutglut' ),
												'subtitle' => __( 'Choose WooCommerce archive pages (categories, tags) where this layout should be applied', 'layoutglut' ),
												'placeholder' => __( 'Select Archive Pages', 'layoutglut' ),
												'chosen' => true,
												'multiple' => true,
												'options' => 'select_archive_page'
											),

											array(
												'id' => 'overwrite-shop-page',
												'type' => 'switcher',
												'title' => __( 'Overwrite Woocommerce Shop', 'layoutglut' ),
												'text_on' => __( 'Yes', 'layoutglut' ),
												'text_off' => __( 'No', 'layoutglut' ),
											),


										),
									),

								),
							),
						),
					),
					array(
						'id' => 'shopg_advanced_settings',
						'class' => 'shopg_advanced_settings',
						'title' => esc_html__( 'Advanced', 'layoutglut' ),
						'icon' => 'fa fa-gear',
						'fields' => array(
							array(
								'id' => 'shopg_advanced_settings_accordion',
								'type' => 'accordion',
								'accordions' => array(

									array(
										'id' => 'shopg_settings_accordion_filter_shop_page',
										'title' => esc_html__( 'Pagination', 'layoutglut' ),
										'icon' => 'fa fa-table-columns',
										'fields' => array(


											array(
												'id' => 'pagination-product-no',
												'type' => 'number',
												'title' => __( 'Product Per Page', 'layoutglut' ),
												'default' => '15',
											),

											array(
												'id' => 'pagination-style',
												'type' => 'radio',
												'title' => __( 'Choose Pagination Style', 'layoutglut' ),
												'options' => array(
													'pagination-number' => __( 'Number Paginate', 'layoutglut' ),
													// 'pagination-loadmore' => __( 'LoadMore Style', 'layoutglut' ),
													// 'pagination-nextprev' => __( 'PrevNext Paginate', 'layoutglut' ),
												),
												'default' => 'pagination-number',
											),

										),
									),
								),
							),
						),
					),
				),
			),

			array(
				'id' => 'shopglayout-publishing-action',
				'button_text' => __( 'Save Layout', 'layoutglut' ),
				'type' => 'publish',
			),

		),

	)
);