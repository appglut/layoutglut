<?php
/**
 * Block themes: replace WooCommerce's block templates (single product, shop, product archives and
 * product search) with a LayoutGlut template. The theme's header and footer template parts stay;
 * between them LayoutGlut prints the classic WooCommerce content, so the page designs, card designs
 * and every classic WooCommerce hook work on block themes the same way they do on classic themes.
 *
 * The Site Editor is not touched: the replacement only happens while the front end resolves its
 * template, so turning the setting off brings the theme's templates back unchanged.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block template takeover.
 */
class LayoutGlut_Block_Templates {

	const BLOCK = 'layoutglut/woocommerce-content';

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_block' ) );
		add_filter( 'get_block_templates', array( __CLASS__, 'replace' ), 999, 3 );
	}

	/**
	 * Whether this site uses LayoutGlut templates for the given page type on a block theme.
	 *
	 * @param string $type product|shop|archive|search.
	 * @return bool
	 */
	public static function enabled_for( $type ) {
		return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme()
			&& in_array( $type, (array) LayoutGlut_Settings::get( 'block_templates', array() ), true );
	}

	/**
	 * Server rendered block that prints the WooCommerce content.
	 *
	 * @return void
	 */
	public static function register_block() {
		register_block_type(
			self::BLOCK,
			array(
				'api_version'     => 2,
				'title'           => __( 'LayoutGlut WooCommerce content', 'layoutglut' ),
				'category'        => 'woocommerce',
				'render_callback' => array( __CLASS__, 'render' ),
				'supports'        => array(
					'inserter' => false,
					'html'     => false,
				),
			)
		);
	}

	/**
	 * Page type of the current request that LayoutGlut takes over, or ''.
	 *
	 * @return string
	 */
	private static function current_type() {
		if ( ! function_exists( 'is_woocommerce' ) ) {
			return '';
		}
		if ( is_product() ) {
			$id = get_queried_object_id();
			// Products without preview files keep the theme's own template.
			return self::enabled_for( 'product' ) && LayoutGlut_Frontend::shows( $id, 'product' ) ? 'product' : '';
		}
		if ( is_search() && 'product' === get_query_var( 'post_type' ) ) {
			return self::enabled_for( 'search' ) ? 'search' : '';
		}
		if ( is_shop() ) {
			return self::enabled_for( 'shop' ) ? 'shop' : '';
		}
		if ( is_product_taxonomy() ) {
			return self::enabled_for( 'archive' ) ? 'archive' : '';
		}
		return '';
	}

	/**
	 * Swap the resolved front end template for the LayoutGlut one.
	 *
	 * @param WP_Block_Template[] $templates     Templates.
	 * @param array               $query         Query (slug__in holds the template hierarchy).
	 * @param string              $template_type wp_template|wp_template_part.
	 * @return WP_Block_Template[]
	 */
	public static function replace( $templates, $query, $template_type ) {
		if ( 'wp_template' !== $template_type || empty( $query['slug__in'] ) || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! did_action( 'template_redirect' ) ) {
			return $templates;
		}
		$type = self::current_type();
		if ( '' === $type ) {
			return $templates;
		}
		$slug = reset( $query['slug__in'] );

		$template                 = new WP_Block_Template();
		$template->id             = 'layoutglut//' . $slug;
		$template->theme          = get_stylesheet();
		$template->slug           = $slug;
		$template->type           = 'wp_template';
		$template->source         = 'plugin';
		$template->origin         = 'plugin';
		$template->status         = 'publish';
		$template->title          = __( 'LayoutGlut', 'layoutglut' );
		$template->description    = '';
		$template->has_theme_file = false;
		$template->is_custom      = false;
		$template->content        = self::content( $type );

		if ( 'product' === $type ) {
			self::product_support();
		}

		return array( $template );
	}

	/**
	 * Template markup: theme header, LayoutGlut content, theme footer.
	 *
	 * @param string $type Page type.
	 * @return string
	 */
	private static function content( $type ) {
		$content = '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->'
			. '<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} --><main class="wp-block-group has-global-padding">'
			. '<!-- wp:' . self::BLOCK . ' /-->'
			. '</main><!-- /wp:group -->'
			. '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->';

		/**
		 * Block markup of the LayoutGlut template on block themes. Keep the
		 * layoutglut/woocommerce-content block: it prints the page.
		 *
		 * @param string $content Block markup.
		 * @param string $type    product|shop|archive|search.
		 */
		return apply_filters( 'layoutglut_block_template_content', $content, $type );
	}

	/**
	 * WooCommerce only loads its gallery scripts (zoom, lightbox, slider) for themes that declare
	 * support, which block themes do not do. The classic product images need them.
	 *
	 * @return void
	 */
	private static function product_support() {
		/**
		 * Gallery features added on product pages that use the LayoutGlut template.
		 *
		 * @param string[] $features Theme features.
		 */
		$features = apply_filters( 'layoutglut_block_template_gallery_support', array( 'wc-product-gallery-zoom', 'wc-product-gallery-lightbox', 'wc-product-gallery-slider' ) );
		foreach ( (array) $features as $feature ) {
			if ( ! current_theme_supports( $feature ) ) {
				add_theme_support( $feature );
			}
		}
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'product_scripts' ), 20 );
	}

	/**
	 * WooCommerce skips its single product scripts (tabs, variations, gallery) on block themes;
	 * the classic product markup printed here needs them.
	 *
	 * @return void
	 */
	public static function product_scripts() {
		$scripts = array(
			'wc-product-gallery-zoom'     => array( 'wc-zoom', 'zoom' ),
			'wc-product-gallery-slider'   => array( 'wc-flexslider', 'flexslider' ),
			'wc-product-gallery-lightbox' => array( 'wc-photoswipe-ui-default', 'photoswipe-ui-default' ),
		);
		foreach ( $scripts as $feature => $handles ) {
			if ( current_theme_supports( $feature ) ) {
				self::enqueue_first( $handles );
			}
		}
		if ( current_theme_supports( 'wc-product-gallery-lightbox' ) ) {
			wp_enqueue_style( 'photoswipe-default-skin' );
			if ( ! has_action( 'wp_footer', 'woocommerce_photoswipe' ) ) {
				add_action( 'wp_footer', 'woocommerce_photoswipe' );
			}
		}
		self::enqueue_first( array( 'wc-single-product' ) );
	}

	/**
	 * Enqueue the first registered script handle (WooCommerce renamed some handles).
	 *
	 * @param string[] $handles Handles.
	 * @return void
	 */
	private static function enqueue_first( array $handles ) {
		foreach ( $handles as $handle ) {
			if ( wp_script_is( $handle, 'registered' ) ) {
				wp_enqueue_script( $handle );
				return;
			}
		}
	}

	/**
	 * Print the classic WooCommerce content of the current page.
	 *
	 * @return string
	 */
	public static function render() {
		if ( is_admin() || ! function_exists( 'woocommerce_content' ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return '';
		}
		self::styles();

		ob_start();
		woocommerce_breadcrumb();
		woocommerce_content();
		$html = ob_get_clean();

		return '<div class="layoutglut-wc-content woocommerce alignwide">' . $html . '</div>';
	}

	/**
	 * Small layout fixes for classic WooCommerce markup inside a block theme.
	 *
	 * @return void
	 */
	private static function styles() {
		if ( wp_style_is( 'layoutglut-block-template', 'enqueued' ) ) {
			return;
		}
		wp_register_style( 'layoutglut-block-template', false, array(), LAYOUTGLUT_VERSION );
		wp_add_inline_style(
			'layoutglut-block-template',
			'.layoutglut-wc-content{padding-block:var(--wp--preset--spacing--50,2.5rem);box-sizing:border-box}'
			. '.layoutglut-wc-content .woocommerce-breadcrumb{margin-bottom:1.5em}'
			. '.layoutglut-wc-content ul.products{padding-left:0}'
			. '.layoutglut-wc-content .page-title{margin-top:0}'
		);
		wp_enqueue_style( 'layoutglut-block-template' );
	}
}
