<?php
/**
 * Storefront output: product page section / tab, preview buttons on product cards, shortcode,
 * and the viewer assets.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Frontend.
 */
class LayoutGlut_Frontend {

	/**
	 * Files per product for this request.
	 *
	 * @var array
	 */
	private static $files = array();

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp', array( __CLASS__, 'hook_placements' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_shortcode( 'layoutglut_preview', array( __CLASS__, 'shortcode' ) );
		add_filter( 'render_block', array( __CLASS__, 'render_block' ), 10, 3 );
	}

	/**
	 * Hook the product page and product card output.
	 *
	 * @return void
	 */
	public static function hook_placements() {
		if ( is_admin() ) {
			return;
		}
		$s = LayoutGlut_Settings::all();

		if ( $s['product_enabled'] ) {
			switch ( $s['product_position'] ) {
				case 'tab':
					add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'add_tab' ), 20 );
					break;
				case 'replace_image':
					add_action( 'woocommerce_before_single_product_summary', array( __CLASS__, 'replace_gallery' ), 19 );
					break;
				case 'after_add_to_cart':
					add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'print_product_section' ), 35 );
					break;
				case 'before_tabs':
					add_action( 'woocommerce_after_single_product_summary', array( __CLASS__, 'print_product_section' ), 5 );
					break;
				case 'after_tabs':
					add_action( 'woocommerce_after_single_product_summary', array( __CLASS__, 'print_product_section' ), 12 );
					break;
			}
		}

		if ( $s['shop_enabled'] ) {
			switch ( $s['shop_position'] ) {
				case 'before_title':
					add_action( 'woocommerce_shop_loop_item_title', array( __CLASS__, 'print_card_button' ), 5 );
					break;
				case 'after_title':
					add_action( 'woocommerce_after_shop_loop_item_title', array( __CLASS__, 'print_card_button' ), 4 );
					break;
				default:
					// The add to cart link filter runs in themes that print their own card markup
					// (and skip woocommerce_after_shop_loop_item); the action is the fallback.
					add_filter( 'woocommerce_loop_add_to_cart_link', array( __CLASS__, 'after_cart_link' ), 20, 2 );
					add_action( 'woocommerce_before_shop_loop_item', array( __CLASS__, 'reset_card' ), 1 );
					add_action( 'woocommerce_after_shop_loop_item', array( __CLASS__, 'print_card_button_once' ), 15 );
			}
		}
	}

	/**
	 * Product whose card already got a button.
	 *
	 * @var int
	 */
	private static $card_done = 0;

	/**
	 * New product card.
	 *
	 * @return void
	 */
	public static function reset_card() {
		self::$card_done = 0;
	}

	/**
	 * Button after the loop add to cart link.
	 *
	 * @param string     $html    Link HTML.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function after_cart_link( $html, $product ) {
		if ( $product instanceof WC_Product && self::shows( $product->get_id(), 'shop' ) ) {
			self::$card_done = $product->get_id();
			$html           .= self::button( $product->get_id() );
		}
		return $html;
	}

	/**
	 * Fallback when the theme did not print the add to cart link through the filter.
	 *
	 * @return void
	 */
	public static function print_card_button_once() {
		global $product;
		if ( $product instanceof WC_Product && self::$card_done !== $product->get_id() ) {
			self::print_card_button();
		}
		self::$card_done = 0;
	}

	/**
	 * Register scripts and styles (enqueued only where a preview is printed).
	 *
	 * @return void
	 */
	public static function register_assets() {
		wp_register_style( 'layoutglut-viewer', LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/viewer.css', array(), layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/viewer.css' ) );
		wp_register_style( 'layoutglut-page', LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/page.css', array( 'layoutglut-viewer' ), layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/page.css' ) );
		wp_register_script( 'layoutglut-viewer', LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/viewer.js', array(), layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/viewer.js' ), true );

		$s = LayoutGlut_Settings::all();
		wp_localize_script(
			'layoutglut-viewer',
			'layoutglutViewer',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'apiVersion'   => LAYOUTGLUT_EXTEND_API,
				'height'       => (int) $s['viewer_height'],
				'timeout'      => (int) $s['load_timeout'],
				'showOpenLink' => (bool) $s['show_open_link'],
				'vendorUrl'    => LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/vendor/',
				'vendorVer'    => layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/vendor/xlsx.full.min.js' ),
				'pdfVer'       => layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/vendor/pdfjs/pdf.min.js' ),
				'sitePublic'   => LayoutGlut_Files::site_is_public() ? 'yes' : 'no', // localize turns false into an empty string.
				'i18n'         => array(
					'close'       => __( 'Close', 'layoutglut' ),
					'fullscreen'  => __( 'Full screen', 'layoutglut' ),
					'open'        => __( 'Open in new tab', 'layoutglut' ),
					'loading'     => __( 'Loading preview…', 'layoutglut' ),
					'slow'        => __( 'The preview is taking longer than usual.', 'layoutglut' ),
					'reload'      => __( 'Reload preview', 'layoutglut' ),
					'error'       => __( 'This file could not be previewed.', 'layoutglut' ),
					'noFiles'     => __( 'No preview available for this product.', 'layoutglut' ),
					'unsupported' => __( 'This file type cannot be previewed here.', 'layoutglut' ),
					'files'       => __( 'Files', 'layoutglut' ),
					'notPublic'   => __( 'Word, Excel and PowerPoint previews need a site that is reachable from the internet. Download the file to view it.', 'layoutglut' ),
					'download'    => __( 'Open / download file', 'layoutglut' ),
					'previous'    => __( 'Previous file', 'layoutglut' ),
					'next'        => __( 'Next file', 'layoutglut' ),
					'all'         => __( 'All', 'layoutglut' ),
					/* translators: 1: pages shown, 2: pages in the file */
					'firstPages'  => __( 'This preview shows the first %1$d of %2$d pages.', 'layoutglut' ),
					'photos'      => __( 'Photos', 'layoutglut' ),
					'filesTab'    => __( 'Files', 'layoutglut' ),
				),
			)
		);

		// Product pages always show previews in the same place: load styles in the head there.
		if ( is_product() || is_shop() || is_product_taxonomy() ) {
			self::enqueue();
		}
		if ( is_product() && 'page' === $s['product_position'] ) {
			wp_enqueue_style( 'layoutglut-page' );
		}
	}

	/**
	 * Enqueue the viewer (safe to call while the page is printed).
	 *
	 * @return void
	 */
	public static function enqueue() {
		static $done = false;
		if ( $done || ! wp_script_is( 'layoutglut-viewer', 'registered' ) ) {
			return;
		}
		$done = true;
		wp_enqueue_style( 'layoutglut-viewer' );
		wp_enqueue_script( 'layoutglut-viewer' );
		wp_add_inline_style( 'layoutglut-viewer', self::inline_css() );

		/**
		 * The viewer was enqueued. Add-ons enqueue their renderers here (make them depend on
		 * 'layoutglut-viewer').
		 */
		do_action( 'layoutglut_enqueue_viewer' );
	}

	/**
	 * CSS variables from settings, and custom CSS.
	 *
	 * @return string
	 */
	public static function inline_css() {
		$s      = LayoutGlut_Settings::all();
		$accent = $s['accent_color'] ? $s['accent_color'] : '#4f46e5';
		$text   = $s['button_text_color'] ? $s['button_text_color'] : '#ffffff';
		$css    = sprintf(
			'.layoutglut,.lg-modal{--lg-accent:%1$s;--lg-btn-text:%2$s;--lg-radius:%3$dpx;--lg-height:%4$dpx;--lg-modal-width:%5$dpx;}',
			esc_html( $accent ),
			esc_html( $text ),
			(int) $s['border_radius'],
			(int) $s['viewer_height'],
			(int) $s['modal_width']
		);
		if ( '' !== trim( (string) $s['custom_css'] ) ) {
			$css .= "\n" . wp_strip_all_tags( $s['custom_css'] );
		}
		return $css;
	}

	/**
	 * Viewer files of a product (cached for the request).
	 *
	 * @param int $product_id Product ID.
	 * @return array
	 */
	public static function files( $product_id ) {
		$product_id = (int) $product_id;
		if ( ! isset( self::$files[ $product_id ] ) ) {
			self::$files[ $product_id ] = LayoutGlut_Files::items( $product_id ) ? LayoutGlut_Files::for_viewer( $product_id ) : array();
		}
		return self::$files[ $product_id ];
	}

	/**
	 * Whether a product shows previews in a place (product|shop), with the per-product override.
	 *
	 * @param int    $product_id Product ID.
	 * @param string $where      product|shop.
	 * @return bool
	 */
	public static function shows( $product_id, $where ) {
		$override = LayoutGlut_Files::display( $product_id );
		if ( 'hide' === $override[ $where ] ) {
			return false;
		}
		$show = 'show' === $override[ $where ] || (bool) LayoutGlut_Settings::get( $where . '_enabled' );
		if ( $show && 'shop' === $where && 'show' !== $override['shop'] ) {
			$show = in_array( self::loop_context(), (array) LayoutGlut_Settings::get( 'shop_contexts', array() ), true );
		}
		$show = $show && (bool) self::files( $product_id );

		/**
		 * Whether a product shows previews.
		 *
		 * @param bool   $show       Show.
		 * @param int    $product_id Product ID.
		 * @param string $where      product|shop.
		 */
		return (bool) apply_filters( 'layoutglut_show_preview', $show, $product_id, $where );
	}

	/**
	 * Template place of a product card: archive (categories, tags, search) or shop.
	 *
	 * @return string shop|archive
	 */
	public static function card_context() {
		return in_array( self::loop_context(), array( 'archive', 'search' ), true ) ? 'archive' : 'shop';
	}

	/**
	 * Which product list is being printed.
	 *
	 * @return string shop|archive|search|related
	 */
	private static function loop_context() {
		if ( is_product() ) {
			return 'related';
		}
		if ( is_search() ) {
			return 'search';
		}
		if ( is_shop() ) {
			return 'shop';
		}
		if ( is_product_taxonomy() ) {
			return 'archive';
		}
		return 'related';
	}

	/**
	 * Product tab.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function add_tab( $tabs ) {
		global $product;
		if ( ! $product instanceof WC_Product || ! self::shows( $product->get_id(), 'product' ) ) {
			return $tabs;
		}
		$tabs['layoutglut_preview'] = array(
			'title'    => LayoutGlut_Settings::get( 'product_tab_title' ),
			'priority' => (int) LayoutGlut_Settings::get( 'product_tab_order', 25 ),
			'callback' => array( __CLASS__, 'print_tab' ),
		);
		return $tabs;
	}

	/**
	 * Tab content.
	 *
	 * @return void
	 */
	public static function print_tab() {
		global $product;
		if ( $product instanceof WC_Product ) {
			echo self::section( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in section().
		}
	}

	/**
	 * Classic themes: swap the product image gallery for the file preview.
	 * Products without preview files keep their normal gallery.
	 *
	 * @return void
	 */
	public static function replace_gallery() {
		global $product;
		if ( ! $product instanceof WC_Product || ! self::shows( $product->get_id(), 'product' ) ) {
			return;
		}
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		$tpl = LayoutGlut_Templates::get( 'gallery', $product->get_id() );
		echo '<div class="lg-replaces-image images lg-go-' . esc_attr( isset( $tpl['orient'] ) ? $tpl['orient'] : 'split' ) . '">' . self::gallery( $product->get_id() ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Section on the product page (non-tab positions).
	 *
	 * @return void
	 */
	public static function print_product_section() {
		global $product;
		if ( $product instanceof WC_Product && self::shows( $product->get_id(), 'product' ) ) {
			echo self::section( $product->get_id(), array( 'class' => 'lg-pos-' . LayoutGlut_Settings::get( 'product_position' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Preview button on a product card.
	 *
	 * @return void
	 */
	public static function print_card_button() {
		global $product;
		if ( $product instanceof WC_Product && self::shows( $product->get_id(), 'shop' ) ) {
			echo self::button( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Block themes: add the section / button around WooCommerce blocks.
	 *
	 * @param string   $content Block HTML.
	 * @param array    $block   Block.
	 * @param WP_Block $instance Block instance.
	 * @return string
	 */
	public static function render_block( $content, $block, $instance = null ) {
		if ( is_admin() || empty( $block['blockName'] ) || ! wp_is_block_theme() ) {
			return $content;
		}
		$name = $block['blockName'];
		$s    = LayoutGlut_Settings::all();

		// Product card button inside Product Collection / All Products templates.
		if ( $s['shop_enabled'] && $instance instanceof WP_Block && ! empty( $instance->context['postId'] ) && 'product' === get_post_type( $instance->context['postId'] ) ) {
			$is_title  = 'core/post-title' === $name && ! empty( $block['attrs']['__woocommerceNamespace'] );
			$is_button = 'woocommerce/product-button' === $name;
			$position  = $s['shop_position'];
			$id        = (int) $instance->context['postId'];
			if ( ( $is_button && 'after_add_to_cart' === $position ) || ( $is_title && in_array( $position, array( 'before_title', 'after_title' ), true ) ) ) {
				if ( self::shows( $id, 'shop' ) ) {
					$button = self::button( $id );
					return 'before_title' === $position ? $button . $content : $content . $button;
				}
			}
			return $content;
		}

		if ( ! $s['product_enabled'] || ! is_product() ) {
			return $content;
		}
		$id = get_queried_object_id();
		$position = $s['product_position'];
		// Block themes: the preview takes the place of the product image gallery.
		if ( 'replace_image' === $position && 'woocommerce/product-image-gallery' === $name ) {
			return self::shows( $id, 'product' ) ? self::gallery( $id ) : $content;
		}
		$targets  = array(
			'after_add_to_cart' => array( 'woocommerce/add-to-cart-form', 'after' ),
			'before_tabs'       => array( 'woocommerce/product-details', 'before' ),
			'after_tabs'        => array( 'woocommerce/product-details', 'after' ),
		);
		if ( isset( $targets[ $position ] ) && $targets[ $position ][0] === $name && self::shows( $id, 'product' ) ) {
			$section = self::section( $id, array( 'class' => 'lg-pos-' . $position ) );
			return 'before' === $targets[ $position ][1] ? $section . $content : $content . $section;
		}
		return $content;
	}

	/**
	 * [layoutglut_preview product="123" mode="inline|modal|button" text="Preview" heading="…"]
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		global $product;
		$atts = shortcode_atts(
			array(
				'product' => 0,
				'mode'    => '',
				'text'    => '',
				'heading' => null,
				'layout'  => '',
			),
			$atts,
			'layoutglut_preview'
		);
		$id = absint( $atts['product'] );
		if ( ! $id && $product instanceof WC_Product ) {
			$id = $product->get_id();
		}
		if ( ! $id && is_singular( 'product' ) ) {
			$id = get_queried_object_id();
		}
		if ( ! $id || ! self::files( $id ) ) {
			return '';
		}
		if ( 'button' === $atts['mode'] ) {
			return self::button( $id, $atts['text'] );
		}
		return self::section(
			$id,
			array(
				'mode'    => in_array( $atts['mode'], array( 'inline', 'modal' ), true ) ? $atts['mode'] : '',
				'heading' => $atts['heading'],
				'layout'  => in_array( $atts['layout'], array( 'list', 'grid', 'buttons' ), true ) ? $atts['layout'] : '',
				'class'   => 'lg-shortcode',
			)
		);
	}

	/**
	 * File type icon (inline SVG, colored by group).
	 *
	 * @param string $group Group.
	 * @param string $ext   Extension.
	 * @return string
	 */
	public static function icon( $group, $ext ) {
		$label = strtoupper( substr( $ext, 0, 4 ) );
		return '<span class="lg-icon lg-icon-' . esc_attr( $group ) . '" aria-hidden="true"><svg viewBox="0 0 32 40" width="28" height="35"><path d="M4 0h17l11 11v25a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z" fill="currentColor"/><path d="M21 0v7a4 4 0 0 0 4 4h7z" fill="#fff" opacity=".45"/></svg><span class="lg-icon-ext">' . esc_html( $label ) . '</span></span>';
	}

	/**
	 * Gallery items from the product images (featured image first).
	 *
	 * @param int $product_id Product ID.
	 * @return array
	 */
	public static function image_items( $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return array();
		}
		$ids = array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) );
		$out = array();
		foreach ( array_unique( $ids ) as $id ) {
			$full = wp_get_attachment_image_url( $id, 'woocommerce_single' );
			if ( ! $full ) {
				continue;
			}
			$alt   = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
			$out[] = array(
				'key'   => 'img-' . $id,
				'label' => '' !== $alt ? $alt : get_the_title( $id ),
				'src'   => $full,
				'zoom'  => (string) wp_get_attachment_image_url( $id, 'full' ),
				'thumb' => (string) wp_get_attachment_image_url( $id, 'woocommerce_gallery_thumbnail' ),
			);
		}
		return $out;
	}

	/**
	 * Gallery that replaces the product image: one viewer, and one thumbnail strip with the
	 * product images and the preview files together.
	 *
	 * @param int $product_id Product ID.
	 * @return string
	 */
	public static function gallery( $product_id, array $args = array() ) {
		$files = self::files( $product_id );
		if ( ! $files ) {
			return '';
		}
		self::enqueue();

		$s      = LayoutGlut_Settings::all();
		$tpl    = LayoutGlut_Templates::get( 'gallery', $product_id );
		if ( ! empty( $args['tpl'] ) ) {
			$all = LayoutGlut_Templates::all( 'gallery' );
			$tpl = isset( $all[ $args['tpl'] ] ) && LayoutGlut_Templates::usable( 'gallery', $args['tpl'] ) ? $all[ $args['tpl'] ] : $tpl;
		}
		$images = $s['gallery_images'] ? self::image_items( $product_id ) : array();
		$thumbs = array();
		foreach ( $images as $img ) {
			$thumbs[] = sprintf(
				'<li class="lg-li-image"><button type="button" class="lg-thumb lg-thumb-image" data-key="%1$s" data-group="image" data-src="%2$s" data-zoom="%3$s" data-label="%4$s" data-meta="%6$s" aria-pressed="false" aria-label="%4$s"><img src="%5$s" alt="" loading="lazy"><span class="lg-thumb-meta">%6$s</span></button></li>',
				esc_attr( $img['key'] ),
				esc_url( $img['src'] ),
				esc_url( $img['zoom'] ),
				esc_attr( $img['label'] ),
				esc_url( $img['thumb'] ? $img['thumb'] : $img['src'] ),
				esc_attr( __( 'Photo', 'layoutglut' ) )
			);
		}
		$file_thumbs = array();
		foreach ( $files as $file ) {
			$file_thumbs[] = sprintf(
				'<li class="lg-li-file"><button type="button" class="lg-thumb lg-thumb-file" data-key="%1$s" data-group="%2$s" data-label="%5$s" data-meta="%6$s" aria-pressed="false" title="%3$s">%4$s<span class="lg-thumb-label">%5$s</span><span class="lg-thumb-meta">%6$s</span></button></li>',
				esc_attr( $file['key'] ),
				esc_attr( $file['group'] ),
				esc_attr( $file['label'] . ' · ' . strtoupper( $file['ext'] ) ),
				self::icon( $file['group'], $file['ext'] ),
				esc_html( $file['label'] ),
				esc_attr( strtoupper( $file['ext'] ) . ( $file['size'] ? ' · ' . $file['size'] : '' ) )
			);
		}
		// Group labels (Photos / Files) used by the grouped templates.
		if ( $thumbs && $file_thumbs ) {
			array_unshift( $thumbs, '<li class="lg-g-group" aria-hidden="true">' . esc_html__( 'Photos', 'layoutglut' ) . '</li>' );
			array_unshift( $file_thumbs, '<li class="lg-g-group" aria-hidden="true">' . esc_html__( 'Files', 'layoutglut' ) . '</li>' );
		}
		$items = 'files' === $s['gallery_first'] ? array_merge( $file_thumbs, $thumbs ) : array_merge( $thumbs, $file_thumbs );

		// Content parts around the viewer. Every template shows its own combination (CSS).
		$exts = array();
		foreach ( $files as $file ) {
			$exts[ strtoupper( $file['ext'] ) ] = $file['group'];
		}
		$badges = '<div class="lg-g-badges" aria-hidden="true"><span class="lg-g-badge">' . esc_html( sprintf( /* translators: %d: number of files */ _n( '%d file', '%d files', count( $files ), 'layoutglut' ), count( $files ) ) ) . '</span>';
		foreach ( array_slice( $exts, 0, 4, true ) as $ext => $group ) {
			$badges .= '<span class="lg-chip lg-chip-' . esc_attr( $group ) . '">' . esc_html( substr( $ext, 0, 4 ) ) . '</span>';
		}
		$badges .= '</div>';
		$quick   = '';
		foreach ( array_slice( (array) LayoutGlut_Builder::get()['features'], 0, 3 ) as $feature ) {
			$quick .= '<li>' . esc_html( $feature['title'] ) . '</li>';
		}
		$parts = $badges
			. '<div class="lg-stage"></div>'
			. '<div class="lg-g-caption"><b class="lg-g-title"></b><span class="lg-g-meta"></span></div>'
			. '<div class="lg-g-actions"><button type="button" class="lg-g-act" data-act="full">' . esc_html__( 'Full screen', 'layoutglut' ) . '</button><button type="button" class="lg-g-act" data-act="open">' . esc_html__( 'Open in new tab', 'layoutglut' ) . '</button></div>'
			. '<div class="lg-g-progress" aria-hidden="true"><i></i></div>'
			. ( $thumbs && $file_thumbs ? '<div class="lg-gallery-tabs" role="group"><button type="button" class="lg-gtab is-active" data-filter="all">' . esc_html__( 'All', 'layoutglut' ) . '</button><button type="button" class="lg-gtab" data-filter="image">' . esc_html__( 'Photos', 'layoutglut' ) . '</button><button type="button" class="lg-gtab" data-filter="file">' . esc_html__( 'Files', 'layoutglut' ) . '</button></div>' : '' )
			. '<ul class="lg-thumbs" role="list">' . implode( '', $items ) . '</ul>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			. ( $quick ? '<ul class="lg-g-quick">' . $quick . '</ul>' : '' );

		$html = sprintf(
			'<div class="layoutglut lg-section lg-gallery lg-gtpl-%1$s lg-mode-inline" data-layoutglut-product="%2$d" data-mode="inline">%3$s</div>',
			esc_attr( $tpl['id'] ),
			(int) $product_id,
			$parts // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
		);

		/**
		 * HTML of the gallery that replaces the product image.
		 *
		 * @param string $html       HTML.
		 * @param int    $product_id Product ID.
		 */
		return apply_filters( 'layoutglut_gallery_html', $html, $product_id );
	}

	/**
	 * Preview section: heading, file list and (inline mode) the viewer stage.
	 *
	 * @param int   $product_id Product ID.
	 * @param array $args       mode, layout, heading, class.
	 * @return string
	 */
	public static function section( $product_id, array $args = array() ) {
		$files = self::files( $product_id );
		if ( ! $files ) {
			return '';
		}
		self::enqueue();

		$s       = LayoutGlut_Settings::all();
		$tpl     = LayoutGlut_Templates::get( 'product', $product_id );
		if ( ! empty( $args['tpl'] ) ) {
			$all = LayoutGlut_Templates::all( 'product' );
			$tpl = isset( $all[ $args['tpl'] ] ) && LayoutGlut_Templates::usable( 'product', $args['tpl'] ) ? $all[ $args['tpl'] ] : $tpl;
		}
		$mode    = ! empty( $args['mode'] ) ? $args['mode'] : ( $tpl['mode'] ? $tpl['mode'] : $s['product_open_mode'] );
		$layout  = ! empty( $args['layout'] ) ? $args['layout'] : $tpl['layout'];
		$heading = isset( $args['heading'] ) && null !== $args['heading'] ? $args['heading'] : $s['product_heading'];

		ob_start();
		?>
		<div class="layoutglut lg-section lg-tpl-<?php echo esc_attr( $tpl['id'] ); ?> lg-layout-<?php echo esc_attr( $layout ); ?> lg-mode-<?php echo esc_attr( $mode ); ?> <?php echo esc_attr( isset( $args['class'] ) ? $args['class'] : '' ); ?>" data-layoutglut-product="<?php echo esc_attr( $product_id ); ?>" data-mode="<?php echo esc_attr( $mode ); ?>">
			<?php if ( '' !== (string) $heading ) : ?>
				<h3 class="lg-heading"><?php echo esc_html( $heading ); ?></h3>
			<?php endif; ?>
			<ul class="lg-files" role="list">
				<?php foreach ( $files as $i => $file ) : ?>
					<li>
						<button type="button" class="lg-file" data-key="<?php echo esc_attr( $file['key'] ); ?>" data-group="<?php echo esc_attr( $file['group'] ); ?>" data-n="<?php echo esc_attr( $i + 1 ); ?>" aria-pressed="false">
							<?php
							if ( $s['show_icon'] && 'buttons' !== $layout ) {
								echo self::icon( $file['group'], $file['ext'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
							<span class="lg-file-main">
								<span class="lg-file-label"><?php echo esc_html( $file['label'] ); ?></span>
								<span class="lg-file-meta">
									<?php echo esc_html( strtoupper( $file['ext'] ) ); ?>
									<?php if ( $s['show_size'] && $file['size'] ) : ?>
										· <?php echo esc_html( $file['size'] ); ?>
									<?php endif; ?>
								</span>
							</span>
							<span class="lg-file-action"><?php esc_html_e( 'Preview', 'layoutglut' ); ?></span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( 'inline' === $mode ) : ?>
				<div class="lg-stage" hidden></div>
			<?php endif; ?>
		</div>
		<?php
		/**
		 * HTML of a preview section.
		 *
		 * @param string $html       HTML.
		 * @param int    $product_id Product ID.
		 * @param array  $args       Arguments.
		 */
		return apply_filters( 'layoutglut_section_html', ob_get_clean(), $product_id, $args );
	}

	/**
	 * Preview button (opens the popup).
	 *
	 * @param int    $product_id Product ID.
	 * @param string $text       Button text.
	 * @return string
	 */
	public static function button( $product_id, $text = '' ) {
		if ( ! self::files( $product_id ) ) {
			return '';
		}
		self::enqueue();
		$s     = LayoutGlut_Settings::all();
		$files = self::files( $product_id );
		$tpl   = LayoutGlut_Templates::get( self::card_context(), $product_id );
		$text  = '' !== $text ? $text : $s['shop_button_text'];
		$style = $tpl['style'];
		$eye   = '<svg class="lg-eye" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2.7 9.3 1.5 11.4a1.2 1.2 0 0 0 0 1.2C2.7 14.7 6.5 19 12 19s9.3-4.3 10.5-6.4a1.2 1.2 0 0 0 0-1.2C21.3 9.3 17.5 5 12 5zm0 11.5a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-2.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/></svg>';

		// File count and type chips: shown only by the templates that use them (CSS).
		$exts  = array();
		foreach ( $files as $file ) {
			$exts[ $file['ext'] ] = $file['group'];
		}
		$chips = '';
		foreach ( array_slice( $exts, 0, 4, true ) as $ext => $group ) {
			$chips .= '<span class="lg-chip lg-chip-' . esc_attr( $group ) . '">' . esc_html( strtoupper( substr( $ext, 0, 4 ) ) ) . '</span>';
		}
		// Mini file list (names with type chips), used by templates that list the files on the card.
		$mini = '';
		foreach ( array_slice( $files, 0, 3 ) as $file ) {
			$mini .= '<span class="lg-mini-file"><span class="lg-chip lg-chip-' . esc_attr( $file['group'] ) . '">' . esc_html( strtoupper( substr( $file['ext'], 0, 4 ) ) ) . '</span>' . esc_html( $file['label'] ) . '</span>';
		}
		/* translators: %d: number of files */
		$count = sprintf( _n( '%d file', '%d files', count( $files ), 'layoutglut' ), count( $files ) );

		$html = sprintf(
			'<span class="layoutglut lg-card lg-ctpl-%6$s"><button type="button" class="lg-btn lg-btn-%1$s" data-layoutglut-product="%2$d" data-layoutglut-open="modal"%3$s>%4$s%5$s<span class="lg-count" aria-hidden="true">%7$d</span></button><span class="lg-badge-files" aria-hidden="true">%8$s</span><span class="lg-chips" aria-hidden="true">%9$s</span><span class="lg-mini-files" aria-hidden="true">%10$s</span></span>',
			esc_attr( $style ),
			(int) $product_id,
			'icon' === $style ? ' aria-label="' . esc_attr( $text ) . '" title="' . esc_attr( $text ) . '"' : '',
			'link' === $style ? '' : $eye,
			'icon' === $style ? '' : '<span class="lg-btn-text">' . esc_html( $text ) . '</span>',
			esc_attr( $tpl['id'] ),
			count( $files ),
			esc_html( $count ),
			$chips,
			$mini
		);

		/**
		 * HTML of a preview button.
		 *
		 * @param string $html       HTML.
		 * @param int    $product_id Product ID.
		 */
		return apply_filters( 'layoutglut_button_html', $html, $product_id );
	}
}
