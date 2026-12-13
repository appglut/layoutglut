<?php
/**
 * "File Preview" box on the product edit screen.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product metabox.
 */
class LayoutGlut_Metabox {

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add' ) );
		add_action( 'woocommerce_process_product_meta', array( __CLASS__, 'save' ), 20 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Register the box.
	 *
	 * @return void
	 */
	public static function add() {
		add_meta_box( 'layoutglut-files', __( 'File Preview — LayoutGlut', 'layoutglut' ), array( __CLASS__, 'render' ), 'product', 'normal', 'high' );
	}

	/**
	 * Scripts on the product screen.
	 *
	 * @param string $hook Admin page.
	 * @return void
	 */
	public static function assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'product' !== get_post_type() ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'layoutglut-metabox', LAYOUTGLUT_PLUGIN_URL . 'assets/admin/metabox.css', array(), layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/admin/metabox.css' ) );
		wp_enqueue_script( 'layoutglut-metabox', LAYOUTGLUT_PLUGIN_URL . 'assets/admin/metabox.js', array( 'jquery', 'jquery-ui-sortable' ), layoutglut_asset_ver( LAYOUTGLUT_PLUGIN_DIR . 'assets/admin/metabox.js' ), true );
		wp_localize_script(
			'layoutglut-metabox',
			'layoutglutMetabox',
			array(
				'extensions' => LayoutGlut_Files::extensions(),
				'i18n'       => array(
					'choose'      => __( 'Choose a preview file', 'layoutglut' ),
					'use'         => __( 'Use this file', 'layoutglut' ),
					'unsupported' => __( 'This file type cannot be previewed.', 'layoutglut' ),
					'none'        => __( 'No file chosen', 'layoutglut' ),
				),
			)
		);
	}

	/**
	 * Box markup.
	 *
	 * @param WP_Post $post Product post.
	 * @return void
	 */
	public static function render( $post ) {
		$product   = wc_get_product( $post->ID );
		$downloads = $product ? $product->get_downloads() : array();
		$items     = LayoutGlut_Files::items( $post->ID );
		$display   = LayoutGlut_Files::display( $post->ID );
		$resolved  = array();
		foreach ( LayoutGlut_Files::resolved( $post->ID ) as $file ) {
			$resolved[ $file['key'] ] = $file;
		}
		$is_pro = layoutglut_is_pro_enabled();

		wp_nonce_field( 'layoutglut_save_files', 'layoutglut_files_nonce' );

		$download_options = array();
		foreach ( $downloads as $id => $download ) {
			$download_options[ $id ] = $download->get_name() ? $download->get_name() : basename( (string) $download->get_file() );
		}
		?>
		<div class="lg-mb">
			<p class="lg-mb-intro">
				<?php esc_html_e( 'Choose the files customers can preview. Use one of the product\'s downloadable files, a file from the media library (e.g. a free sample) or a link.', 'layoutglut' ); ?>
			</p>

			<?php if ( ! $is_pro && ! LayoutGlut_Files::site_is_public() ) : ?>
				<div class="lg-mb-note lg-mb-warn">
					<?php esc_html_e( 'This site is not reachable from the internet (localhost / .local), so the Google Docs viewer cannot load PDF and Office files here. PDF, DOCX, Excel, CSV, text, images, video and audio still preview on your own site; PowerPoint and old DOC files need a public site.', 'layoutglut' ); ?>
				</div>
			<?php endif; ?>

			<table class="lg-mb-table widefat">
				<thead>
					<tr>
						<th class="lg-col-sort"></th>
						<th class="lg-col-source"><?php esc_html_e( 'Source', 'layoutglut' ); ?></th>
						<th class="lg-col-file"><?php esc_html_e( 'File', 'layoutglut' ); ?></th>
						<th class="lg-col-label"><?php esc_html_e( 'Label shown to customers', 'layoutglut' ); ?></th>
						<th class="lg-col-on"><?php esc_html_e( 'Show', 'layoutglut' ); ?></th>
						<th class="lg-col-del"></th>
					</tr>
				</thead>
				<tbody class="lg-mb-rows">
					<?php
					foreach ( $items as $i => $item ) {
						self::row( $i, $item, $download_options, isset( $resolved[ $item['key'] ] ) ? $resolved[ $item['key'] ] : null, $is_pro );
					}
					?>
				</tbody>
			</table>

			<p class="lg-mb-empty" <?php echo $items ? 'hidden' : ''; ?>><?php esc_html_e( 'No preview files yet.', 'layoutglut' ); ?></p>

			<p class="lg-mb-actions">
				<button type="button" class="button button-primary lg-mb-add"><?php esc_html_e( '+ Add preview file', 'layoutglut' ); ?></button>
				<?php if ( $download_options ) : ?>
					<button type="button" class="button lg-mb-add-downloads"><?php esc_html_e( 'Add all downloadable files', 'layoutglut' ); ?></button>
				<?php endif; ?>
			</p>
			<?php if ( $product && $product->is_downloadable() && ! $download_options ) : ?>
				<p class="description"><?php esc_html_e( 'Downloadable files appear here after the product is saved.', 'layoutglut' ); ?></p>
			<?php endif; ?>

			<div class="lg-mb-display">
				<label>
					<?php esc_html_e( 'Product page', 'layoutglut' ); ?>
					<select name="layoutglut_display[product]">
						<?php self::display_options( $display['product'] ); ?>
					</select>
				</label>
				<label>
					<?php esc_html_e( 'Shop / archive cards', 'layoutglut' ); ?>
					<select name="layoutglut_display[shop]">
						<?php self::display_options( $display['shop'] ); ?>
					</select>
				</label>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=layoutglut-settings' ) ); ?>" target="_blank"><?php esc_html_e( 'Global settings', 'layoutglut' ); ?></a>
			</div>

			<?php
			/**
			 * More product preview options (LayoutGlut Pro adds per-product limits here).
			 *
			 * @param WC_Product|false $product Product.
			 */
			do_action( 'layoutglut_metabox_after', $product );
			?>

			<script type="text/html" id="tmpl-layoutglut-row">
				<?php self::row( '__i__', array( 'key' => '', 'source' => $download_options ? 'download' : 'media', 'ref' => '', 'label' => '', 'enabled' => true ), $download_options, null, $is_pro ); ?>
			</script>
		</div>
		<?php
	}

