<?php
/**
 * Admin menu and the React admin app (same shell as FormGlut).
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin screens.
 */
class LayoutGlut_Admin {

	const PARENT = 'layoutglut-files';

	/**
	 * Instance.
	 *
	 * @var LayoutGlut_Admin|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 *
	 * @return LayoutGlut_Admin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_head', array( $this, 'admin_head' ) );
		add_filter( 'admin_body_class', array( $this, 'body_class' ) );
		add_filter( 'script_loader_tag', array( $this, 'module_tag' ), 10, 2 );
	}

	/**
	 * Admin pages: slug => entry used by the app.
	 *
	 * @return array
	 */
	public static function pages() {
		/**
		 * Pages drawn by the LayoutGlut admin app (slug => page key). Add-on pages register the page
		 * component with the JS filter layoutglut.adminPages.
		 *
		 * @param array $pages Pages.
		 */
		return apply_filters(
			'layoutglut_admin_pages',
			array(
				'layoutglut-files'        => 'files',
				'layoutglut-settings'     => 'settings',
				'layoutglut-tools'        => 'tools',
				'layoutglut-pro-features' => 'pro',
			)
		);
	}

	/**
	 * Current LayoutGlut page slug ('' elsewhere).
	 *
	 * @return string
	 */
	private function current_page() {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return isset( self::pages()[ $page ] ) ? $page : '';
	}

	/**
	 * Menus.
	 *
	 * @return void
	 */
	public function register_menus() {
		$render = array( $this, 'render_app' );

		add_menu_page(
			__( 'LayoutGlut', 'layoutglut' ),
			__( 'LayoutGlut', 'layoutglut' ),
			'edit_products',
			self::PARENT,
			$render,
			'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="#a7aaad" fill-rule="evenodd" d="M5 1h6.5L16 5.5v4.3a5.6 5.6 0 0 0-1.6-.6V7H11V2.6H5.4a.9.9 0 0 0-.9.9v13a.9.9 0 0 0 .9.9h3.4c.2.6.6 1.1 1 1.6H5a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2zM13 8.6a4.2 4.2 0 1 0 0 8.4 4.2 4.2 0 0 0 0-8.4zm0 1.8a2.4 2.4 0 1 1 0 4.8 2.4 2.4 0 0 1 0-4.8zm3.2 5.2l2.6 2.6-1.2 1.2-2.6-2.6zM6 6h3.5v1.5H6zm0 3h3.5v1.5H6z"/></svg>' ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			56
		);
		add_submenu_page( self::PARENT, __( 'Preview Files', 'layoutglut' ), __( 'Preview Files', 'layoutglut' ), 'edit_products', self::PARENT, $render );
		add_submenu_page( self::PARENT, __( 'Global Settings', 'layoutglut' ), __( 'Global Settings', 'layoutglut' ), 'manage_woocommerce', 'layoutglut-settings', $render );
		add_submenu_page( self::PARENT, __( 'Tools', 'layoutglut' ), __( 'Tools', 'layoutglut' ), 'manage_woocommerce', 'layoutglut-tools', $render );

		/**
		 * Add-ons add LayoutGlut pages here (add_submenu_page with this parent, callback
		 * LayoutGlut_Admin::get_instance()->render_app, and list the slug in layoutglut_admin_pages).
		 *
		 * @param string           $parent Parent slug.
		 * @param LayoutGlut_Admin $admin  This class.
		 */
		do_action( 'layoutglut_admin_menu', self::PARENT, $this );

		add_submenu_page(
			apply_filters( 'layoutglut_show_pro_features_menu', ! layoutglut_is_pro_enabled() ) ? self::PARENT : '__layoutglut_hidden',
			__( 'Pro Features', 'layoutglut' ),
			'<span style="color:#fbbf24">' . esc_html__( '⭐ Pro Features', 'layoutglut' ) . '</span>',
			'manage_woocommerce',
			'layoutglut-pro-features',
			$render
		);
	}

	/**
	 * App mount point.
	 *
	 * @return void
	 */
	public function render_app() {
		echo '<div id="layoutglut-root" class="layoutglut-admin"><div class="lg-boot"><span class="spinner is-active"></span></div></div>';
	}

