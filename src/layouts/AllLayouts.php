<?php
namespace Layoutglut\layouts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Layoutglut\layouts\shopLayout\chooseTemplates as ShopLayoutTemplates;
use Layoutglut\layouts\shopLayout\SettingsPage as ShopLayoutEditor;
use Layoutglut\layouts\shopLayout\ShopListTable;
use Layoutglut\layouts\productPage\chooseTemplates as ProductPageTemplates;
use Layoutglut\layouts\productPage\SettingsPage as ProductPageEditor;
use Layoutglut\layouts\productPage\ProductPageListTable;
use Layoutglut\layouts\productPage\ProductPageEntity;
use Layoutglut\layouts\LayoutEntity;



class AllLayouts {

	public $not_implemented;

	public function __construct() {


		add_filter( 'admin_body_class', array( $this, 'layoutglutBodyClass' ) );

        $this->not_implemented = true;


	}


	public function layoutglutBodyClass( $classes ) {
		$current_screen = get_current_screen();

		if ( empty( $current_screen ) ) {
			return $classes;
		}
		if ( false !== strpos( $current_screen->id, 'layoutglut_' ) ) {
			$classes .= ' layoutglut-admin';
		}

		// Only apply editor-specific classes in admin context with proper permissions
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return $classes;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Safe admin page parameter check for body class only
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) ) {
			$classes .= '-layoutglut-editor-collapse ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && 'shop' === sanitize_text_field( wp_unslash( $_GET['editor'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-layoutglut-shop-editor ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && in_array( sanitize_text_field( wp_unslash( $_GET['editor'] ) ), array( 'product_page', 'product_page' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-sg-product-page ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && 'cartpage' === sanitize_text_field( wp_unslash( $_GET['editor'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-layoutglut-cartpage-editor ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && 'cartpage' === sanitize_text_field( wp_unslash( $_GET['editor'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-layoutglut-cartpage-editor ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && 'ordercomplete' === sanitize_text_field( wp_unslash( $_GET['editor'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-layoutglut-ordercomplete-editor ';
		}

		// PHPCS: Input var ok. Body class filter context doesn't require nonce verification.
		if ( isset( $_GET['page'] ) && 'layoutglut_layouts' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) && isset( $_GET['editor'] ) && 'accountpage_prebuilt' === sanitize_text_field( wp_unslash( $_GET['editor'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$classes .= '-layoutglut-accountpage_prebuilt-editor ';
		}

		return $classes;
	}

	public function renderLayoutsPages() {

		$productPage_editor = new ProductPageEditor();
		$shopLayout_editor = new ShopLayoutEditor();

		// Sanitize and validate input - only in admin context
		$page = '';
		$editor = '';
		$layout_id = 0;
		$view = '';

		if ( is_admin() && current_user_can( 'manage_options' ) ) {
			// Verify nonce if present (for editor actions), skip for basic navigation
			$nonce_verified = true;
			if ( isset( $_GET['_wpnonce'] ) && isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['layout_id'] ) ) {
				// For delete actions, verify against the specific delete nonce
				$delete_layout_id = absint( $_GET['layout_id'] );
				$nonce_verified = wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_delete_layout_' . $delete_layout_id );
			} elseif ( isset( $_GET['_wpnonce'] ) ) {
				// For other actions, verify against the general admin action nonce
				$nonce_verified = wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_admin_action' );
			}

			if ( $nonce_verified ) {
				$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
				$editor = isset( $_GET['editor'] ) ? sanitize_text_field( wp_unslash( $_GET['editor'] ) ) : '';
				$layout_id = isset( $_GET['layout_id'] ) ? absint( $_GET['layout_id'] ) : 0;
				$view = isset( $_GET['view'] ) ? sanitize_text_field( wp_unslash( $_GET['view'] ) ) : '';
			}
		}


		if ( 'layoutglut_layouts' === $page && in_array( $editor, array( 'product_page', 'product_page' ), true ) && $layout_id > 0 ) {
			$productPage_editor->loadProductPageEditor();
		} elseif ( 'layoutglut_layouts' === $page && 'shop' === $editor && $layout_id > 0 ) {
			$shopLayout_editor->loadShopLayoutEditor();
		} elseif ( 'layoutglut_layouts' === $page && 'cartpage' === $editor && $layout_id > 0 ) {
			$cartpage_editor->loadCartPageEditor();
		}  elseif ( 'layoutglut_layouts' === $page && 'ordercomplete' === $editor && $layout_id > 0 ) {
			$ordercomplete_editor->loadOrdercompleteEditor();
		} elseif ( 'layoutglut_layouts' === $page && 'accountpage' === $editor && $layout_id > 0 ) {
			$accountpage_editor->loadAccountPageEditor();
		} elseif ( 'layoutglut_layouts' === $page && 'shop_templates' === $view ) {
			$this->ShoplayoutTemplatesPage();
		} elseif ( 'layoutglut_layouts' === $page && 'product_page_templates' === $view ) {
			$this->ProductPagelayoutTemplatesPage();
		} elseif ( 'layoutglut_layouts' === $page && 'cartpage_templates' === $view ) {
			$this->CartlayoutTemplatesPage();
		} elseif ( 'layoutglut_layouts' === $page && 'accountpage_templates' === $view ) {
			$this->AccountTemplatesPage();
		} elseif ( 'layoutglut_layouts' === $page && 'ordercomplete_templates' === $view ) {
			$this->ThanklayoutTemplatesPage();
		} elseif ( 'layoutglut_layouts' === $page && ! empty( $view ) ) {
			switch ( $view ) {
				case 'shop':
					$this->renderLayoutsTable();
					break;
				case 'product_page':
					$this->renderProductPage();
					break;
				case 'cartpage':
					$this->renderCart();
					break;
				case 'checkout':
					$this->renderCheckout();
					break;
				case 'ordercomplete':
					$this->renderOrderThankyou();
					break;
				case 'accountpage':
					$this->renderMyAccount();
					break;
				// case 'quick_views':
				//     $this->renderQuickView();
				//     break;
				default:
					//$this->renderLayoutsTable();
					break;
			}
		} elseif ( 'layoutglut_layouts' === $page ) {
			$this->renderWooCommerceLayouts();
		} elseif ( 'shopg_woocommerce_builder' === $page ) {
			$this->renderWooBuilderPage();
		} else {
			wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', 'layoutglut' ) );
		}

	}


	public function settingsPageHeader( $active_menu ) {
		$logo_url = LAYOUTGLUT_URL . 'global-assets/images/header-logo.png';
		?>
		<div class="layoutglut-page-header">
			<div class="layoutglut-page-header-wrap">
				<div class="layoutglut-page-header-banner layoutglut-pro layoutglut-no-submenu">
					<div class="layoutglut-page-header-banner__logo">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="">
					</div>
					<div class="layoutglut-page-header-banner__helplinks">
						<span><a rel="noopener"
								href="#"
								target="_blank">
								<span class="dashicons dashicons-admin-page"></span>
								<?php echo esc_html__( 'Documentation', 'layoutglut' ); ?>
							</a></span>
						<span><a class="layoutglut-active" rel="noopener"
								href="#"
								target="_blank">
								<span class="dashicons dashicons-unlock"></span>
								<?php echo esc_html__( 'Get the Pro Version', 'layoutglut' ); ?>
							</a></span>
						<span><a rel="noopener"
								href="https://www.appglut.com/support/?utm_source=shoglutplugin-admin&utm_medium=referral&utm_campaign=support"
								target="_blank">
								<span class="dashicons dashicons-share-alt"></span>
								<?php echo esc_html__( 'Support', 'layoutglut' ); ?>
							</a></span>
					</div>
					<div class="clear"></div>
					<?php $this->settingsPageHeaderMenus( $active_menu ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	public function settingsPageHeaderMenus( $active_menu ) {

		$menus = $this->headerMenuTabs();

		if ( count( $menus ) < 2 ) {
			return;
		}

		?>
		<div class="layoutglut-header-menus">
			<nav class="layoutglut-nav-tab-wrapper nav-tab-wrapper">
				<?php foreach ( $menus as $menu ) : ?>
					<?php $id = $menu['id'];
					$url = esc_url_raw( ! empty( $menu['url'] ) ? $menu['url'] : '' );
					?>
					<a href="<?php echo esc_url( remove_query_arg( wp_removable_query_args(), $url ) ); ?>"
						class="layoutglut-nav-tab nav-tab<?php echo esc_attr( $id ) == esc_attr( $active_menu ) ? ' layoutglut-nav-active' : ''; ?>">
						<?php echo esc_html( $menu['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>
		<?php
	}

	public function defaultHeaderMenu() {
		return 'all_layouts';
	}

	public function headerMenuTabs() {
		$tabs = [
			1 => [ 'id' => 'all_layouts', 'url' => admin_url( 'admin.php?page=layoutglut_layouts' ), 'label' => '📋 ' . esc_html__( 'All Layouts', 'layoutglut' ) ],
			5 => [ 'id' => 'product_page', 'url' => admin_url( 'admin.php?page=layoutglut_layouts&view=product_page' ), 'label' => '📦 ' . esc_html__( 'Product Page', 'layoutglut' ) ],
			10 => [ 'id' => 'shop', 'url' => admin_url( 'admin.php?page=layoutglut_layouts&view=shop' ), 'label' => '🏪 ' . esc_html__( 'Shop & Archive Layouts', 'layoutglut' ) ],
		];

		ksort( $tabs );

		return $tabs;
}

	public function activeMenuTab() {
		// PHPCS: Input var ok. Navigation context doesn't require nonce verification.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		// PHPCS: Input var ok. Navigation context doesn't require nonce verification.
		$view = isset( $_GET['view'] ) ? sanitize_text_field( wp_unslash( $_GET['view'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		
		// Check if we're on a layoutglut page
		if ( false !== strpos( $page, 'layoutglut' ) ) {
			// If no view parameter, we're on the main landing page (all_layouts)
			if ( empty( $view ) && 'layoutglut_layouts' === $page ) {
				return 'all_layouts';
			}
			return ! empty( $view ) ? $view : $this->defaultHeaderMenu();
		}

		return false;
	}

	public function renderLayoutsTable() {
		$active_menu = $this->activeMenuTab();
		$this->settingsPageHeader( $active_menu );
		?>
		<?php //if($this->not_implemented): ?>
			<?php //$this->renderNotImplementedMessage(); ?>
		<?php //else: ?>
		<?php
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'layoutglut' ) );
		}

		// Check if shop_layouts module is enabled
		$module_manager = \Layoutglut\ModuleManager::get_instance();
		if ( ! $module_manager->is_module_enabled( 'shop_layouts' ) ) {
			$module_manager->render_disabled_module_message( 'shop_layouts' );
			return;
		}

		// Handle individual delete action
		if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['layout_id'] ) ) {
			$layout_id = absint( $_GET['layout_id'] );

			// Verify nonce
			if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_delete_layout_' . $layout_id ) ) {
				// Delete the layout using ShopLayoutEntity
				\Layoutglut\layouts\shopLayout\ShopLayoutEntity::delete_layout( $layout_id );

				// Redirect to avoid resubmission - maintain the view parameter
				wp_safe_redirect( admin_url( 'admin.php?page=layoutglut_layouts&view=shop&deleted=true' ) );
				exit;
			} else {
				wp_die( esc_html__( 'Security check failed.', 'layoutglut' ) );
			}
		}

		if ( isset( $_GET['deleted'] ) && $_GET['deleted'] === 'true' ) {
			echo '<div class="updated notice"><p>' . esc_html__( 'Layout deleted successfully.', 'layoutglut' ) . '</p></div>';
		}
		$layouts_table = new ShopListTable();
		$layouts_table->prepare_items();
		?>
		<div class="wrap layoutglut-admin-contents">
			<h2><?php echo esc_html__( 'Layouts', 'layoutglut' ); ?><a
					href="<?php echo esc_url( admin_url( 'admin.php?page=layoutglut_layouts&view=shop_templates' ) ); ?>"><span
						class="add-new-h2"><?php echo esc_html__( 'Add New Layout', 'layoutglut' ); ?></span></a></h2>
			<form method="post">
				<?php $layouts_table->display(); ?>
			</form>
		</div>
		<?php //endif; ?>
		<?php
	}

	public function ShoplayoutTemplatesPage() {

		$active_menu = 'layouts';
		$this->settingsPageHeader( $active_menu );
		$shopLayout_templates = new ShopLayoutTemplates();
		?>
		<div class="wrap layoutglut-admin-contents shoplayouts-templates">
			<h1><?php echo esc_html__( 'PreBuilt ShopPage Templates', 'layoutglut' ); ?></h1>
			<p class="subheading"><?php echo esc_html__( 'Choose your desired template to customize', 'layoutglut' ); ?></p>
		</div>
		<?php $shopLayout_templates->loadShoplayoutTemplates();

	}

	public function ProductPagelayoutTemplatesPage() {
		$active_menu = 'product_page';
		$this->settingsPageHeader( $active_menu );
		$shopLayout_templates = new ProductPageTemplates();
		?>
		<div class="wrap layoutglut-admin-contents shoplayouts-templates">
			<h1><?php echo esc_html__( 'Prebuilt ProductPage Templates', 'layoutglut' ); ?></h1>
			<p class="subheading"><?php echo esc_html__( 'Choose your desired template to customize', 'layoutglut' ); ?></p>
			<?php $shopLayout_templates->loadProductPageTemplates(); ?>
		</div>
		<?php
	}


	public function renderNotImplementedMessage() {
		?>
		<div style="padding: 50px 30px; background: #fff; margin: 20px; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04); border-radius: 6px;">
			<div style="text-align: center;">
				<div style="font-size: 48px; margin-bottom: 20px; opacity: 0.6;">
					🚧
				</div>
				<h1 style="color: #dc3232; font-size: 24px; font-weight: 500; margin: 0 0 20px 0; line-height: 1.4;">
					<?php echo esc_html__( 'Feature Not Available', 'layoutglut' ); ?>
				</h1>
				<p style="color: #666; font-size: 16px; margin: 0 0 25px 0; line-height: 1.6; max-width: 500px; margin-left: auto; margin-right: auto;">
					<?php echo esc_html__( 'This feature is currently under development. We are working to bring you enhanced functionality and customization options.', 'layoutglut' ); ?>
				</p>
				<div style="padding: 15px; background: #f0f6fc; border: 1px solid #c3d9ed; border-radius: 4px; margin: 20px auto; max-width: 400px;">
					<p style="color: #0073aa; font-size: 14px; margin: 0; font-weight: 500;">
						<?php echo esc_html__( 'Please check back for updates in future releases.', 'layoutglut' ); ?>
					</p>
				</div>
			</div>
		</div>
		<?php
	}

	
	public function renderProductPage() {
		 //if($this->not_implemented):
		 //$this->renderNotImplementedMessage();
		 //else: ?>
		<?php
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'layoutglut' ) );
		}

		// Check if product_page module is enabled
		$module_manager = \Layoutglut\ModuleManager::get_instance();
		if ( ! $module_manager->is_module_enabled( 'product_page' ) ) {
			$active_menu = $this->activeMenuTab();
			$this->settingsPageHeader( $active_menu );
			$module_manager->render_disabled_module_message( 'product_page' );
			return;
		}

		// Handle individual delete action FIRST - before any other actions
		if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['layout_id'] ) ) {
			$layout_id = absint( $_GET['layout_id'] );

			// Verify nonce
			if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'layoutglut_delete_layout_' . $layout_id ) ) {
				// Delete the layout
				\Layoutglut\layouts\productPage\ProductPageEntity::delete_layout( $layout_id );

				// Redirect to avoid resubmission
				wp_safe_redirect( admin_url( 'admin.php?page=layoutglut_layouts&view=product_page&deleted=true' ) );
				exit;
			} else {
				wp_die( esc_html__( 'Security check failed.', 'layoutglut' ) );
			}
		}

		// Handle direct creation from "Create From New" button
		if ( isset( $_GET['action'] ) && $_GET['action'] === 'create_new' && isset( $_GET['_wpnonce'] ) ) {
			if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'create_new_layout_nonce' ) ) {
				try {
					// Get next layout ID
					global $wpdb;
					$table_name = $wpdb->prefix . 'layoutglut_product_page_layout';
					$layout_id = intval($wpdb->get_var("SELECT MAX(id) FROM {$wpdb->prefix}layoutglut_product_page_layout")) + 1 ?: 1;			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table existence check with caching, safe table name from internal function
				
					// Create layout directly with default settings
					$current_time = current_time('mysql');
					$data = array(
						'id' => $layout_id,
						'layout_name' => sanitize_text_field('Layout(#' . $layout_id . ')'),
						'layout_template' => 'template_default', // Default template
						'layout_settings' => '{}', // Default empty JSON object
						'created_at' => $current_time,
						'updated_at' => $current_time
					);
					
					$format = array('%d', '%s', '%s', '%s', '%s', '%s');
					
					
					$inserted = $wpdb->insert($table_name, $data, $format);			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table existence check with caching, safe table name from internal function

					
					if ($inserted !== false) {
						// Redirect to editor on success
						$redirect_url = add_query_arg(
							array(
								'page' => 'layoutglut_layouts',
								'editor' => 'product_page',
								'layout_id' => $layout_id
							),
							admin_url('admin.php')
						);
						wp_safe_redirect($redirect_url);
						exit;
					} else {
						// Handle database insertion failure
						add_action('admin_notices', function() {
							echo '<div class="error notice"><p>' . esc_html__('Failed to create new layout. Please try again.', 'layoutglut') . '</p></div>';
						});
					}
				} catch (Exception $e) {
					// Handle any exceptions
					add_action('admin_notices', function() use ($e) {
						echo '<div class="error notice"><p>' . esc_html__('An error occurred: ', 'layoutglut') . esc_html($e->getMessage()) . '</p></div>';
					});
				}
			} else {
				// Handle nonce verification failure
				wp_die( esc_html__( 'Security check failed.', 'layoutglut' ) );
			}
		}

		
		// Show success/error messages
		if ( isset( $_GET['deleted'] ) && $_GET['deleted'] === 'true' ) {
			echo '<div class="updated notice"><p>' . esc_html__( 'Layout deleted successfully.', 'layoutglut' ) . '</p></div>';
		}
		// Show bulk delete success message
		if ( isset( $_GET['deleted'] ) && $_GET['deleted'] === 'bulk' && isset( $_GET['count'] ) ) {
			$count = absint( $_GET['count'] );
			if ( $count > 0 ) {
				printf(
					'<div class="updated notice"><p>%s</p></div>',
					esc_html( sprintf(
						/* translators: %d: Number of layouts deleted. */
						_n(
							'%d layout deleted successfully.',
							'%d layouts deleted successfully.',
							$count,
							'layoutglut'
						),
						$count
					) )
				);
			}
		}

		// Handle bulk delete action (check POST before any output)
		if ( isset( $_POST['action'] ) && $_POST['action'] === 'delete' && isset( $_POST['user'] ) ) {
			check_admin_referer( 'bulk-layouts' );

			$layout_ids = array_map( 'absint', wp_unslash( $_POST['user'] ) );

			if ( ! empty( $layout_ids ) ) {
				$deleted_count = 0;
				foreach ( $layout_ids as $layout_id ) {
					$result = \Layoutglut\layouts\productPage\ProductPageEntity::delete_layout( $layout_id );
					if ( $result !== false ) {
						$deleted_count++;
					}
				}

				// Redirect to avoid resubmission and show success message
				$redirect_url = add_query_arg(
					array(
						'page' => 'layoutglut_layouts',
						'view' => 'product_page',
						'deleted' => 'bulk',
						'count' => $deleted_count
					),
					admin_url( 'admin.php' )
				);
				wp_safe_redirect( $redirect_url );
				exit;
			}
		}

		// Handle bulk delete from bottom dropdown
		if ( isset( $_POST['action2'] ) && $_POST['action2'] === 'delete' && isset( $_POST['user'] ) ) {
			check_admin_referer( 'bulk-layouts' );

			$layout_ids = array_map( 'absint', wp_unslash( $_POST['user'] ) );

			if ( ! empty( $layout_ids ) ) {
				$deleted_count = 0;
				foreach ( $layout_ids as $layout_id ) {
					$result = \Layoutglut\layouts\productPage\ProductPageEntity::delete_layout( $layout_id );
					if ( $result !== false ) {
						$deleted_count++;
					}
				}

				// Redirect to avoid resubmission and show success message
				$redirect_url = add_query_arg(
					array(
						'page' => 'layoutglut_layouts',
						'view' => 'product_page',
						'deleted' => 'bulk',
						'count' => $deleted_count
					),
					admin_url( 'admin.php' )
				);
				wp_safe_redirect( $redirect_url );
				exit;
			}
		}

		// Prepare layouts table
		$layouts_table = new ProductPageListTable();
		$layouts_table->prepare_items();
		$active_menu = $this->activeMenuTab();
		$this->settingsPageHeader( $active_menu );
		
		// Generate URLs for the action buttons
		$templates_url = admin_url( 'admin.php?page=layoutglut_layouts&view=product_page_templates' );
		
		$create_new_url = add_query_arg(
			array(
				'page' => 'layoutglut_layouts',
				'view' => 'product_page',
				'action' => 'create_new',
				'_wpnonce' => wp_create_nonce('create_new_layout_nonce')
			),
			admin_url('admin.php')
		);
		?>
		<div class="wrap layoutglut-admin-contents">
			<h2><?php echo esc_html__( 'Product Page Layouts', 'layoutglut' ); ?>
				<a href="<?php echo esc_url( $templates_url ); ?>">
					<span class="add-new-h2"><?php echo esc_html__( 'Create From Templates', 'layoutglut' ); ?></span>
				</a>
			
				<!-- <a href="<?php echo esc_url( $create_new_url ); ?>">
					<span class="add-new-h2"><?php echo esc_html__( 'Create From New', 'layoutglut' ); ?></span>
				</a> -->
			</h2>

			<form method="post" id="layoutglut-layouts-form">
				<?php $layouts_table->display(); ?>
			</form>
		</div>
		<?php //endif; ?>
		<?php
  }

  public function renderWooBuilderPage() {
		$module_manager = \Layoutglut\ModuleManager::get_instance();
		$logo_url = LAYOUTGLUT_URL . 'global-assets/images/header-logo.png';
		?>
		<div class="layoutglut-page-header">
			<div class="layoutglut-page-header-wrap">
				<div class="layoutglut-page-header-banner layoutglut-pro layoutglut-no-submenu">
					<div class="layoutglut-page-header-banner__logo">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="">
					</div>
					<div class="layoutglut-page-header-banner__helplinks">
						<span><a rel="noopener"
								href="https://layoutglut.appglut.com/?utm_source=shoglutplugin-admin&utm_medium=referral&utm_campaign=adminmenu"
								target="_blank">
								<span class="dashicons dashicons-admin-page"></span>
								<?php echo esc_html__( 'Documentation', 'layoutglut' ); ?>
							</a></span>
						<span><a class="layoutglut-active" rel="noopener"
								href="https://www.appglut.com/plugin/layoutglut/?utm_source=shoglutplugin-admin&utm_medium=referral&utm_campaign=upgrade"
								target="_blank">
								<span class="dashicons dashicons-unlock"></span>
								<?php echo esc_html__( 'Unlock Pro Edition', 'layoutglut' ); ?>
							</a></span>
						<span><a rel="noopener"
								href="https://www.appglut.com/support/?utm_source=shoglutplugin-admin&utm_medium=referral&utm_campaign=support"
								target="_blank">
								<span class="dashicons dashicons-share-alt"></span>
								<?php echo esc_html__( 'Support', 'layoutglut' ); ?>
							</a></span>
					</div>
					<div class="clear"></div>
				</div>
			</div>
		</div>
		<div class="wrap layoutglut-admin-contents shopg-woo-builder">
			<h1><?php echo esc_html__( 'WooCommerce Builder Modules', 'layoutglut' ); ?></h1>
			<p class="subheading">
				<?php echo esc_html__( 'Choose your module to build and customize. Toggle switches to enable/disable modules.', 'layoutglut' ); ?>
			</p>

			<?php wp_add_inline_style('layoutglut-dynamic-css', '.layoutglut-modules-grid {
					display: grid;
					grid-template-columns: repeat(2, 1fr);
					gap: 20px;
					margin-top: 20px;
				}
				.layoutglut-module-card-new {
					background: #fff;
					border: 1px solid #ddd;
					border-radius: 8px;
					overflow: hidden;
					transition: all 0.3s ease;
					box-shadow: 0 2px 4px rgba(0,0,0,0.05);
					position: relative;
				}
				.layoutglut-module-card-new:hover {
					box-shadow: 0 4px 12px rgba(0,0,0,0.1);
					transform: translateY(-2px);
				}
				.layoutglut-module-card-new.disabled {
					opacity: 0.7;
				}
				/* Loading overlay */
				.layoutglut-module-card-new.loading .module-loading-overlay {
					display: flex;
				}
				.layoutglut-module-card-new .module-loading-overlay {
					display: none;
					position: absolute;
					top: 0;
					left: 0;
					right: 0;
					bottom: 0;
					background: rgba(255, 255, 255, 0.85);
					z-index: 100;
					align-items: center;
					justify-content: center;
					flex-direction: column;
				}
				.layoutglut-module-card-new .module-loading-spinner {
					width: 40px;
					height: 40px;
					border: 4px solid #f3f3f3;
					border-top: 4px solid #2271b1;
					border-radius: 50%;
					animation: module-spin 1s linear infinite;
				}
				@keyframes module-spin {
					0% { transform: rotate(0deg); }
					100% { transform: rotate(360deg); }
				}
				.layoutglut-module-card-new .module-header {
					padding: 20px;
					text-align: center;
					border-bottom: 1px solid #eee;
					position: relative;
				}
				.layoutglut-module-card-new .module-toggle {
					position: absolute;
					top: 15px;
					right: 15px;
				}
				.layoutglut-module-card-new .module-icon {
					font-size: 36px;
					margin-bottom: 10px;
					color: #2271b1;
				}
				.layoutglut-module-card-new h3 {
					margin: 0 0 8px 0;
					font-size: 18px;
					color: #23282d;
				}
				.layoutglut-module-card-new .module-description {
					color: #666;
					margin: 0;
					line-height: 1.5;
					font-size: 14px;
				}
				.layoutglut-module-card-new .module-body {
					padding: 15px 20px;
					background: #f9f9f9;
				}
				.layoutglut-module-card-new .module-features-title {
					font-size: 13px;
					font-weight: 600;
					color: #444;
					margin: 0 0 10px 0;
					text-transform: uppercase;
					letter-spacing: 0.5px;
				}
				.layoutglut-module-card-new .module-features {
					list-style: none;
					padding: 0;
					margin: 0;
					display: grid;
					grid-template-columns: repeat(2, 1fr);
					gap: 8px 15px;
				}
				.layoutglut-module-card-new .module-features li {
					padding: 4px 0 4px 18px;
					position: relative;
					color: #555;
					font-size: 13px;
					line-height: 1.4;
				}
				.layoutglut-module-card-new .module-features li:before {
					content: "✓";
					position: absolute;
					left: 0;
					color: #2271b1;
					font-weight: bold;
					font-size: 12px;
				}
				.layoutglut-module-card-new .module-footer {
					padding: 15px 20px;
					text-align: center;
					border-top: 1px solid #eee;
				}
				.layoutglut-module-card-new .module-link {
					display: inline-block;
					padding: 10px 20px;
					background: #2271b1;
					color: #fff;
					text-decoration: none;
					border-radius: 4px;
					font-size: 14px;
					font-weight: 500;
					transition: background 0.3s ease;
				}
				.layoutglut-module-card-new .module-link:hover {
					background: #135e96;
					color: #fff;
				}
				.layoutglut-module-card-new.disabled .module-link {
					background: #ccc;
					pointer-events: none;
				}
				@media (max-width: 1200px) {
					.layoutglut-modules-grid {
						grid-template-columns: 1fr;
					}
				}'); ?>

			<!-- Grid Block Container -->
			<div class="layoutglut-modules-grid">

				<?php
				// Define modules with features
				$modules = [
					'product_page' => [
						'name' => __( 'Product Page', 'layoutglut' ),
						'description' => __( 'Product page builder with beautiful layouts.', 'layoutglut' ),
						'icon' => 'fas fa-box-open',
						'url' => admin_url( 'admin.php?page=layoutglut_layouts&view=product_page' ),
						'features' => [
							__( 'Multiple ready-to-use templates', 'layoutglut' ),
							__( 'Live preview with demo mode', 'layoutglut' ),
							__( 'Product image & gallery styles', 'layoutglut' ),
							__( 'Apply to all/specific products', 'layoutglut' )
						]
					],
					'shop_layouts' => [
						'name' => __( 'Shop/Archive Page', 'layoutglut' ),
						'description' => __( 'Shop & Archive Page Designer.', 'layoutglut' ),
						'icon' => 'fas fa-th-large',
						'url' => admin_url( 'admin.php?page=layoutglut_layouts&view=shop' ),
						'features' => [
							__( 'Custom shop page layouts', 'layoutglut' ),
							__( 'Archive page templates', 'layoutglut' ),
							__( 'Product grid & list views', 'layoutglut' ),
							__( 'Apply to all/specific categories', 'layoutglut' )
						]
					]
				];

				foreach ( $modules as $module_key => $module_data ) {
					$is_enabled = $module_manager->is_module_enabled( $module_key );
					$disabled_class = $is_enabled ? '' : 'disabled';
					?>
					<div class="layoutglut-module-card-new <?php echo esc_attr( $disabled_class ); ?>" data-module-card="<?php echo esc_attr( $module_key ); ?>">
						<div class="module-loading-overlay">
							<div class="module-loading-spinner"></div>
						</div>
						<div class="module-header">
							<div class="module-toggle">
								<label class="layoutglut-switch">
									<input type="checkbox" class="layoutglut-module-toggle" data-module="<?php echo esc_attr( $module_key ); ?>" <?php checked( $is_enabled ); ?>>
									<span class="layoutglut-slider round"></span>
								</label>
							</div>
							<div class="module-icon">
								<i class="<?php echo esc_attr( $module_data['icon'] ); ?>"></i>
							</div>
							<h3><?php echo esc_html( $module_data['name'] ); ?></h3>
							<p class="module-description"><?php echo esc_html( $module_data['description'] ); ?></p>
						</div>
						<div class="module-body">
							<h4 class="module-features-title"><?php echo esc_html__( 'Features', 'layoutglut' ); ?></h4>
							<ul class="module-features">
								<?php foreach ( $module_data['features'] as $feature ) : ?>
									<li><?php echo esc_html( $feature ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="module-footer">
							<a href="<?php echo esc_url( $module_data['url'] ); ?>" class="module-link <?php echo $is_enabled ? '' : 'disabled-link'; ?>">
								<?php echo esc_html__( 'Configure', 'layoutglut' ); ?>
							</a>
						</div>
					</div>
					<?php
				}
				?>

			</div>
		</div>
		<?php
	}

	public function renderWooCommerceLayouts() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'layoutglut' ) );
		}

		$active_menu = $this->activeMenuTab();
		$this->settingsPageHeader( $active_menu );
		?>
		<div class="wrap layoutglut-admin-contents">
			<h2 style="text-align: center; font-weight: bold;"><?php echo esc_html__( 'WooCommerce Layouts', 'layoutglut' ); ?></h2>
			<p class="subheading" style="text-align: center;">
				<?php echo esc_html__( 'Design and customize your WooCommerce store pages with our powerful layout builder', 'layoutglut' ); ?>
			</p>
			<div class="layoutglut-enhancements-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
				
				<!-- Product Page -->
				<div class="layoutglut-option-card" style="background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
					<div class="option-header" style="display: flex; align-items: center; margin-bottom: 15px;">
						<i class="fas fa-cube" style="font-size: 24px; color: #667eea; margin-right: 12px;"></i>
						<h3 style="margin: 0; color: #333;"><?php echo esc_html__( 'Product Page', 'layoutglut' ); ?></h3>
					</div>
					<p style="color: #666; margin-bottom: 15px;"><?php echo esc_html__( 'Create stunning product detail pages with custom layouts and elements.', 'layoutglut' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=layoutglut_layouts&view=product_page' ) ); ?>" class="button button-primary"><?php echo esc_html__( 'Manage Layouts', 'layoutglut' ); ?></a>
				</div>

				<!-- Shop/Archive Page -->
				<div class="layoutglut-option-card" style="background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
					<div class="option-header" style="display: flex; align-items: center; margin-bottom: 15px;">
						<i class="fas fa-store" style="font-size: 24px; color: #667eea; margin-right: 12px;"></i>
						<h3 style="margin: 0; color: #333;"><?php echo esc_html__( 'Shop/Archive Page', 'layoutglut' ); ?></h3>
					</div>
					<p style="color: #666; margin-bottom: 15px;"><?php echo esc_html__( 'Design beautiful shop pages with advanced product grids and filtering.', 'layoutglut' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=layoutglut_layouts&view=shop' ) ); ?>" class="button button-primary"><?php echo esc_html__( 'Manage Layouts', 'layoutglut' ); ?></a>
				</div>

			</div>
		</div>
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