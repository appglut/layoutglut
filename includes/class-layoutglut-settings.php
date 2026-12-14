<?php
/**
 * Global settings: defaults, schema (drives the Global Settings screen) and sanitising.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings store. Everything lives in one option array.
 */
class LayoutGlut_Settings {

	const OPTION = 'layoutglut_settings';

	/**
	 * Cached settings for this request.
	 *
	 * @var array|null
	 */
	private static $cache = null;

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		$defaults = array(
			// Product page.
			'product_enabled'   => true,
			'product_position'  => 'tab',
			'product_tab_title' => __( 'File Preview', 'layoutglut' ),
			'product_tab_order' => 25,
			'product_heading'   => __( 'Preview files', 'layoutglut' ),
			'product_open_mode' => 'inline',
			'product_layout'    => 'list',
			'product_template'  => 'classic',
			'page_template'     => 'split',
			'gallery_template'  => 'below',
			'gallery_images'    => true,
			'gallery_first'     => 'images',
			// Shop & archive.
			'shop_enabled'      => true,
			'shop_contexts'     => array( 'shop', 'archive' ),
			'shop_position'     => 'after_add_to_cart',
			'shop_button_style' => 'button',
			'shop_button_text'  => __( 'Preview', 'layoutglut' ),
			'shop_template'     => 'solid',
			'archive_template'  => 'solid',
			// Viewer.
			'file_groups'       => array( 'pdf', 'word', 'excel', 'powerpoint', 'image', 'video', 'audio', 'text' ),
			'doc_service'       => 'google',
			'viewer_height'     => 640,
			'pdf_page_limit'    => 0,
			'modal_width'       => 1000,
			'show_size'         => true,
			'show_icon'         => true,
			'show_open_link'    => true,
			'load_timeout'      => 12,
			// Style.
			'accent_color'      => '#4f46e5',
			'button_text_color' => '#ffffff',
			'border_radius'     => 8,
			'custom_css'        => '',
			// Block themes: LayoutGlut templates instead of the theme's WooCommerce templates.
			'block_templates'   => array( 'product', 'shop', 'archive', 'search' ),
			// Advanced.
			'delete_on_uninstall' => false,
		);

