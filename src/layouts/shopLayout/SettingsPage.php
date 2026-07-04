<?php
namespace Layoutglut\layouts\shopLayout;

class SettingsPage {

	public $menu_slug = 'layoutglut_layouts';

	public function __construct() {

	}

	public function loadShoplayoutEditor() {

		$layout_id = ! wp_verify_nonce( isset( $_GET['layout_nonce_check'] ), 'layout_nonce_check' ) && isset( $_GET['layout_id'] ) ? absint( $_GET['layout_id'] ) : 1;

		$loading_gif = LAYOUTGLUT_URL . 'global-assets/images/loading-icon.png';

		do_action( 'layoutglut_save_layout_data', $layout_id );

		do_action( 'layoutglut_layout_metaboxes', 'layoutglut' );

		global $wpdb;

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$table_name = $wpdb->prefix . 'layoutglut_shop_layouts';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$layout_data = $wpdb->get_row( $wpdb->prepare( "SELECT layout_name, layout_template FROM {$wpdb->prefix}layoutglut_shop_layouts WHERE id = %d", $layout_id ) );

		if ( $layout_data ) {
			$layout_name = $layout_data->layout_name;
			$layout_template = $layout_data->layout_template;
		} else {
			?>
			<div class="wrap">
				<p><?php esc_html_e( 'No layout data found.', 'layoutglut' ); ?></p>
			</div>
			<?php
			return;
		}

		?>
<div id="shopg-layout-admin-settings" class="wrap layout_settings">

			<div class="loader-overlay" style="display: flex; opacity: 1;">
				<div class="loader-container">
					<img src="<?php echo esc_url( $loading_gif ); ?>" alt="Loading Icon" class="loader-image">
					<div class="loader-dash-circle"></div>
				</div>
			</div>

	<form id="layoutglut_shop_layouts" method="post" action="">

				<?php
				$shopg_cpage_nonce = wp_create_nonce( 'shopg_shoplayouts_layouts' );
				?>
				<input type="hidden" name="shopg_shoplayouts_layouts_nonce" value="<?php echo esc_attr( $shopg_cpage_nonce ); ?>">
				<input type="hidden" name="shopg_shop_layoutid" id="shopg_shop_layoutid"
					value="<?php echo esc_attr( $layout_id ); ?>">

				<div class="layoutglut_layout_contents">

					<div class="layoutglut_editor_header">

						<div class="back-to-menu">

							<a href="<?php echo esc_url( admin_url( 'admin.php?page=layoutglut_layouts&view=shop' ) ); ?>"
								class="button button-secondary button-large">
								<i class="fa-solid fa-angles-left"></i>
								<?php echo esc_html__( 'Back To Menu', 'layoutglut' ); ?>
							</a>

							<div class="clear"></div>
						</div>

						<div class="layoutglut_layout_name">
							<label for="layout_name"><?php esc_html_e( 'Layout Name:', 'layoutglut' ); ?></label>
							<input type="text" id="layout_name" name="layout_name"
								value="<?php echo esc_html( $layout_name ); ?>" />
							<input type="hidden" id="layout_template" name="layout_template"
								value="<?php echo esc_html( $layout_template ); ?>" />
						</div>

					</div>


					<div class="layoutglut_layout_shortcode">
						<div class="layoutglut_php_scode">
							<span class="layoutglut__sc-title"><?php echo esc_html__( "Shortcode:", "layoutglut" ); ?></span>
							<span class="layoutglut__shortcode-selectable">
								<i class="agl--icon far fa-copy"></i>
								<span class="layoutglut_lcopy-text">
									[shopg_shop_layout id="<?php echo esc_attr( $layout_id ); ?>"]</span>
							</span>
						</div>

						<div class="layoutglut_php_scode">
							<span class="layoutglut__sc-title"><?php echo esc_html__( "PHP Code:", 'layoutglut' ); ?> </span>
							<span class="layoutglut__shortcode-selectable">
								<i class="agl--icon far fa-copy"></i>
								<span class="layoutglut_lcopy-text">&lt;?php echo do_shortcode('[shopg_shop_layout
									id="<?php echo esc_attr( $layout_id ); ?>"]');?&gt;</span>
							</span>
						</div>
					</div>


				<div id="shopg-notification-container"></div>

				</div>


				<div id="poststuff" class="layoutglut-shoplayouts">
					<div id="post-body" class="metabox-holder columns-2">

				
			   <div id="post-body" class="metabox-holder columns-2">

						<div id="shoplayouts-layout-settings" class="postbox-container shopg-layout-settings-wrapper">
							<?php do_meta_boxes( $this->menu_slug, 'side', '' ); ?>

						</div>
						<button type="button" id="toggle-settings-button" class="toggle-button"><?php echo esc_html__('Hide', 'layoutglut');  ?></button>
						<div class="submitbox" id="submitpost">
								<div id="shoplayoutsLayout-publishing-action" class="shopg-publishing-button">
									<button type="button" id="shoplayouts-reset-settings-button" class="btn btn-fullwidth btn-secondary"
									style=" background: #dc3545; color: white; border: none;">
									<?php echo esc_attr__( 'Reset', 'layoutglut' ); ?>
									</button>
									<input type="submit" name="publish" id="publish" class="btn btn-fullwidth"
									value="<?php echo esc_attr__( 'Save Layout', 'layoutglut' ); ?>">
						<div class="layoutglut_layout_caption">
							<span class="layoutglut-caption-tooltip" title="<?php echo esc_attr__( 'Save Layout and see the update Preview', 'layoutglut' ); ?>">
								<i class="fa-solid fa-circle-info"></i>
							</span>
						</div>

								</div>
								<div class="clear"></div>
						</div>
						<div id="shoplayouts-layout-container" class="shopg-admin-edit-panel shopg-layout-container">

							<?php do_meta_boxes( $this->menu_slug, 'normal', '' ); ?>
						</div>
				</div>


			</div>

		</div>
	</div>

    </form>

		</div>

		<?php wp_add_inline_style('layoutglut-dynamic-css', 'html.wp-toolbar { padding-top: 0px !important; }'); ?>
		<?php
	}

	public static function get_instance() {
		static $instance;

		if ( is_null( $instance ) ) {
			$instance = new self();
		}
		return $instance;
	}
}