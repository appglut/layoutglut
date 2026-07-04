<?php

namespace Layoutglut;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class LayoutglutDatabase {
	
	private static $initialized = false;

	public static function table_showcase_filters() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_enhancement_filters';
	}

	public static function table_user_actions() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_user_actions';
	}

	public static function table_shop_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_shop_layouts';
	}

	public static function table_archive_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_archive_layouts';
	}

	public static function table_shopg_wishlist() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_wishlist';
	}

	public static function table_single_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_product_page_layout';
	}

	public static function table_cartpage_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_cartpage_layouts';
	}

	public static function table_ordercomplete_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_ordercomplete_layouts';
	}

	public static function table_accountpage_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_accountpage_layouts';
	}

	public static function table_shortcodes_showcase() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_shortcodes_showcase';
	}

	public static function table_gallery_shortcode() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_gallery_shortcode';
	}

	public static function table_tabs_showcase() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_tabs_showcase';
	}

	public static function table_badges_showcase() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_badges_showcase';
	}
    
	public static function table_banners_showcase() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_banners_showcase';
	}

	public static function table_shop_banner_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_shopbanner_layouts';
	}

	public static function table_slider_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_slider_layouts';
	}

	public static function table_tab_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_tab_layouts';
	}

	public static function table_accordion_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_accordion_layouts';
	}

	public static function table_gallery_layouts() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_gallery_layouts';
	}

	public static function table_mega_menu_showcase() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_mega_menus';
	}

	

	public static function table_woo_templates() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_woo_templates';
	}

	public static function table_product_custom_field_settings() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_product_custom_field_settings';
	}

	public static function table_product_badges() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_product_badge_layouts';
	}

	public static function table_product_swatches() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_productswatches_layout';
	}


	public static function table_showcase_filters1() {
		global $wpdb;
		return $wpdb->prefix . 'layoutglut_enhancements_filters';
	}


	/**
	 * Check if table exists
	 */
	private static function table_exists( $table_name ) {
		global $wpdb;

		// Check cache first
		$cache_key = 'layoutglut_table_exists_' . md5( $table_name );
		$cached_result = wp_cache_get( $cache_key, 'layoutglut_db_schema' );

		if ( false !== $cached_result ) {
			return (bool) $cached_result;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table existence check, safe table name from internal function
		$exists = $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) ) === $table_name;

		// Cache for 1 hour (schema checks don't change frequently)
		wp_cache_set( $cache_key, $exists, 'layoutglut_db_schema', HOUR_IN_SECONDS );

		return $exists;
	}

	/**
	 * Check if column exists in table
	 */
	private static function column_exists( $table_name, $column_name ) {
		global $wpdb;

		// Check cache first
		$cache_key = 'layoutglut_column_exists_' . md5( $table_name . '_' . $column_name );
		$cached_result = wp_cache_get( $cache_key, 'layoutglut_db_schema' );

		if ( false !== $cached_result ) {
			return (bool) $cached_result;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnquotedComplexPlaceholder -- Column existence check, safe table and column names from internal function
        $results = $wpdb->get_results( $wpdb->prepare( "SHOW COLUMNS FROM `%1s` LIKE %s", $table_name, $column_name ) );
		$exists = ! empty( $results );

		// Cache for 1 hour (schema checks don't change frequently)
		wp_cache_set( $cache_key, $exists, 'layoutglut_db_schema', HOUR_IN_SECONDS );

		return $exists;
	}

	public static function create_user_actions() {
		global $wpdb;

		$table_name = self::table_user_actions();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id mediumint(9) NOT NULL,
            product_id mediumint(9) NOT NULL,
            action_type varchar(255) NOT NULL,
            timestamp datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
         ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_shop_layouts() {
		global $wpdb;

		$table_name = self::table_shop_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            layout_name varchar(255) NOT NULL DEFAULT 'Layout One',
            layout_template varchar(255) NOT NULL DEFAULT 'template1',
            status varchar(50) NOT NULL DEFAULT 'not-active',
			layout_settings longtext,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_archive_layouts() {
		global $wpdb;

		$table_name = self::table_archive_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            arlayout_name varchar(255) NOT NULL DEFAULT 'Layout One',
            arlayout_template varchar(255) NOT NULL DEFAULT 'template1',
			arlayout_settings longtext,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_single_layouts() {
		global $wpdb;

		$table_name = self::table_single_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings text NOT NULL,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_cartpage_layouts() {
		global $wpdb;

		$table_name = self::table_cartpage_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_ordercomplete_layouts() {
		global $wpdb;

		$table_name = self::table_ordercomplete_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_accountpage_layouts() {
		global $wpdb;

		$table_name = self::table_accountpage_layouts();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_product_badge_layouts() {
		global $wpdb;

		$table_name = self::table_product_badges();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_product_custom_field_settings() {
		global $wpdb;

		$table_name = self::table_product_custom_field_settings();
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             field_name varchar(255) NOT NULL,
             field_type varchar(100) NOT NULL,
             field_values longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}

	public static function create_comparison_layouts() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'layoutglut_comparison_layouts';
		if ( self::table_exists( $table_name ) ) {
			return; // Table already exists
		}

		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
             id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
             layout_name varchar(255) NOT NULL,
             layout_template varchar(255) NOT NULL,
             layout_settings longtext,
			 created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
             updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             PRIMARY KEY (id)
        ) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- dbDelta for table creation, safe SQL with placeholders
		dbDelta( $sql );
	}


	public static function Layoutglut_initialize() {
		if ( self::$initialized ) {
			return;
		}

		// Get list of intentionally deleted tables (do not recreate these)
		$deleted_tables = get_option( 'layoutglut_intentionally_deleted_tables', array() );

		// Get ModuleManager instance to check which modules are enabled
		$module_manager = \Layoutglut\ModuleManager::get_instance();

		// Always create core tables (unless intentionally deleted)
		if ( ! in_array( 'user_actions', $deleted_tables, true ) ) {
			self::create_user_actions();
		}

		// Only create tables for enabled modules (unless intentionally deleted)
		if ($module_manager->is_module_enabled('shop_layouts') && ! in_array( 'shop_layouts', $deleted_tables, true )) {
			self::create_shop_layouts();
		}
		if ($module_manager->is_module_enabled('archive_layouts') && ! in_array( 'archive_layouts', $deleted_tables, true )) {
			self::create_archive_layouts();
		}
		if ($module_manager->is_module_enabled('product_page') && ! in_array( 'product_page', $deleted_tables, true )) {
			self::create_single_layouts();
		}
		if ($module_manager->is_module_enabled('cart_page') && ! in_array( 'cart_page', $deleted_tables, true )) {
			self::create_cartpage_layouts();
		}
		if ($module_manager->is_module_enabled('orderComplete_page') && ! in_array( 'orderComplete_page', $deleted_tables, true )) {
			self::create_ordercomplete_layouts();
		}
		if ($module_manager->is_module_enabled('account_page') && ! in_array( 'account_page', $deleted_tables, true )) {
			self::create_accountpage_layouts();
		}
		if ($module_manager->is_module_enabled('product_badges') && ! in_array( 'product_badges', $deleted_tables, true )) {
			self::create_product_badge_layouts();
		}
		if ($module_manager->is_module_enabled('product_comparison') && ! in_array( 'product_comparison', $deleted_tables, true )) {
			self::create_comparison_layouts();
		}

		// Always create custom field settings table if enabled
		if ($module_manager->is_module_enabled('acf_fields') && ! in_array( 'acf_fields', $deleted_tables, true )) {
			self::create_product_custom_field_settings();
		}

		self::$initialized = true;
	}

	/**
	 * Get all Layoutglut table names with descriptions and module mapping
	 */
	public static function get_all_table_names() {
		global $wpdb;
		return array(
			'product_page' => array(
				'table' => $wpdb->prefix . 'layoutglut_product_page_layout',
				'name' => 'Product Page Layouts',
				'description' => 'Product Page page builder layouts',
				'module' => 'product_page'
			),
			'cart_page' => array(
				'table' => $wpdb->prefix . 'layoutglut_cartpage_layouts',
				'name' => 'Cart Page Layouts',
				'description' => 'Cart page builder layouts',
				'module' => 'cart_page'
			),
			'order_complete' => array(
				'table' => $wpdb->prefix . 'layoutglut_ordercomplete_layouts',
				'name' => 'Order Complete Layouts',
				'description' => 'Order complete page layouts',
				'module' => 'orderComplete_page'
			),
			'account_page' => array(
				'table' => $wpdb->prefix . 'layoutglut_accountpage_layouts',
				'name' => 'Account Page Layouts',
				'description' => 'My Account page layouts',
				'module' => 'account_page'
			),
			'shop_layouts' => array(
				'table' => $wpdb->prefix . 'layoutglut_shop_layouts',
				'name' => 'Shop Page Layouts',
				'description' => 'Shop page builder layouts',
				'module' => 'shop_layouts'
			),
			'archive_layouts' => array(
				'table' => $wpdb->prefix . 'layoutglut_archive_layouts',
				'name' => 'Archive Layouts',
				'description' => 'Archive page layouts',
				'module' => 'archive_layouts'
			),
			'product_swatches' => array(
				'table' => $wpdb->prefix . 'layoutglut_productswatches_layout',
				'name' => 'Product Swatches',
				'description' => 'Product swatches configurations',
				'module' => 'product_swatches'
			),
			'product_badges' => array(
				'table' => $wpdb->prefix . 'layoutglut_product_badge_layouts',
				'name' => 'Product Badges',
				'description' => 'Product badge layouts',
				'module' => 'product_badges'
			),
			'wishlist' => array(
				'table' => $wpdb->prefix . 'layoutglut_wishlist',
				'name' => 'Wishlist Data',
				'description' => 'User wishlist items and settings',
				'module' => 'wishlist'
			),
			'shop_filters' => array(
				'table' => $wpdb->prefix . 'layoutglut_enhancement_filters',
				'name' => 'Shop Filters',
				'description' => 'Shop filter configurations',
				'module' => 'shop_filters'
			),
			'woo_templates' => array(
				'table' => $wpdb->prefix . 'layoutglut_woo_templates',
				'name' => 'Woo Templates',
				'description' => 'Custom WooCommerce templates',
				'module' => 'woo_templates'
			),
			'custom_fields' => array(
				'table' => $wpdb->prefix . 'layoutglut_product_custom_field_settings',
				'name' => 'Custom Fields',
				'description' => 'Product custom field settings',
				'module' => 'acf_fields'
			),
			'comparison' => array(
				'table' => $wpdb->prefix . 'layoutglut_comparison_layouts',
				'name' => 'Product Comparison',
				'description' => 'Product comparison layouts',
				'module' => 'product_comparison'
			),
			'comparison_data' => array(
				'table' => $wpdb->prefix . 'layoutglut_product_comparisons',
				'name' => 'Comparison Data',
				'description' => 'Product comparison settings',
				'module' => 'product_comparison'
			),
			'quickview' => array(
				'table' => $wpdb->prefix . 'layoutglut_quickview_layouts',
				'name' => 'Quick View',
				'description' => 'Quick view layouts',
				'module' => 'quick_views'
			),
			'quickview_data' => array(
				'table' => $wpdb->prefix . 'layoutglut_product_quickview',
				'name' => 'Quick View Data',
				'description' => 'Quick view configurations',
				'module' => 'quick_views'
			),
			'shortcodes' => array(
				'table' => $wpdb->prefix . 'layoutglut_shortcodes_showcase',
				'name' => 'Shortcode Showcase',
				'description' => 'Shortcode configurations',
				'module' => 'shortcode_showcase'
			),
			'mega_menu' => array(
				'table' => $wpdb->prefix . 'layoutglut_mega_menus',
				'name' => 'Mega Menu',
				'description' => 'Mega menu configurations',
				'module' => 'mega_menu'
			),
			'user_actions' => array(
				'table' => $wpdb->prefix . 'layoutglut_user_actions',
				'name' => 'User Actions',
				'description' => 'User action tracking data',
				'module' => 'core'
			),
		);
	}

	

}

/**
 * Callback function to render database manager UI
 */
function layoutglut_render_database_manager() {
	global $wpdb;

	// Get all table definitions
	$all_tables = \Layoutglut\LayoutglutDatabase::get_all_table_names();

	// Check which tables exist
	$tables_status = array();
	foreach ( $all_tables as $key => $table_info ) {
		$table_name = $table_info['table'];
			$cache_key = "layoutglut_table_exists_" . md5($table_name);
			$exists = wp_cache_get($cache_key, "layoutglut");
			if (false === $exists) {
					$exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name)) === $table_name; // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Cached
				wp_cache_set($cache_key, $exists, "layoutglut", HOUR_IN_SECONDS);
			}

		// Get row count if table exists
		$row_count = 0;
		if ( $exists ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Getting row count
				$row_count = $wpdb->get_var( "SELECT COUNT(*) FROM `{$table_name}`" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Trusted internal table name
		}

		$tables_status[ $key ] = array(
			'info' => $table_info,
			'exists' => $exists,
			'row_count' => $row_count
		);
	}
	?>
	<div class="layoutglut-table-manager" style="margin-top: 10px;">
		<!-- Table Selection -->
		<div class="layoutglut-table-list" style="background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px; padding: 15px; margin-bottom: 15px;">
			<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
				<strong><?php esc_html_e( 'Select tables to delete:', 'layoutglut' ); ?></strong>
				<label style="cursor: pointer;">
					<input type="checkbox" id="layoutglut-select-all-tables" style="margin-right: 5px;">
					<?php esc_html_e( 'Select All', 'layoutglut' ); ?>
				</label>
			</div>

			<table class="widefat" style="border: none;">
				<thead>
					<tr>
						<th style="width: 40px; padding: 8px;"></th>
						<th style="padding: 8px;"><?php esc_html_e( 'Table Name', 'layoutglut' ); ?></th>
						<th style="padding: 8px;"><?php esc_html_e( 'Description', 'layoutglut' ); ?></th>
						<th style="padding: 8px; width: 100px;"><?php esc_html_e( 'Status', 'layoutglut' ); ?></th>
						<th style="padding: 8px; width: 80px;"><?php esc_html_e( 'Records', 'layoutglut' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $tables_status as $key => $data ) : ?>
						<tr>
							<td style="padding: 8px;">
								<?php if ( $data['exists'] ) : ?>
									<input type="checkbox" class="layoutglut-table-checkbox" name="layoutglut_tables[]" value="<?php echo esc_attr( $key ); ?>">
								<?php endif; ?>
							</td>
							<td style="padding: 8px;">
								<code><?php echo esc_html( $data['info']['name'] ); ?></code>
							</td>
							<td style="padding: 8px; color: #666;">
								<?php echo esc_html( $data['info']['description'] ); ?>
							</td>
							<td style="padding: 8px;">
								<?php if ( $data['exists'] ) : ?>
									<span style="color: #46b450;">● <?php esc_html_e( 'Exists', 'layoutglut' ); ?></span>
								<?php else : ?>
									<span style="color: #999;">○ <?php esc_html_e( 'Not Created', 'layoutglut' ); ?></span>
								<?php endif; ?>
							</td>
							<td style="padding: 8px; text-align: center;">
								<?php if ( $data['exists'] ) : ?>
									<span style="background: #e5e5e5; padding: 2px 8px; border-radius: 10px; font-size: 12px;">
										<?php echo esc_html( $data['row_count'] ); ?>
									</span>
								<?php else : ?>
									<span style="color: #999;">—</span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Action Buttons -->
		<div class="layoutglut-action-buttons" style="display: flex; gap: 10px; align-items: center;">
			<button type="button" id="layoutglut-delete-selected-tables" class="button" style="background: #dc3545; color: #fff; border-color: #dc3545; padding: 8px 16px;">
				<span class="dashicons dashicons-trash" style="margin-top: 3px;"></span>
				<?php esc_html_e( 'Delete Selected Tables', 'layoutglut' ); ?>
			</button>
			<button type="button" id="layoutglut-delete-all-tables" class="button button-link-delete" style="padding: 8px 16px;">
				<span class="dashicons dashicons-warning" style="margin-top: 3px;"></span>
				<?php esc_html_e( 'Delete ALL Tables', 'layoutglut' ); ?>
			</button>
			<span class="spinner" id="layoutglut-delete-spinner" style="float: none; margin-left: 10px;"></span>
		</div>

		<p class="description" style="margin-top: 10px; color: #dc3545;">
			<strong><?php esc_html_e( 'Warning: Deleting tables is irreversible. Always backup your database first!', 'layoutglut' ); ?></strong>
		</p>
	</div>

	<!-- Confirmation Modal -->
	<div id="layoutglut-delete-modal" style="display: none;">
		<div class="layoutglut-modal-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 100000;"></div>
		<div class="layoutglut-modal-content" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; padding: 30px; border-radius: 8px; max-width: 500px; width: 90%; z-index: 100001; box-shadow: 0 5px 30px rgba(0,0,0,0.3);">
			<h2 style="margin-top: 0; color: #dc3545;">
				<span class="dashicons dashicons-warning" style="font-size: 24px; margin-right: 10px;"></span>
				<span id="layoutglut-modal-title"><?php esc_html_e( 'Confirm Deletion', 'layoutglut' ); ?></span>
			</h2>
			<p id="layoutglut-modal-message" style="font-size: 14px; line-height: 1.6;"></p>
			<div id="layoutglut-modal-tables" style="max-height: 200px; overflow-y: auto; margin: 15px 0; padding: 10px; background: #f9f9f9; border-radius: 4px;"></div>
			<p style="font-weight: bold; color: #dc3545; background: #fff3cd; padding: 10px; border-radius: 4px;">
				<?php esc_html_e( 'This action is IRREVERSIBLE. Please confirm you have a backup.', 'layoutglut' ); ?>
			</p>
			<div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
				<button type="button" id="layoutglut-cancel-delete" class="button button-secondary">
					<?php esc_html_e( 'Cancel', 'layoutglut' ); ?>
				</button>
				<button type="button" id="layoutglut-confirm-delete" class="button" style="background: #dc3545; color: #fff; border-color: #dc3545;">
					<span class="dashicons dashicons-trash" style="margin-top: 3px;"></span>
					<span id="layoutglut-confirm-btn-text"><?php esc_html_e( 'Yes, Delete', 'layoutglut' ); ?></span>
				</button>
			</div>
		</div>
	</div>

		<?php wp_add_inline_script('layoutglut-dynamic-js', 'jQuery(document).ready(function($) {
		var selectedTables = [];
		var deleteAll = false;

		// Select/Deselect all checkboxes
		$(\'#layoutglut-select-all-tables\').on(\'change\', function() {
			$(\'.layoutglut-table-checkbox\').prop(\'checked\', $(this).prop(\'checked\'));
		});

		// Update "Select All" when individual checkboxes change
		$(document).on(\'change\', \'.layoutglut-table-checkbox\', function() {
			var total = $(\'.layoutglut-table-checkbox\').length;
			var checked = $(\'.layoutglut-table-checkbox:checked\').length;
			$(\'#layoutglut-select-all-tables\').prop(\'checked\', total === checked);
		});

		// Delete selected tables
		$(\'#layoutglut-delete-selected-tables\').on(\'click\', function() {
			selectedTables = [];
			$(\'.layoutglut-table-checkbox:checked\').each(function() {
				selectedTables.push($(this).val());
			});

			if (selectedTables.length === 0) {
				alert(\'<?php echo esc_js( __( \'Please select at least one table to delete.\', \'layoutglut\' ) ); ?>\');
				return;
			}

			deleteAll = false;
			showModal(selectedTables);
		});

		// Delete all tables
		$(\'#layoutglut-delete-all-tables\').on(\'click\', function() {
			var allTables = [];
			$(\'.layoutglut-table-checkbox\').each(function() {
				allTables.push($(this).val());
			});

			if (allTables.length === 0) {
				alert(\'<?php echo esc_js( __( \'No tables exist to delete.\', \'layoutglut\' ) ); ?>\');
				return;
			}

			deleteAll = true;
			selectedTables = allTables;
			showModal(allTables, true);
		});

		// Show modal with selected tables
		function showModal(tables, isAll) {
			var $modalTables = $(\'#layoutglut-modal-tables\');
			$modalTables.empty();

			tables.forEach(function(key) {
				var name = $(\'input[value="\' + key + \'"]\').closest(\'tr\').find(\'code\').text();
				$modalTables.append(\'<div style="padding: 5px 0; border-bottom: 1px solid #eee;"><span class="dashicons dashicons-database" style="color: #666; margin-right: 5px;"></span>\' + name + \'</div>\');
			});

			if (isAll) {
				$(\'#layoutglut-modal-title\').text(\'<?php echo esc_js( __( \'Delete ALL Tables\', \'layoutglut\' ) ); ?>\');
				$(\'#layoutglut-modal-message\').text(\'<?php echo esc_js( __( \'You are about to permanently delete ALL existing Layoutglut database tables:\', \'layoutglut\' ) ); ?>\');
				$(\'#layoutglut-confirm-btn-text\').text(\'<?php echo esc_js( __( \'Yes, Delete ALL Tables\', \'layoutglut\' ) ); ?>\');
			} else {
				$(\'#layoutglut-modal-title\').text(\'<?php echo esc_js( __( \'Delete Selected Tables\', \'layoutglut\' ) ); ?>\');
				$(\'#layoutglut-modal-message\').text(\'<?php echo esc_js( __( \'You are about to permanently delete the following tables:\', \'layoutglut\' ) ); ?>\');
				$(\'#layoutglut-confirm-btn-text\').text(\'<?php echo esc_js( __( \'Yes, Delete Selected\', \'layoutglut\' ) ); ?>\');
			}

			$(\'#layoutglut-delete-modal\').show();
		}

		// Hide modal on cancel
		$(\'#layoutglut-cancel-delete, .layoutglut-modal-overlay\').on(\'click\', function() {
			$(\'#layoutglut-delete-modal\').hide();
		});

		// Confirm delete
		$(\'#layoutglut-confirm-delete\').on(\'click\', function() {
			var $btn = $(this);
			var $spinner = $(\'#layoutglut-delete-spinner\');

			$btn.prop(\'disabled\', true);
			$spinner.addClass(\'is-active\');

			$.ajax({
				url: ajaxurl,
				method: \'POST\',
				data: {
					action: \'layoutglut_delete_selected_tables\',
					tables: selectedTables,
					nonce: \'<?php echo esc_attr( wp_create_nonce( \'layoutglut_data_management\' ) ); ?>\'
				},
				success: function(response) {
					$spinner.removeClass(\'is-active\');
					$btn.prop(\'disabled\', false);
					$(\'#layoutglut-delete-modal\').hide();

					if (response.success) {
						alert(\'✅ \' + response.data.message);
						location.reload();
					} else {
						alert(\'❌ \' + response.data.message);
					}
				},
				error: function() {
					$spinner.removeClass(\'is-active\');
					$btn.prop(\'disabled\', false);
					alert(\'❌ <?php echo esc_js( __( \'An error occurred. Please try again.\', \'layoutglut\' ) ); ?>\');
				}
			});
		});
	});'); ?>
	<?php
}

/**
 * Callback function to render reset modules button
 */
function layoutglut_render_reset_modules_button() {
	?>
	<div class="layoutglut-data-action">
		<button type="button" id="layoutglut-reset-modules" class="button button-secondary" style="padding: 8px 16px;">
			<span class="dashicons dashicons-update" style="margin-top: 3px;"></span>
			<?php esc_html_e( 'Reset All Module States', 'layoutglut' ); ?>
		</button>
		<span class="spinner" id="layoutglut-reset-spinner" style="float: none; margin-left: 10px;"></span>
	</div>

		<?php wp_add_inline_script('layoutglut-dynamic-js', 'jQuery(document).ready(function($) {
		$(\'#layoutglut-reset-modules\').on(\'click\', function() {
			if (!confirm(\'<?php echo esc_js( __( \'Are you sure you want to reset all module states to disabled? Your data will be preserved.\', \'layoutglut\' ) ); ?>\')) {
				return;
			}

			var $btn = $(this);
			var $spinner = $(\'#layoutglut-reset-spinner\');

			$btn.prop(\'disabled\', true);
			$spinner.addClass(\'is-active\');

			$.ajax({
				url: ajaxurl,
				method: \'POST\',
				data: {
					action: \'layoutglut_reset_module_states\',
					nonce: \'<?php echo esc_attr( wp_create_nonce( \'layoutglut_data_management\' ) ); ?>\'
				},
				success: function(response) {
					$spinner.removeClass(\'is-active\');
					$btn.prop(\'disabled\', false);

					if (response.success) {
						alert(\'✅ \' + response.data.message);
						location.reload();
					} else {
						alert(\'❌ \' + response.data.message);
					}
				},
				error: function() {
					$spinner.removeClass(\'is-active\');
					$btn.prop(\'disabled\', false);
					alert(\'❌ <?php echo esc_js( __( \'An error occurred. Please try again.\', \'layoutglut\' ) ); ?>\');
				}
			});
		});
	});'); ?>
	<?php
}

