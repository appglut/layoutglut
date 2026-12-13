<?php
/**
 * AJAX endpoints: the viewer's file list (public) and the admin app.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * AJAX handlers.
 */
class LayoutGlut_Ajax {

	const NONCE = 'layoutglut_admin';

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_ajax_layoutglut_files', array( __CLASS__, 'files' ) );
		add_action( 'wp_ajax_nopriv_layoutglut_files', array( __CLASS__, 'files' ) );

		$admin = array(
			'get_settings'    => 'get_settings',
			'save_settings'   => 'save_settings',
			'reset_settings'  => 'reset_settings',
			'get_builder'     => 'get_builder',
			'save_builder'    => 'save_builder',
			'reset_builder'   => 'reset_builder',
			'list_products'   => 'list_products',
			'search_products' => 'search_products',
			'toggle_file'     => 'toggle_file',
			'system_status'   => 'system_status',
			'export'          => 'export_data',
			'import'          => 'import_data',
			'delete_all'      => 'delete_all',
		);
		foreach ( $admin as $action => $method ) {
			add_action( 'wp_ajax_layoutglut_' . $action, array( __CLASS__, $method ) );
		}
	}

	/**
	 * Files of a product for the viewer. Public: a page cache cannot make tokens stale, because the
	 * viewer asks for them when it opens.
	 *
	 * @return void
	 */
	public static function files() {
		$product_id = isset( $_REQUEST['product_id'] ) ? absint( $_REQUEST['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$product    = $product_id ? wc_get_product( $product_id ) : null;
		if ( ! $product ) {
			wp_send_json_error( array( 'message' => __( 'Product not found.', 'layoutglut' ) ), 404 );
		}

		$response = array(
			'product' => array(
				'id'    => $product_id,
				'name'  => $product->get_name(),
				'url'   => get_permalink( $product_id ),
				'price' => html_entity_decode( wp_strip_all_tags( wc_price( (float) wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' ),
			),
			'files'   => LayoutGlut_Files::for_viewer( $product_id ),
		);

		/**
		 * Viewer response for a product (LayoutGlut Pro adds the buy box, limits and watermark).
		 *
		 * @param array      $response Response.
		 * @param WC_Product $product  Product.
		 */
		$response = apply_filters( 'layoutglut_viewer_response', $response, $product );

		nocache_headers();
		wp_send_json_success( $response );
	}

	/**
	 * Check the admin nonce and capability.
	 *
	 * @param string $cap Capability.
	 * @return void
	 */
	private static function guard( $cap = 'manage_woocommerce' ) {
		if ( ! check_ajax_referer( self::NONCE, 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Your session expired. Reload the page.', 'layoutglut' ) ), 403 );
		}
		if ( ! current_user_can( $cap ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'layoutglut' ) ), 403 );
		}
	}

	/**
	 * JSON body field.
	 *
	 * @param string $key Key.
	 * @return mixed
	 */
	private static function json_param( $key ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- checked in guard(), sanitised by the caller.
		$val = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		return is_array( $val ) ? $val : array();
	}

	/**
	 * Settings and their schema.
	 *
	 * @return void
	 */
	public static function get_settings() {
		self::guard();
		wp_send_json_success(
			array(
				'settings' => LayoutGlut_Settings::all(),
				'schema'   => LayoutGlut_Settings::schema(),
			)
		);
	}

	/**
	 * Page builder values and spec.
	 *
	 * @return void
	 */
	public static function get_builder() {
		self::guard();
		wp_send_json_success(
			array_merge(
				LayoutGlut_Builder::for_admin(),
				array(
					'template'  => LayoutGlut_Settings::get( 'page_template' ),
					'templates' => LayoutGlut_Templates::for_admin( 'page' ),
					'position'  => LayoutGlut_Settings::get( 'product_position' ),
				)
			)
		);
	}

	/**
	 * Save the page builder (and the chosen design).
	 *
	 * @return void
	 */
	public static function save_builder() {
		self::guard();
		$tpl    = isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		$values = LayoutGlut_Builder::save( self::json_param( 'values' ), $tpl );
		if ( '' !== $tpl ) {
			LayoutGlut_Settings::save( array( 'page_template' => $tpl ) );
		}
		wp_send_json_success(
			array(
				'values'   => $values,
				'template' => LayoutGlut_Settings::get( 'page_template' ),
				'position' => LayoutGlut_Settings::get( 'product_position' ),
			)
		);
	}

	/**
	 * Restore the page builder defaults.
	 *
	 * @return void
	 */
	public static function reset_builder() {
		self::guard();
		$tpl = isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in guard().
		wp_send_json_success( array( 'values' => LayoutGlut_Builder::reset( $tpl ) ) );
	}

	/**
	 * Save settings.
	 *
	 * @return void
	 */
	public static function save_settings() {
		self::guard();
		$settings = LayoutGlut_Settings::save( self::json_param( 'settings' ) );
		wp_send_json_success( array( 'settings' => $settings ) );
	}

	/**
	 * Restore default settings.
	 *
	 * @return void
	 */
	public static function reset_settings() {
		self::guard();
		wp_send_json_success( array( 'settings' => LayoutGlut_Settings::reset() ) );
	}

	/**
	 * Products with preview files.
	 *
	 * @return void
	 */
	public static function list_products() {
		self::guard( 'edit_products' );
		$rows   = array();
		$counts = array_fill_keys( array_keys( LayoutGlut_Files::group_labels() ), 0 );
		$totals = array(
			'products'  => 0,
			'files'     => 0,
			'hidden'    => 0,
			'protected' => 0,
		);
		$is_pro = layoutglut_is_pro_enabled();

		foreach ( LayoutGlut_Files::product_ids() as $id ) {
			$product = wc_get_product( $id );
			if ( ! $product ) {
				continue;
			}
			$files = array();
			foreach ( LayoutGlut_Files::resolved( $id ) as $file ) {
				$visible = $file['enabled'] && '' !== $file['group'] && ( $is_pro || ! $file['protected'] );
				$files[] = array(
					'key'       => $file['key'],
					'label'     => $file['label'],
					'ext'       => $file['ext'],
					'group'     => $file['group'],
					'source'    => $file['source'],
					'enabled'   => $file['enabled'],
					'protected' => $file['protected'],
					'visible'   => $visible,
					'size'      => $file['size'] ? size_format( $file['size'] ) : '',
				);
				++$totals['files'];
				if ( $file['group'] && isset( $counts[ $file['group'] ] ) ) {
					++$counts[ $file['group'] ];
				}
				if ( ! $visible ) {
					++$totals['hidden'];
				}
				if ( $file['protected'] ) {
					++$totals['protected'];
				}
			}
			++$totals['products'];
			$display = LayoutGlut_Files::display( $id );
			$image   = wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' );
			$row     = array(
				'id'      => $id,
				'name'    => $product->get_name(),
				'status'  => $product->get_status(),
				'sku'     => $product->get_sku(),
				'image'   => $image ? $image : wc_placeholder_img_src( 'thumbnail' ),
				'edit'    => get_edit_post_link( $id, 'raw' ) . '#layoutglut-files',
				'view'    => get_permalink( $id ),
				'files'   => $files,
				'display' => $display,
				'views'   => null,
			);

			/**
			 * One row of the Preview Files table (LayoutGlut Pro adds view counts).
			 *
			 * @param array      $row     Row.
			 * @param WC_Product $product Product.
			 */
			$rows[] = apply_filters( 'layoutglut_admin_product_row', $row, $product );
		}

		wp_send_json_success(
			array(
				'rows'   => $rows,
				'counts' => $counts,
				'totals' => $totals,
			)
		);
	}

	/**
	 * Search products (Add Preview picker).
	 *
	 * @return void
	 */
	public static function search_products() {
		self::guard( 'edit_products' );
		$term  = isset( $_POST['term'] ) ? sanitize_text_field( wp_unslash( $_POST['term'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				's'              => $term,
				'posts_per_page' => 20,
				'fields'         => 'ids',
				'orderby'        => '' === $term ? 'date' : 'relevance',
			)
		);
		$out = array();
		foreach ( $query->posts as $id ) {
			$product = wc_get_product( $id );
			if ( ! $product ) {
				continue;
			}
			$out[] = array(
				'id'           => $id,
				'name'         => $product->get_name(),
				'downloadable' => $product->is_downloadable(),
				'downloads'    => count( $product->get_downloads() ),
				'has_preview'  => (bool) LayoutGlut_Files::items( $id ),
				'edit'         => get_edit_post_link( $id, 'raw' ) . '#layoutglut-files',
			);
		}
		wp_send_json_success( array( 'products' => $out ) );
	}

	/**
	 * Show / hide one file from the Preview Files table.
	 *
	 * @return void
	 */
	public static function toggle_file() {
		self::guard( 'edit_products' );
		$id      = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$key     = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$enabled = ! empty( $_POST['enabled'] ) && 'false' !== $_POST['enabled']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'layoutglut' ) ), 403 );
		}
		$items = LayoutGlut_Files::items( $id );
		foreach ( $items as &$item ) {
			if ( $item['key'] === $key ) {
				$item['enabled'] = $enabled;
			}
		}
		unset( $item );
		LayoutGlut_Files::save_items( $id, $items );
		wp_send_json_success();
	}

	/**
	 * System status for the Tools screen.
	 *
	 * @return void
	 */
	public static function system_status() {
		self::guard();
		$uploads   = wp_get_upload_dir();
		$wc_dir    = trailingslashit( $uploads['basedir'] ) . 'woocommerce_uploads';
		$method    = get_option( 'woocommerce_file_download_method', 'force' );
		$items     = array(
			array(
				'label' => __( 'LayoutGlut', 'layoutglut' ),
				'value' => LAYOUTGLUT_VERSION,
				'ok'    => true,
			),
			array(
				'label' => __( 'LayoutGlut Pro', 'layoutglut' ),
				'value' => layoutglut_is_pro_enabled() ? ( defined( 'LAYOUTGLUT_PRO_VERSION' ) ? LAYOUTGLUT_PRO_VERSION : __( 'Active', 'layoutglut' ) ) : __( 'Not installed', 'layoutglut' ),
				'ok'    => layoutglut_is_pro_enabled() ? true : null,
			),
			array(
				'label' => __( 'WooCommerce', 'layoutglut' ),
				'value' => defined( 'WC_VERSION' ) ? WC_VERSION : '—',
				'ok'    => defined( 'WC_VERSION' ),
			),
			array(
				'label' => __( 'WordPress', 'layoutglut' ),
				'value' => get_bloginfo( 'version' ),
				'ok'    => true,
			),
			array(
				'label' => __( 'PHP', 'layoutglut' ),
				'value' => PHP_VERSION,
				'ok'    => version_compare( PHP_VERSION, '7.4', '>=' ),
			),
			array(
				'label' => __( 'Theme type', 'layoutglut' ),
				'value' => wp_is_block_theme() ? __( 'Block theme', 'layoutglut' ) : __( 'Classic theme', 'layoutglut' ),
				'ok'    => true,
			),
			array(
				'label' => __( 'Site reachable by the Google viewer', 'layoutglut' ),
				'value' => LayoutGlut_Files::site_is_public() ? __( 'Yes', 'layoutglut' ) : __( 'No — local or private site', 'layoutglut' ),
				'ok'    => LayoutGlut_Files::site_is_public() ? true : ( layoutglut_is_pro_enabled() ? null : false ),
				'help'  => LayoutGlut_Files::site_is_public() ? '' : __( 'Google must download the file to show it. On a local site, PDF and Office previews only work with LayoutGlut Pro.', 'layoutglut' ),
			),
			array(
				'label' => __( 'WooCommerce downloads folder', 'layoutglut' ),
				'value' => is_dir( $wc_dir ) ? ( file_exists( $wc_dir . '/.htaccess' ) ? __( 'Protected', 'layoutglut' ) : __( 'Exists, no .htaccess', 'layoutglut' ) ) : __( 'Not created yet', 'layoutglut' ),
				'ok'    => is_dir( $wc_dir ) ? file_exists( $wc_dir . '/.htaccess' ) : null,
			),
			array(
				'label' => __( 'File download method', 'layoutglut' ),
				'value' => $method,
				'ok'    => true,
			),
			array(
				'label' => __( 'Max upload size', 'layoutglut' ),
				'value' => size_format( wp_max_upload_size() ),
				'ok'    => true,
			),
		);

		/**
		 * System status rows (label, value, ok: true|false|null, help).
		 *
		 * @param array $items Rows.
		 */
		wp_send_json_success( array( 'items' => apply_filters( 'layoutglut_system_status', $items ) ) );
	}

	/**
	 * Export settings and product preview files as JSON.
	 *
	 * @return void
	 */
	public static function export_data() {
		self::guard();
		$products = array();
		foreach ( LayoutGlut_Files::product_ids() as $id ) {
			$products[] = array(
				'id'      => $id,
				'sku'     => get_post_meta( $id, '_sku', true ),
				'files'   => LayoutGlut_Files::items( $id ),
				'display' => LayoutGlut_Files::display( $id ),
			);
		}
		wp_send_json_success(
			array(
				'plugin'   => 'layoutglut',
				'version'  => LAYOUTGLUT_VERSION,
				'site'     => home_url(),
				'date'     => gmdate( 'c' ),
				'settings' => LayoutGlut_Settings::all(),
				'products' => $products,
			)
		);
	}

	/**
	 * Import a JSON export.
	 *
	 * @return void
	 */
	public static function import_data() {
		self::guard();
		$data = self::json_param( 'data' );
		if ( empty( $data['plugin'] ) || 'layoutglut' !== $data['plugin'] ) {
			wp_send_json_error( array( 'message' => __( 'This is not a LayoutGlut export file.', 'layoutglut' ) ) );
		}
		$what     = self::json_param( 'what' );
		$imported = array(
			'settings' => false,
			'products' => 0,
			'skipped'  => 0,
		);
		if ( in_array( 'settings', $what, true ) && ! empty( $data['settings'] ) && is_array( $data['settings'] ) ) {
			LayoutGlut_Settings::save( $data['settings'] );
			$imported['settings'] = true;
		}
		if ( in_array( 'products', $what, true ) && ! empty( $data['products'] ) && is_array( $data['products'] ) ) {
			foreach ( $data['products'] as $p ) {
				$id = 0;
				if ( ! empty( $p['sku'] ) ) {
					$id = (int) wc_get_product_id_by_sku( sanitize_text_field( $p['sku'] ) );
				}
				if ( ! $id && ! empty( $p['id'] ) && 'product' === get_post_type( (int) $p['id'] ) ) {
					$id = (int) $p['id'];
				}
				if ( ! $id || ! current_user_can( 'edit_post', $id ) || empty( $p['files'] ) || ! is_array( $p['files'] ) ) {
					++$imported['skipped'];
					continue;
				}
				LayoutGlut_Files::save_items( $id, $p['files'] );
				if ( ! empty( $p['display'] ) && is_array( $p['display'] ) ) {
					$display = array();
					foreach ( array( 'product', 'shop' ) as $where ) {
						$v                 = isset( $p['display'][ $where ] ) ? sanitize_key( $p['display'][ $where ] ) : 'default';
						$display[ $where ] = in_array( $v, array( 'default', 'show', 'hide' ), true ) ? $v : 'default';
					}
					update_post_meta( $id, LayoutGlut_Files::META_DISPLAY, $display );
				}
				++$imported['products'];
			}
		}
		wp_send_json_success( $imported );
	}

	/**
	 * Remove preview files from every product.
	 *
	 * @return void
	 */
	public static function delete_all() {
		self::guard();
		$count = 0;
		foreach ( LayoutGlut_Files::product_ids() as $id ) {
			delete_post_meta( $id, LayoutGlut_Files::META );
			delete_post_meta( $id, LayoutGlut_Files::META_DISPLAY );
			++$count;
		}
		/**
		 * All preview data was removed (Tools › Delete all preview files).
		 */
		do_action( 'layoutglut_deleted_all' );
		wp_send_json_success( array( 'products' => $count ) );
	}
}
