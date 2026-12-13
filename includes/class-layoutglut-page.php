<?php
/**
 * Full product page designs: LayoutGlut prints the whole single product page (title, price, image or
 * file gallery, buy box, preview files, description and related products) as one design, so the page
 * layout, the image and the files are designed together.
 *
 * Classic (hook based) themes, and block themes that use the LayoutGlut product template
 * (LayoutGlut_Block_Templates). Other block themes keep WooCommerce's own page and get the file gallery instead.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page designs.
 */
class LayoutGlut_Page {

	/**
	 * Whether this request prints a LayoutGlut page.
	 *
	 * @var bool
	 */
	private static $active = false;

	/**
	 * Hook.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'woocommerce_before_single_product', array( __CLASS__, 'takeover' ), 1 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
	}

	/**
	 * Whether the page designs are the chosen position.
	 *
	 * @return bool
	 */
	private static function enabled() {
		return LayoutGlut_Settings::get( 'product_enabled' ) && 'page' === LayoutGlut_Settings::get( 'product_position' );
	}

	/**
	 * Body class on product pages that use a design.
	 *
	 * @param string[] $classes Classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		if ( function_exists( 'is_product' ) && is_product() && self::enabled() ) {
			$id = get_queried_object_id();
			if ( LayoutGlut_Frontend::shows( $id, 'product' ) ) {
				$classes[] = 'layoutglut-page-design';
			}
		}
		return $classes;
	}

	/**
	 * Take over the product page when the product has preview files.
	 *
	 * @return void
	 */
	public static function takeover() {
		global $product;
		if ( ! self::enabled() || ! $product instanceof WC_Product || ! LayoutGlut_Frontend::shows( $product->get_id(), 'product' ) ) {
			return;
		}
		self::$active = true;

		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		foreach ( array(
			'woocommerce_template_single_title'   => 5,
			'woocommerce_template_single_rating'  => 10,
			'woocommerce_template_single_price'   => 10,
			'woocommerce_template_single_excerpt' => 20,
			'woocommerce_template_single_add_to_cart' => 30,
			'woocommerce_template_single_meta'    => 40,
		) as $callback => $priority ) {
			remove_action( 'woocommerce_single_product_summary', $callback, $priority );
		}
		add_action( 'woocommerce_before_single_product_summary', array( __CLASS__, 'print_page' ), 5 );
	}

	/**
	 * Output of a callback.
	 *
	 * @param callable $callback Callback.
	 * @return string
	 */
	private static function capture( $callback ) {
		ob_start();
		call_user_func( $callback );
		return ob_get_clean();
	}

	/**
	 * Output of an action.
	 *
	 * @param string $hook Hook.
	 * @return string
	 */
	private static function capture_action( $hook ) {
		ob_start();
		do_action( $hook );
		$html = ob_get_clean();
		remove_all_actions( $hook );
		return $html;
	}

	/**
	 * Print the page.
	 *
	 * @return void
	 */
	public static function print_page() {
		global $product;
		if ( ! self::$active || ! $product instanceof WC_Product ) {
			return;
		}
		self::enqueue();
		$id      = $product->get_id();
		$tpl     = LayoutGlut_Templates::get( 'page', $id );
		$builder = LayoutGlut_Builder::get( $tpl['id'] );

		$head = self::capture( 'woocommerce_template_single_title' ) . self::capture( 'woocommerce_template_single_rating' ) . self::capture( 'woocommerce_template_single_price' );
		$buy  = self::capture( 'woocommerce_template_single_excerpt' ) . self::capture( 'woocommerce_template_single_add_to_cart' ) . self::capture( 'woocommerce_template_single_meta' ) . self::capture_action( 'woocommerce_single_product_summary' );
		$body = self::capture_action( 'woocommerce_after_single_product_summary' );

		$media = '';
		if ( 'gallery' === $tpl['media'] ) {
			$media = LayoutGlut_Frontend::gallery( $id, array( 'tpl' => $tpl['gallery'] ) );
		} elseif ( 'image' === $tpl['media'] ) {
			$media = self::capture( 'woocommerce_show_product_sale_flash' ) . self::capture( 'woocommerce_show_product_images' );
		}

		$files = '';
		if ( $tpl['files'] ) {
			$files = LayoutGlut_Frontend::section(
				$id,
				array(
					'tpl'     => $tpl['files'],
					'mode'    => $tpl['mode'],
					'heading' => $builder['files_heading'],
					'class'   => 'lg-p-filesblock',
				)
			);
		}

		// Facts: file count and types (used by some designs).
		$facts_files = LayoutGlut_Frontend::files( $id );
		$types       = array();
		foreach ( $facts_files as $file ) {
			$types[ strtoupper( $file['ext'] ) ] = $file['group'];
		}
		$facts = '<div class="lg-p-facts"><span class="lg-p-fact lg-p-fact-count">' . esc_html( sprintf( /* translators: %d: number of files */ _n( '%d preview file', '%d preview files', count( $facts_files ), 'layoutglut' ), count( $facts_files ) ) ) . '</span>';
		foreach ( array_slice( $types, 0, 5, true ) as $ext => $group ) {
			$facts .= '<span class="lg-chip lg-chip-' . esc_attr( $group ) . '">' . esc_html( $ext ) . '</span>';
		}
		$facts .= '</div>';

		$bar = '';
		if ( ! empty( $tpl['bar'] ) ) {
			$simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
			$bar    = '<div class="lg-p-bar"><span class="lg-p-bar-title">' . esc_html( $product->get_name() ) . '</span><span class="lg-p-bar-price">' . wp_kses_post( $product->get_price_html() ) . '</span>'
				. '<a class="lg-btn lg-btn-button" href="' . esc_url( $simple ? add_query_arg( 'add-to-cart', $id, wc_get_cart_url() ) : '#lg-p-buy' ) . '">' . esc_html( $simple ? __( 'Add to cart', 'layoutglut' ) : __( 'Choose options', 'layoutglut' ) ) . '</a></div>';
		}

		$style = '<style id="layoutglut-builder-css">' . LayoutGlut_Builder::css( $builder ) . '</style>';
		$body  = LayoutGlut_Builder::features_html( $builder ) . $body;

		$html = $style . sprintf(
			'<div class="layoutglut lg-page lg-ptpl-%1$s lg-pm-%2$s lg-pf-%3$s"><div class="lg-p-head">%4$s</div>%5$s<div class="lg-p-buy" id="lg-p-buy">%6$s</div>%7$s<div class="lg-p-body">%8$s</div>%9$s%10$s</div>',
			esc_attr( $tpl['id'] ),
			esc_attr( $tpl['media'] ),
			esc_attr( $tpl['files'] ? 'files' : 'none' ),
			$head,
			'' !== $media ? '<div class="lg-p-media">' . $media . '</div>' : '',
			$buy,
			'' !== $files ? '<div class="lg-p-files">' . $files . '</div>' : '',
			$body,
			$bar,
			$facts
		);

		/**
		 * HTML of a full product page design.
		 *
		 * @param string     $html    HTML.
		 * @param WC_Product $product Product.
		 * @param array      $tpl     Template.
		 */
		echo apply_filters( 'layoutglut_page_html', $html, $product, $tpl ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from WooCommerce template output and escaped values.
	}

	/**
	 * Page stylesheet.
	 *
	 * @return void
	 */
	private static function enqueue() {
		wp_enqueue_style( 'layoutglut-page' );
	}
}
