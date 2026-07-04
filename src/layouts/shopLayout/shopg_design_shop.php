<?php

namespace Layoutglut\layouts\shopLayout;



class shopg_design_shop {

	public function __construct() {


	}


	public function appearance() {

		get_header();

		do_action( 'woocommerce_before_main_content' );

		// Get the passed layout ID

		global $wpdb, $post;

		$layout_id = get_query_var( 'enabled_shop_layout_id' );


		if ( ! $layout_id ) {
			return esc_html__( 'Invalid layout ID', 'layoutglut' );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$layout_values = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}layoutglut_shop_layouts WHERE id = %d", $layout_id ) );

		if ( empty( $layout_values ) ) {
			return esc_html__( 'Layout not found', 'layoutglut' );
		}

		$layout_array_values = unserialize( $layout_values[0]->layout_settings );


		?>

		<div class="woocommerce layoutglut-shop-container">
			<div class="layoutglut-shop-wrapper">

				<main class="layoutglut-shop-main">
					 <?php
			$shop_contents_instance = new ShopContents();
			$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
			$shop_contents_instance->custom_display_filters_contents( $layout_array_values, $layout_id, $layout_values, $paged );
			?>
				</main>
			</div>
		</div>
		<?php

		// Register and enqueue dynamic CSS style handle (required for wp_add_inline_style)
		if (!wp_style_is('layoutglut-dynamic-css', 'registered')) {
			wp_register_style('layoutglut-dynamic-css', false, array('layoutglut-main'), LAYOUTGLUT_VERSION);
		}

		if (!wp_style_is('layoutglut-dynamic-css', 'enqueued')) {
			wp_enqueue_style('layoutglut-dynamic-css');
		}

		$dynamic_style = new \Layoutglut\layouts\shopLayout\dynamicStyle();
		$dynamic_css = $dynamic_style->dynamicCss( $layout_id );

		if ( ! empty( $dynamic_css ) ) {
			wp_add_inline_style('layoutglut-dynamic-css', $dynamic_css );
		}

		// Override block theme layout constraints for full-width shop container
		$block_theme_override_css = '
		/* Override block theme constrained layout */
		.layoutglut-shop-container,
		.layoutglut-shop-wrapper,
		.layoutglut-shop-main,
		#shopg_shop_layout_contents {
			max-width: 100% !important;
			margin-left: 0 !important;
			margin-right: 0 !important;
		}

		/* Hide specific WooCommerce blocks */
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
		';
		wp_add_inline_style('layoutglut-dynamic-css', $block_theme_override_css);

		do_action( 'woocommerce_after_main_content' );


		get_footer();


	}

	public static function get_instance() {
		static $instance;
		if ( is_null( $instance ) ) {
			$instance = new self();
		}
		return $instance;
	}

}
