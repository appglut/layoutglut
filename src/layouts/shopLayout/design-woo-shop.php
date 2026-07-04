<?php
// design-woocommerce-taxonomy.php

defined( 'ABSPATH' ) || exit;

global $layoutglut_custom_shop_layout;

  if (empty($layoutglut_custom_shop_layout)) {
      get_header();
      wc_get_template('archive-product.php');
      get_footer();
      return;
  }

  get_header();

  $layout_id = intval($layoutglut_custom_shop_layout['id'] ?? 0);
  $layout_settings = maybe_unserialize($layoutglut_custom_shop_layout['layout_settings'] ?? array());

  // Enqueue styles
  wp_enqueue_style('layoutglut-main');

  // Generate dynamic CSS
  $dynamic_style = new \Layoutglut\layouts\shopLayout\dynamicStyle();
  $dynamic_css = $dynamic_style->dynamicCss($layout_id);
  if (!empty($dynamic_css)) {
      if (!wp_style_is('layoutglut-dynamic-css', 'registered')) {
          wp_register_style('layoutglut-dynamic-css', false, array('layoutglut-main'), LAYOUTGLUT_VERSION);
      }
      wp_enqueue_style('layoutglut-dynamic-css');
      wp_add_inline_style('layoutglut-dynamic-css', $dynamic_css );
  }

  // Hide specific WooCommerce blocks
  wp_add_inline_style('layoutglut-dynamic-css', '
      .wp-block-woocommerce-product-results-count,
      .wc-block-product-results-count,
      .wp-block-woocommerce-catalog-sorting,
      .wc-block-catalog-sorting,
      .wp-block-group.is-content-justification-space-between:has(.woocommerce-result-count),
		.wp-block-woocommerce-product-collection,
		.wc-block-product-template,
		.wp-block-query-pagination,
      .woocommerce-ordering {
          display: none !important;
      }
  ');

  // Use shared render method (you'd need to make render_shop_products() public or create a wrapper)
  $dataManage = \Layoutglut\layouts\shopLayout\dataManage::get_instance();
  // Call the render method (you may need to make it accessible)

  get_footer();


// Load the active theme's header
get_header();
// Get the passed layout ID

global $wpdb, $post;

$layoutglut_loading_gif = LAYOUTGLUT_URL . 'global-assets/images/loading-icon.png';

$layoutglut_layout_id = get_query_var( 'enabled_shop_layout_id' );


if ( ! $layoutglut_layout_id ) {
	return esc_html__( 'Invalid layout ID', 'layoutglut' );
}

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$layoutglut_layout_values = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}layoutglut_shop_layouts WHERE id = %d", $layoutglut_layout_id ) );

if ( empty( $layoutglut_layout_values ) ) {
	return esc_html__( 'Layout not found', 'layoutglut' );
}

$layoutglut_layout_array_values = unserialize( $layoutglut_layout_values[0]->layout_settings );


?>

<div id="shopg_shop_contents">
	<div id="shopg_shop_layout_contents" data-shortcode-id="<?php echo esc_attr( $layoutglut_layout_id ); ?>"
		data-page-id="<?php echo esc_attr( get_the_ID() ); ?>">
		<div
			class="shopg_shop_layouts column row <?php echo isset( $layoutglut_layout_array_values['shopg_settings_options']['shopg_settings_element_accordion']['shopg-column-grid']['shopg-column-grid-select-type-desktop'] ) ? esc_html( $layoutglut_layout_array_values['shopg_settings_options']['shopg_settings_element_accordion']['shopg-column-grid']['shopg-column-grid-select-type-desktop'] ) : 'col-3'; ?>">
			<div class="loader-overlay">
				<div class="loader-container">
					<img src="<?php echo esc_url( $layoutglut_loading_gif ); ?>" alt="Loading Icon" class="loader-image">
					<div class="loader-dash-circle"></div>
				</div>
			</div>
			<?php

			$layoutglut_included_products = array_diff(
				isset( $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_settings_accordion']['shopg-layouts-include-products'] ) ? $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_settings_accordion']['shopg-layouts-include-products'] : array(),
				isset( $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_settings_accordion']['shopg-layouts-exclude-products'] ) ? $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_settings_accordion']['shopg-layouts-exclude-products'] : array()
			);

			// Setup query arguments
			$layoutglut_args = array(
				'post_type' => 'product',
				'posts_per_page' => isset( $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_advanced_settings_accordion']['pagination-product-no'] ) ? $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_advanced_settings_accordion']['pagination-product-no'] : 15,
				'post__in' => ! empty( $layoutglut_included_products ) ? $layoutglut_included_products : null,
				'paged' => $paged,
			);

			$layoutglut_product_query = new \WP_Query( $layoutglut_args );

			if ( $layoutglut_product_query->have_posts() ) {
				while ( $layoutglut_product_query->have_posts() ) {
					$layoutglut_product_query->the_post();

					// Security: Validate template class against allowlist
					$allowed_templates = array( 'template1' );
					$template_name = sanitize_text_field( $layoutglut_layout_values[0]->layout_template ?? '' );
					if ( ! in_array( $template_name, $allowed_templates, true ) ) {
						continue;
					}

					$layoutglut_layout_class = 'Layoutglut\\layouts\\shopLayout\\templates\\' . $template_name;

					if ( class_exists( $layoutglut_layout_class ) ) {
						$layoutglut_layout_instance = new $layoutglut_layout_class();
						$layoutglut_layout_instance->layout_render( $layoutglut_layout_array_values );
					}
				}
			}

			wp_reset_postdata();

			?>

		</div>
		<div id="shopg-notification-container"></div>
		<?php
		$layoutglut_pagination_style = isset( $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_advanced_settings_accordion']['pagination-style'] ) ? $layoutglut_layout_array_values['shopg_options_settings']['shopg_settings_options']['shopg_advanced_settings_accordion']['pagination-style'] : 'pagination-number';
		//$pagination = new pagination();
		//echo $pagination->render_pagination( $layoutglut_pagination_style, $paged, $layoutglut_product_query->max_num_pages, $post_id );
		?>
	</div>
	<div id="shopg-notification-container"></div>
</div>
<?php

$layoutglut_dynamic_style = new \Layoutglut\layouts\shopLayout\dynamicStyle();
$layoutglut_dynamic_css = $layoutglut_dynamic_style->dynamicCss( $layoutglut_layout_id );

wp_add_inline_style('layoutglut-dynamic-css', $layoutglut_dynamic_css);

get_footer();