	/**
	 * Default / show / hide options.
	 *
	 * @param string $current Current value.
	 * @return void
	 */
	private static function display_options( $current ) {
		$opts = array(
			'default' => __( 'Use global setting', 'layoutglut' ),
			'show'    => __( 'Always show', 'layoutglut' ),
			'hide'    => __( 'Hide', 'layoutglut' ),
		);
		foreach ( $opts as $value => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $label ) );
		}
	}

	/**
	 * One file row.
	 *
	 * @param int|string $i         Row index.
	 * @param array      $item      Stored item.
	 * @param array      $downloads Download id => name.
	 * @param array|null $file      Resolved file.
	 * @param bool       $is_pro    Pro active.
	 * @return void
	 */
	private static function row( $i, array $item, array $downloads, $file, $is_pro ) {
		$name   = 'layoutglut_files[' . $i . ']';
		$source = $item['source'];
		$notice = '';
		if ( $file ) {
			if ( '' === $file['group'] ) {
				$notice = __( 'This file type cannot be previewed.', 'layoutglut' );
			} elseif ( $file['protected'] && ! $is_pro && ! in_array( $file['group'], array( 'image', 'video', 'audio' ), true ) ) {
				$notice = __( 'This file is in the protected WooCommerce downloads folder. The free Google viewer needs a public file: upload a sample file to the media library, or use LayoutGlut Pro (secure on-site viewer).', 'layoutglut' );
			} elseif ( $file['protected'] && ! $is_pro ) {
				$notice = __( 'This file is in the protected WooCommerce downloads folder and is not shown. Upload a sample to the media library, or use LayoutGlut Pro.', 'layoutglut' );
			}
		} elseif ( '' !== $item['ref'] ) {
			$notice = __( 'File not found. It may have been removed from the product.', 'layoutglut' );
		}
		$media_name = '';
		if ( 'media' === $source && $item['ref'] ) {
			$media_name = basename( (string) get_attached_file( (int) $item['ref'] ) );
		}
		?>
		<tr class="lg-mb-row" data-source="<?php echo esc_attr( $source ); ?>">
			<td class="lg-col-sort"><span class="lg-handle dashicons dashicons-menu" title="<?php esc_attr_e( 'Drag to reorder', 'layoutglut' ); ?>"></span>
				<input type="hidden" name="<?php echo esc_attr( $name ); ?>[key]" value="<?php echo esc_attr( $item['key'] ); ?>">
			</td>
			<td class="lg-col-source">
				<select class="lg-source" name="<?php echo esc_attr( $name ); ?>[source]">
					<?php if ( $downloads || 'download' === $source ) : ?>
						<option value="download" <?php selected( $source, 'download' ); ?>><?php esc_html_e( 'Downloadable file', 'layoutglut' ); ?></option>
					<?php endif; ?>
					<option value="media" <?php selected( $source, 'media' ); ?>><?php esc_html_e( 'Media library', 'layoutglut' ); ?></option>
					<option value="url" <?php selected( $source, 'url' ); ?>><?php esc_html_e( 'Link (URL)', 'layoutglut' ); ?></option>
				</select>
			</td>
			<td class="lg-col-file">
				<div class="lg-src lg-src-download">
					<select class="lg-ref" data-for="download" name="<?php echo esc_attr( 'download' === $source ? $name . '[ref]' : '' ); ?>">
						<?php foreach ( $downloads as $id => $label ) : ?>
							<option value="<?php echo esc_attr( $id ); ?>" <?php selected( 'download' === $source ? $item['ref'] : '', $id ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="lg-src lg-src-media">
					<input type="hidden" class="lg-ref" data-for="media" name="<?php echo esc_attr( 'media' === $source ? $name . '[ref]' : '' ); ?>" value="<?php echo esc_attr( 'media' === $source ? $item['ref'] : '' ); ?>">
					<button type="button" class="button lg-choose"><?php esc_html_e( 'Choose file', 'layoutglut' ); ?></button>
					<span class="lg-media-name"><?php echo esc_html( $media_name ); ?></span>
				</div>
				<div class="lg-src lg-src-url">
					<input type="url" class="lg-ref widefat" data-for="url" placeholder="https://" name="<?php echo esc_attr( 'url' === $source ? $name . '[ref]' : '' ); ?>" value="<?php echo esc_attr( 'url' === $source ? $item['ref'] : '' ); ?>">
				</div>
				<?php if ( $file && '' !== $file['ext'] ) : ?>
					<span class="lg-badge lg-badge-<?php echo esc_attr( $file['group'] ? $file['group'] : 'none' ); ?>"><?php echo esc_html( strtoupper( $file['ext'] ) ); ?></span>
					<?php if ( $file['size'] ) : ?>
						<span class="lg-size"><?php echo esc_html( size_format( $file['size'] ) ); ?></span>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ( $notice ) : ?>
					<p class="lg-row-notice"><?php echo esc_html( $notice ); ?></p>
				<?php endif; ?>
			</td>
			<td class="lg-col-label"><input type="text" class="widefat" name="<?php echo esc_attr( $name ); ?>[label]" value="<?php echo esc_attr( $item['label'] ); ?>" placeholder="<?php esc_attr_e( 'Defaults to the file name', 'layoutglut' ); ?>"></td>
			<td class="lg-col-on"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[enabled]" value="1" <?php checked( ! empty( $item['enabled'] ) ); ?>></td>
			<td class="lg-col-del"><button type="button" class="button-link lg-remove" aria-label="<?php esc_attr_e( 'Remove', 'layoutglut' ); ?>"><span class="dashicons dashicons-trash"></span></button></td>
		</tr>
		<?php
	}

	/**
	 * Save the box.
	 *
	 * @param int $product_id Product ID.
	 * @return void
	 */
	public static function save( $product_id ) {
		if ( ! isset( $_POST['layoutglut_files_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['layoutglut_files_nonce'] ) ), 'layoutglut_save_files' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $product_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised in save_items().
		$raw = isset( $_POST['layoutglut_files'] ) && is_array( $_POST['layoutglut_files'] ) ? wp_unslash( $_POST['layoutglut_files'] ) : array();
		unset( $raw['__i__'] );
		LayoutGlut_Files::save_items( $product_id, array_values( $raw ) );

		$display = isset( $_POST['layoutglut_display'] ) && is_array( $_POST['layoutglut_display'] ) ? wp_unslash( $_POST['layoutglut_display'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$clean   = array();
		foreach ( array( 'product', 'shop' ) as $where ) {
			$value           = isset( $display[ $where ] ) ? sanitize_key( $display[ $where ] ) : 'default';
			$clean[ $where ] = in_array( $value, array( 'default', 'show', 'hide' ), true ) ? $value : 'default';
		}
		if ( array( 'product' => 'default', 'shop' => 'default' ) === $clean ) {
			delete_post_meta( $product_id, LayoutGlut_Files::META_DISPLAY );
		} else {
			update_post_meta( $product_id, LayoutGlut_Files::META_DISPLAY, $clean );
		}

		/**
		 * After the File Preview box was saved.
		 *
		 * @param int $product_id Product ID.
		 */
		do_action( 'layoutglut_metabox_save', $product_id );
	}
}