	/**
	 * Admin app assets.
	 *
	 * @param string $hook Hook suffix.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		$page = $this->current_page();
		if ( '' === $page ) {
			return;
		}

		$build = LAYOUTGLUT_PLUGIN_DIR . 'resources/';
		$url   = LAYOUTGLUT_PLUGIN_URL . 'resources/';
		if ( ! file_exists( $build . 'admin.js' ) ) {
			add_action(
				'admin_notices',
				static function () {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'LayoutGlut admin files are missing. Run "npm run build" in the plugin folder.', 'layoutglut' ) . '</p></div>';
				}
			);
			return;
		}

		wp_enqueue_script( 'wp-i18n' );
		wp_enqueue_script( 'wp-hooks' );
		wp_enqueue_script( 'layoutglut-admin', $url . 'admin.js', array( 'react', 'react-dom', 'wp-i18n', 'wp-hooks' ), layoutglut_asset_ver( $build . 'admin.js' ), true );
		wp_set_script_translations( 'layoutglut-admin', 'layoutglut', LAYOUTGLUT_PLUGIN_DIR . 'languages' );
		foreach ( (array) glob( $build . 'assets/*.css' ) as $css ) {
			wp_enqueue_style( 'layoutglut-' . sanitize_key( basename( $css, '.css' ) ), $url . 'assets/' . basename( $css ), array(), layoutglut_asset_ver( $css ) );
		}

		$pages = array();
		foreach ( self::pages() as $slug => $key ) {
			$pages[ $key ] = admin_url( 'admin.php?page=' . $slug );
		}

		$data = array(
			'ajax_url'      => admin_url( 'admin-ajax.php' ),
			'nonce'         => wp_create_nonce( LayoutGlut_Ajax::NONCE ),
			'page'          => self::pages()[ $page ],
			'pages'         => $pages,
			'plugin_url'    => LAYOUTGLUT_PLUGIN_URL,
			'dashboard_url' => admin_url( 'index.php' ),
			'new_product'   => admin_url( 'post-new.php?post_type=product' ),
			'shop_url'      => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url(),
			'pro_enabled'   => layoutglut_is_pro_enabled(),
			'pro_url'       => apply_filters( 'layoutglut_pro_url', 'https://appglut.com/layoutglut-pro/' ),
			'site_public'   => LayoutGlut_Files::site_is_public(),
			'groups'        => LayoutGlut_Files::group_labels(),
			'version'       => LAYOUTGLUT_VERSION,
			'api_version'   => LAYOUTGLUT_EXTEND_API,
			'can_settings'  => current_user_can( 'manage_woocommerce' ),
			/**
			 * Storefront stylesheets loaded into the template previews (add-ons add their template CSS).
			 *
			 * @param string[] $urls Stylesheet URLs.
			 */
			'preview_css'   => array_values( apply_filters( 'layoutglut_preview_css', array(
				LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/viewer.css?ver=' . layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/viewer.css' ),
				LAYOUTGLUT_PLUGIN_URL . 'assets/frontend/page.css?ver=' . layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/frontend/page.css' ),
			) ) ),
			'preview_vars'  => LayoutGlut_Frontend::inline_css(),
			'demo_image'    => LAYOUTGLUT_PLUGIN_URL . 'assets/images/demo-product.svg',
			'builder_icons' => LayoutGlut_Builder::icons(),
		);

		/**
		 * Data the admin app reads from window.layoutglut_admin.
		 *
		 * @param array  $data Data.
		 * @param string $page Page slug.
		 */
		wp_localize_script( 'layoutglut-admin', 'layoutglut_admin', apply_filters( 'layoutglut_admin_localize_data', $data, $page ) );

		/**
		 * Enqueue add-on scripts for a LayoutGlut admin page; make them depend on 'layoutglut-admin'
		 * and list module scripts in layoutglut_module_script_handles.
		 *
		 * @param string $page   Page slug.
		 * @param string $handle App script handle.
		 */
		do_action( 'layoutglut_admin_enqueue_scripts', $page, 'layoutglut-admin' );
	}

	/**
	 * Load the app (and add-on module scripts) as ES modules.
	 *
	 * @param string $tag    Tag.
	 * @param string $handle Handle.
	 * @return string
	 */
	public function module_tag( $tag, $handle ) {
		$handles = apply_filters( 'layoutglut_module_script_handles', array( 'layoutglut-admin' ) );
		if ( in_array( $handle, $handles, true ) && false === strpos( $tag, 'type="module"' ) ) {
			$tag = str_replace( '<script ', '<script type="module" ', $tag );
		}
		return $tag;
	}

	/**
	 * Full-screen app shell on LayoutGlut pages (like FormGlut).
	 *
	 * @return void
	 */
	public function admin_head() {
		if ( '' === $this->current_page() ) {
			return;
		}
		?>
		<style>
			#adminmenumain, #wpadminbar, #wpfooter, .update-nag, .notice:not(.lg-keep), #screen-meta-links { display: none !important; }
			html.wp-toolbar { padding-top: 0 !important; }
			#wpcontent { margin-left: 0 !important; padding-left: 0 !important; }
			#wpbody-content { padding-bottom: 0 !important; }
			#wpbody { padding-top: 0 !important; }
			.lg-boot { display: flex; align-items: center; justify-content: center; min-height: 60vh; }
		</style>
		<?php
	}

	/**
	 * Body class.
	 *
	 * @param string $classes Classes.
	 * @return string
	 */
	public function body_class( $classes ) {
		return '' !== $this->current_page() ? $classes . ' layoutglut-app' : $classes;
	}
}