		/**
		 * Default settings. Add-ons add their own keys here.
		 *
		 * @param array $defaults Defaults.
		 */
		return apply_filters( 'layoutglut_settings_defaults', $defaults );
	}

	/**
	 * All settings merged with defaults.
	 *
	 * @return array
	 */
	public static function all() {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION, array() );
			self::$cache = wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
			// Not a setting any more: page designs on classic themes and on block themes that use the
			// LayoutGlut product template; otherwise block themes show the file gallery in place of the product image.
			$block_theme                     = function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();
			self::$cache['product_position'] = $block_theme && ! in_array( 'product', (array) self::$cache['block_templates'], true ) ? 'replace_image' : 'page';
		}
		return self::$cache;
	}

	/**
	 * One setting.
	 *
	 * @param string $key     Key.
	 * @param mixed  $default Fallback when the key is unknown.
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$all = self::all();
		return array_key_exists( $key, $all ) ? $all[ $key ] : $default;
	}

	/**
	 * Sanitise and store settings (unknown keys are dropped).
	 *
	 * @param array $input Raw values.
	 * @return array Stored settings.
	 */
	public static function save( array $input ) {
		$current = self::all();
		$fields  = self::fields_by_key();
		$clean   = $current;

		foreach ( $input as $key => $value ) {
			if ( ! isset( $fields[ $key ] ) ) {
				continue;
			}
			$clean[ $key ] = self::sanitize_value( $fields[ $key ], $value );
		}

		update_option( self::OPTION, $clean );
		self::$cache = null;
		return self::all();
	}

	/**
	 * Restore defaults.
	 *
	 * @return array
	 */
	public static function reset() {
		update_option( self::OPTION, self::defaults() );
		self::$cache = null;
		return self::all();
	}

	/**
	 * Sanitise one value by its field type.
	 *
	 * @param array $field Field definition.
	 * @param mixed $value Raw value.
	 * @return mixed
	 */
	private static function sanitize_value( array $field, $value ) {
		switch ( $field['type'] ) {
			case 'switch':
				return (bool) rest_sanitize_boolean( $value );
			case 'number':
				$value = is_numeric( $value ) ? $value + 0 : 0;
				if ( isset( $field['min'] ) ) {
					$value = max( $field['min'], $value );
				}
				if ( isset( $field['max'] ) ) {
					$value = min( $field['max'], $value );
				}
				return $value;
			case 'color':
				$color = sanitize_hex_color( (string) $value );
				return $color ? $color : '';
			case 'select':
			case 'radio':
				$allowed = wp_list_pluck( $field['options'], 'value' );
				return in_array( $value, $allowed, true ) ? $value : $field['default'];
			case 'checkboxes':
			case 'multiselect':
				$allowed = wp_list_pluck( $field['options'], 'value' );
				return array_values( array_intersect( array_map( 'strval', (array) $value ), $allowed ) );
			case 'template':
				$value = sanitize_key( (string) $value );
				return LayoutGlut_Templates::usable( $field['context'], $value ) ? $value : LayoutGlut_Templates::default_id( $field['context'] );
			case 'textarea':
				return sanitize_textarea_field( (string) $value );
			case 'css':
				return wp_strip_all_tags( (string) $value );
			case 'tags':
				return array_values( array_filter( array_map( 'sanitize_text_field', (array) $value ) ) );
			default:
				return sanitize_text_field( (string) $value );
		}
	}

	/**
	 * Every field keyed by setting key.
	 *
	 * @return array
	 */
	public static function fields_by_key() {
		$out = array();
		foreach ( self::schema() as $tab ) {
			foreach ( $tab['sections'] as $section ) {
				foreach ( $section['fields'] as $field ) {
					$out[ $field['key'] ] = $field;
				}
			}
		}
		return $out;
	}

	/**
	 * Option list helper.
	 *
	 * @param array $map value => label.
	 * @return array
	 */
	public static function opts( array $map ) {
		$out = array();
		foreach ( $map as $value => $label ) {
			$out[] = array(
				'value' => (string) $value,
				'label' => $label,
			);
		}
		return $out;
	}

	/**
	 * Settings screen schema: tabs › sections › fields. The admin app draws it, PHP sanitises with it.
	 *
	 * @return array
	 */
	public static function schema() {
		$d = self::defaults();
		$f = static function ( $key, $type, $label, $extra = array() ) use ( $d ) {
			return array_merge(
				array(
					'key'     => $key,
					'type'    => $type,
					'label'   => $label,
					'default' => isset( $d[ $key ] ) ? $d[ $key ] : '',
				),
				$extra
			);
		};

		$schema = array(
			array(
				'key'      => 'product',
				'label'    => __( 'Product Page', 'layoutglut' ),
				'icon'     => 'box',
				'sections' => array(
					array(
						'title'  => __( 'Product page', 'layoutglut' ),
						'fields' => array(
							$f( 'product_enabled', 'switch', __( 'Show previews on product pages', 'layoutglut' ), array( 'help' => __( 'Shortcode: [layoutglut_preview] (current product) or [layoutglut_preview product="123"].', 'layoutglut' ) ) ),
							$f( 'page_template', 'template', __( 'Page design', 'layoutglut' ), array( 'context' => 'page', 'templates' => LayoutGlut_Templates::for_admin( 'page' ), 'help' => __( 'Designs the whole product page. Click Preview to see a design, and fine-tune it in the Page Builder. On block themes this needs "Use LayoutGlut templates on block themes › Product page" (Advanced tab); without it the file gallery replaces the product image instead.', 'layoutglut' ), 'show_if' => array( 'product_enabled' => true ) ) ),
							$f( 'product_heading', 'text', __( 'Heading above the file list', 'layoutglut' ), array( 'help' => __( 'Leave empty for no heading.', 'layoutglut' ) ) ),
						),
					),
					array(
						'title'  => __( 'How previews open', 'layoutglut' ),
						'fields' => array(
							$f(
								'product_open_mode',
								'radio',
								__( 'Open files', 'layoutglut' ),
								array(
									'options' => self::opts(
										array(
											'inline' => __( 'Inline, inside the page', 'layoutglut' ),
											'modal'  => __( 'In a popup', 'layoutglut' ),
										)
									),
								)
							),
						),
					),
				),
			),
			array(
				'key'      => 'shop',
				'label'    => __( 'Shop & Archive', 'layoutglut' ),
				'icon'     => 'store',
				'sections' => array(
					array(
						'title'  => __( 'Preview button on product cards', 'layoutglut' ),
						'fields' => array(
							$f( 'shop_enabled', 'switch', __( 'Show a preview button on product cards', 'layoutglut' ), array( 'help' => __( 'The button opens the product files in a popup.', 'layoutglut' ) ) ),
							$f(
								'shop_contexts',
								'checkboxes',
								__( 'Show on', 'layoutglut' ),
								array(
									'options' => self::opts(
										array(
											'shop'    => __( 'Shop page', 'layoutglut' ),
											'archive' => __( 'Category, tag and attribute archives', 'layoutglut' ),
											'search'  => __( 'Product search results', 'layoutglut' ),
											'related' => __( 'Related, upsell and other product lists', 'layoutglut' ),
										)
									),
									'show_if' => array( 'shop_enabled' => true ),
								)
							),
							$f(
								'shop_position',
								'select',
								__( 'Button position', 'layoutglut' ),
								array(
									'options' => self::opts(
										array(
											'before_title'      => __( 'Above the product title', 'layoutglut' ),
											'after_title'       => __( 'Below the product title', 'layoutglut' ),
											'after_add_to_cart' => __( 'After the add to cart button', 'layoutglut' ),
										)
									),
									'show_if' => array( 'shop_enabled' => true ),
								)
							),
							$f( 'shop_button_text', 'text', __( 'Button text', 'layoutglut' ), array( 'show_if' => array( 'shop_enabled' => true ) ) ),
						),
					),
					array(
						'title'       => __( 'Design', 'layoutglut' ),
						'description' => __( 'Shop page and archive pages (categories, tags, search) can use different templates.', 'layoutglut' ),
						'fields'      => array(
							$f( 'shop_template', 'template', __( 'Shop page template', 'layoutglut' ), array( 'context' => 'shop', 'templates' => LayoutGlut_Templates::for_admin( 'shop' ) ) ),
							$f( 'archive_template', 'template', __( 'Archive & search template', 'layoutglut' ), array( 'context' => 'archive', 'templates' => LayoutGlut_Templates::for_admin( 'archive' ) ) ),
						),
					),
				),
			),
			array(
				'key'      => 'viewer',
				'label'    => __( 'Viewer', 'layoutglut' ),
				'icon'     => 'eye',
				'sections' => array(
					array(
						'title'  => __( 'File types', 'layoutglut' ),
						'fields' => array(
							$f(
								'file_groups',
								'checkboxes',
								__( 'Preview these file types', 'layoutglut' ),
								array(
									'options' => self::opts( LayoutGlut_Files::group_labels() ),
									'help'    => __( 'PDF files open in the browser\'s viewer; DOCX, spreadsheets and text are read in the browser; other documents use an online viewer.', 'layoutglut' ),
								)
							),
						),
					),
					array(
						'title'  => __( 'Viewer', 'layoutglut' ),
						'fields' => array(
							$f(
								'doc_service',
								'radio',
								__( 'Word / Excel / PowerPoint viewer (free)', 'layoutglut' ),
								array(
									'options' => self::opts(
										array(
											'google'    => __( 'Google Docs viewer', 'layoutglut' ),
											'microsoft' => __( 'Microsoft Office viewer', 'layoutglut' ),
										)
									),
									'help'    => __( 'Both services download the file from your site, so it must be reachable from the internet (not localhost). LayoutGlut Pro renders documents on your own site instead.', 'layoutglut' ),
								)
							),
							$f( 'viewer_height', 'number', __( 'Viewer height (px)', 'layoutglut' ), array( 'min' => 240, 'max' => 2000 ) ),
							$f( 'modal_width', 'number', __( 'Popup max width (px)', 'layoutglut' ), array( 'min' => 400, 'max' => 2400 ) ),
							$f( 'load_timeout', 'number', __( 'Show a retry message after (seconds)', 'layoutglut' ), array( 'min' => 3, 'max' => 60, 'help' => __( 'The Google viewer sometimes stays blank; visitors then get a reload button.', 'layoutglut' ) ) ),
							$f( 'show_icon', 'switch', __( 'Show file type icons', 'layoutglut' ) ),
							$f( 'show_size', 'switch', __( 'Show file sizes', 'layoutglut' ) ),
							$f( 'show_open_link', 'switch', __( 'Show an "Open in new tab" link', 'layoutglut' ) ),
						),
					),
				),
			),
			array(
				'key'      => 'style',
				'label'    => __( 'Style', 'layoutglut' ),
				'icon'     => 'palette',
				'sections' => array(
					array(
						'title'  => __( 'Colors', 'layoutglut' ),
						'fields' => array(
							$f( 'accent_color', 'color', __( 'Accent color', 'layoutglut' ) ),
							$f( 'button_text_color', 'color', __( 'Button text color', 'layoutglut' ) ),
							$f( 'border_radius', 'number', __( 'Corner radius (px)', 'layoutglut' ), array( 'min' => 0, 'max' => 40 ) ),
						),
					),
					array(
						'title'  => __( 'Custom CSS', 'layoutglut' ),
						'fields' => array(
							$f( 'custom_css', 'css', __( 'Custom CSS', 'layoutglut' ), array( 'help' => __( 'Added on pages that show previews. Root class: .layoutglut', 'layoutglut' ) ) ),
						),
					),
				),
			),
			array(
				'key'      => 'advanced',
				'label'    => __( 'Advanced', 'layoutglut' ),
				'icon'     => 'sliders',
				'sections' => array(
					array(
						'title'       => __( 'Block themes', 'layoutglut' ),
						'description' => __( 'Block themes build WooCommerce pages from their own block templates, so LayoutGlut designs cannot change them. Tick a page to replace its template with a LayoutGlut one: the theme header and footer stay, LayoutGlut designs everything in between. Classic themes are not affected.', 'layoutglut' ),
						'fields'      => array(
							$f(
								'block_templates',
								'checkboxes',
								__( 'Use LayoutGlut templates on block themes for', 'layoutglut' ),
								array(
									'options' => self::opts(
										array(
											'product' => __( 'Product page (products with preview files)', 'layoutglut' ),
											'shop'    => __( 'Shop page', 'layoutglut' ),
											'archive' => __( 'Category, tag and attribute archives', 'layoutglut' ),
											'search'  => __( 'Product search results', 'layoutglut' ),
										)
									),
									'help'    => __( 'Untick all to keep the theme templates.', 'layoutglut' ),
								)
							),
						),
					),
					array(
						'title'  => __( 'Data', 'layoutglut' ),
						'fields' => array(
							$f( 'delete_on_uninstall', 'switch', __( 'Delete all LayoutGlut data when the plugin is deleted', 'layoutglut' ) ),
						),
					),
				),
			),
		);

		// Free page limit for PDF previews. With LayoutGlut Pro active, its own preview limits apply instead.
		if ( ! layoutglut_is_pro_enabled() ) {
			foreach ( $schema as $i => $tab ) {
				if ( 'viewer' === $tab['key'] ) {
					$schema[ $i ]['sections'][] = array(
						'title'  => __( 'PDF page limit', 'layoutglut' ),
						'fields' => array(
							$f(
								'pdf_page_limit',
								'number',
								__( 'Show only the first pages of a PDF', 'layoutglut' ),
								array(
									'min'  => 0,
									'max'  => 500,
									'help' => __( '0 shows the whole file. This limits what the viewer shows: the file itself still reaches the visitor\'s browser, so do not add your paid file as the preview.', 'layoutglut' ),
								)
							),
						),
					);
				}
			}
		}

		/**
		 * Global Settings schema. Add-ons add tabs (or sections) here; each field needs a default in
		 * layoutglut_settings_defaults. Field types: switch, text, textarea, css, number, color, select,
		 * radio, checkboxes, multiselect, tags.
		 *
		 * @param array $schema Tabs.
		 */
		return apply_filters( 'layoutglut_settings_schema', $schema );
	}
}
