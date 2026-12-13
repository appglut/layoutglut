<?php
/**
 * Page Builder: customise the chosen full page design (what shows, layout, colours, fonts, spacing).
 *
 * One spec table describes every option. The admin builder renders its controls from it, the same
 * table is turned into CSS for the live preview (in JavaScript) and for the storefront (here), so the
 * preview and the real page cannot drift apart.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page builder settings.
 */
class LayoutGlut_Builder {

	/**
	 * Option name.
	 */
	const OPTION = 'layoutglut_builder';

	/**
	 * Scope of every rule.
	 */
	const ROOT = '.lg-page';

	/**
	 * Option spec.
	 *
	 * Per option: group (content|layout|style), type (switch|text|number|color|select|features),
	 * label, default, optional min/max/options/help/show_if, and `css`:
	 *  - switch: 'on' / 'off' lists of [selector, declarations] applied for that value;
	 *  - others: list of [selector, declarations with %s] applied when the value is set
	 *    ('' or 0 = not set); `map` turns a select value into the CSS value.
	 *
	 * @return array
	 */
	public static function spec() {
		$all_titles = self::ROOT . ' .product_title';
		$headings   = self::ROOT . ' .product_title, ' . self::ROOT . ' .lg-heading, ' . self::ROOT . ' h2, ' . self::ROOT . ' h3';
		$cards      = self::ROOT . ' .lg-file, ' . self::ROOT . ' .lg-thumb, ' . self::ROOT . ' .lg-feature, ' . self::ROOT . ' .lg-p-buy, ' . self::ROOT . ' .lg-p-files .lg-section';
		$buttons    = self::ROOT . ' .single_add_to_cart_button, ' . self::ROOT . ' button.alt, ' . self::ROOT . ' .lg-p-bar .lg-btn';

		$spec = array(
			// Content.
			'files_heading'  => array( 'content', 'text', __( 'Files heading', 'layoutglut' ), __( 'Preview files', 'layoutglut' ), array( 'help' => __( 'Leave empty to hide the heading.', 'layoutglut' ) ) ),
			'show_badge'     => array( 'content', 'switch', __( 'Sale badge', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .onsale', 'display:none!important' ) ) ) ),
			'show_rating'    => array( 'content', 'switch', __( 'Rating', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .woocommerce-product-rating, ' . self::ROOT . ' .mock-rating', 'display:none!important' ) ) ) ),
			'show_excerpt'   => array( 'content', 'switch', __( 'Short description', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .woocommerce-product-details__short-description', 'display:none!important' ) ) ) ),
			'show_meta'      => array( 'content', 'switch', __( 'SKU and categories', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .product_meta', 'display:none!important' ) ) ) ),
			'show_facts'     => array( 'content', 'switch', __( 'File summary (count and types)', 'layoutglut' ), false, array( 'on' => array( array( self::ROOT . ' .lg-p-facts', 'display:flex!important' ) ) ) ),
			'show_tabs'      => array( 'content', 'switch', __( 'Description tabs', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .woocommerce-tabs', 'display:none!important' ) ) ) ),
			'show_related'   => array( 'content', 'switch', __( 'Related products', 'layoutglut' ), true, array( 'off' => array( array( self::ROOT . ' .related, ' . self::ROOT . ' .upsells', 'display:none!important' ) ) ) ),
			'show_features'  => array( 'content', 'switch', __( 'Features strip', 'layoutglut' ), false, array() ),
			'features'       => array( 'content', 'features', __( 'Features', 'layoutglut' ), array(
				array( 'icon' => 'download', 'title' => __( 'Instant download', 'layoutglut' ), 'text' => __( 'Get your files right after payment', 'layoutglut' ) ),
				array( 'icon' => 'lock', 'title' => __( 'Secure payment', 'layoutglut' ), 'text' => __( '100% secure checkout', 'layoutglut' ) ),
				array( 'icon' => 'refresh', 'title' => __( '30-day refund', 'layoutglut' ), 'text' => __( 'Not happy? Money back', 'layoutglut' ) ),
				array( 'icon' => 'mail', 'title' => __( 'Friendly support', 'layoutglut' ), 'text' => __( 'We reply within a day', 'layoutglut' ) ),
			), array( 'show_if' => array( 'show_features' => true ) ) ),

			// Layout.
			'max_width'      => array( 'layout', 'number', __( 'Maximum width (px)', 'layoutglut' ), 0, array( 'min' => 0, 'max' => 2000, 'help' => __( '0 = the width of your theme.', 'layoutglut' ), 'css' => array( array( self::ROOT, 'max-width:%spx;margin-left:auto;margin-right:auto' ) ) ) ),
			'gap'            => array( 'layout', 'number', __( 'Space between sections (px)', 'layoutglut' ), 0, array( 'min' => 0, 'max' => 120, 'help' => __( '0 = the design default.', 'layoutglut' ), 'css' => array( array( self::ROOT, 'gap:%spx' ) ) ) ),
			'media_ratio'    => array( 'layout', 'select', __( 'Gallery shape', 'layoutglut' ), '', array( 'options' => array( '' => __( 'Design default', 'layoutglut' ), '1 / 1' => __( 'Square', 'layoutglut' ), '4 / 3' => __( 'Landscape 4:3', 'layoutglut' ), '3 / 4' => __( 'Portrait 3:4', 'layoutglut' ), '16 / 9' => __( 'Wide 16:9', 'layoutglut' ) ), 'css' => array( array( self::ROOT . ' .lg-gallery .lg-body, ' . self::ROOT . ' .lg-p-media .lg-body', 'aspect-ratio:%s!important;height:auto!important' ) ) ) ),
			'sticky_media'   => array( 'layout', 'switch', __( 'Keep the gallery in view while scrolling', 'layoutglut' ), false, array( 'on' => array( array( self::ROOT . ' .lg-p-media', 'position:sticky;top:24px;align-self:start' ) ) ) ),

			// Style.
			'accent'         => array( 'style', 'color', __( 'Accent colour', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT . ', ' . self::ROOT . ' .lg-section', '--lg-accent:%s' ) ) ) ),
			'text'           => array( 'style', 'color', __( 'Text colour', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT, 'color:%s;--lg-text:%s' ) ) ) ),
			'heading'        => array( 'style', 'color', __( 'Heading colour', 'layoutglut' ), '', array( 'css' => array( array( $headings, 'color:%s' ) ) ) ),
			'bg'             => array( 'style', 'color', __( 'Page background', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT, 'background:%s;padding:24px;border-radius:var(--lg-radius,8px)' ) ) ) ),
			'card_bg'        => array( 'style', 'color', __( 'Card background', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT . ', ' . self::ROOT . ' .lg-section', '--lg-bg:%s' ), array( $cards, 'background:%s' ) ) ) ),
			'border'         => array( 'style', 'color', __( 'Border colour', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT . ', ' . self::ROOT . ' .lg-section', '--lg-line:%s' ) ) ) ),
			'price'          => array( 'style', 'color', __( 'Price colour', 'layoutglut' ), '', array( 'css' => array( array( self::ROOT . ' .price, ' . self::ROOT . ' .price *', 'color:%s' ) ) ) ),
			'btn_bg'         => array( 'style', 'color', __( 'Button colour', 'layoutglut' ), '', array( 'css' => array( array( $buttons, 'background:%s!important;border-color:%s!important' ) ) ) ),
			'btn_text'       => array( 'style', 'color', __( 'Button text colour', 'layoutglut' ), '', array( 'css' => array( array( $buttons, 'color:%s!important' ) ) ) ),
			'radius'         => array( 'style', 'number', __( 'Corner radius (px)', 'layoutglut' ), -1, array( 'min' => -1, 'max' => 40, 'help' => __( '-1 = the design default.', 'layoutglut' ), 'css' => array( array( self::ROOT . ', ' . self::ROOT . ' .lg-section', '--lg-radius:%spx' ), array( $buttons . ', ' . self::ROOT . ' .lg-p-media img, ' . $cards, 'border-radius:%spx' ) ) ) ),
			'title_size'     => array( 'style', 'number', __( 'Title size (px)', 'layoutglut' ), 0, array( 'min' => 0, 'max' => 90, 'help' => __( '0 = the design default.', 'layoutglut' ), 'css' => array( array( $all_titles, 'font-size:%spx!important;line-height:1.15' ) ) ) ),
			'title_weight'   => array( 'style', 'select', __( 'Title weight', 'layoutglut' ), '', array( 'options' => array( '' => __( 'Design default', 'layoutglut' ), '400' => __( 'Light', 'layoutglut' ), '600' => __( 'Semi-bold', 'layoutglut' ), '800' => __( 'Extra bold', 'layoutglut' ) ), 'css' => array( array( $all_titles, 'font-weight:%s!important' ) ) ) ),
			'font'           => array( 'style', 'select', __( 'Font', 'layoutglut' ), '', array( 'options' => array( '' => __( 'Same as your theme', 'layoutglut' ), 'system' => __( 'System sans', 'layoutglut' ), 'serif' => __( 'Serif', 'layoutglut' ), 'mono' => __( 'Monospace', 'layoutglut' ), 'rounded' => __( 'Rounded', 'layoutglut' ) ), 'map' => array(
				'system'  => '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif',
				'serif'   => 'Georgia,"Times New Roman",serif',
				'mono'    => 'ui-monospace,SFMono-Regular,Menlo,Consolas,monospace',
				'rounded' => '"Nunito","Varela Round","Trebuchet MS",system-ui,sans-serif',
			), 'css' => array( array( self::ROOT . ', ' . self::ROOT . ' .lg-section', 'font-family:%s' ) ) ) ),
			'shadow'         => array( 'style', 'select', __( 'Shadow', 'layoutglut' ), '', array( 'options' => array( '' => __( 'Design default', 'layoutglut' ), 'none' => __( 'None', 'layoutglut' ), 'soft' => __( 'Soft', 'layoutglut' ), 'strong' => __( 'Strong', 'layoutglut' ) ), 'map' => array(
				'none'   => 'none',
				'soft'   => '0 4px 14px rgba(15,23,42,.08)',
				'strong' => '0 12px 32px rgba(15,23,42,.2)',
			), 'css' => array( array( $cards, 'box-shadow:%s' ) ) ) ),
		);

		$out = array();
		foreach ( $spec as $key => $s ) {
			$extra       = isset( $s[4] ) ? $s[4] : array();
			$out[ $key ] = array_merge(
				array(
					'key'       => $key,
					'group'     => $s[0],
					'type'      => $s[1],
					'label'     => $s[2],
					'default'   => $s[3],
					'templates' => null,
				),
				$extra
			);
		}

		// How each shared option acts on the ready-made designs, and which designs have that part.
		$hide   = function ( $sel ) {
			return array( 'off' => array( array( $sel, 'display:none!important' ) ) );
		};
		$boxes  = '.files li,.fc,.box,.side,.card,.feat div,.tile,.cd';
		$design = array(
			'show_badge'   => array( $hide( '.sale' ), array( 'split' ) ),
			'show_rating'  => array( $hide( '.rating' ), self::except( array( 'minimal' ) ) ),
			'show_excerpt' => array( $hide( '.lg-ex' ), self::except( array( 'document', 'pricing' ) ) ),
			'show_meta'    => array( $hide( '.meta' ), array( 'carousel', 'darkstage', 'imagelist', 'mirror', 'mosaic', 'overlay', 'sidepanels', 'split', 'splitscreen', 'tiles' ) ),
			'show_tabs'    => array( $hide( '.tabs,.tabbody' ), array( 'book', 'darkstage', 'document', 'imagelist', 'mirror', 'mosaic', 'sidepanels', 'split', 'splitscreen', 'tiles' ) ),
			'show_related' => array( $hide( '.rel,.rel-h' ), array( 'carousel', 'overlay', 'split' ) ),
			'max_width'    => array( array( 'css' => array( array( '.wrap', 'max-width:%spx' ) ) ), null ),
			'media_ratio'  => array( array( 'css' => array( array( '.viewer .vbody', 'aspect-ratio:%s;min-height:0' ) ) ), array( 'split', 'wide', 'document', 'mirror', 'darkstage', 'splitscreen', 'sidepanels', 'stickybar' ) ),
			'accent'       => array( array( 'css' => array( array( ':root', '--accent:%s' ) ) ), null ),
			'text'         => array( array( 'css' => array( array( 'body', 'color:%s' ) ) ), null ),
			'heading'      => array( array( 'css' => array( array( 'h1,h2,h3', 'color:%s' ) ) ), null ),
			'bg'           => array( array( 'css' => array( array( 'body', 'background:%s' ) ) ), null ),
			'card_bg'      => array( array( 'css' => array( array( $boxes, 'background:%s' ) ) ), null ),
			'border'       => array( array( 'css' => array( array( ':root', '--line:%s' ) ) ), null ),
			'price'        => array( array( 'css' => array( array( '.price', 'color:%s' ) ) ), self::except( array( 'darkstage' ) ) ),
			'btn_bg'       => array( array( 'css' => array( array( '.btn:not(.ghost)', 'background:%s' ) ) ), null ),
			'btn_text'     => array( array( 'css' => array( array( '.btn:not(.ghost)', 'color:%s' ) ) ), null ),
			'radius'       => array( array( 'css' => array( array( '.btn,.viewer,.vbody img,' . $boxes, 'border-radius:%spx' ) ) ), null ),
			'title_size'   => array( array( 'css' => array( array( 'h1', 'font-size:%spx!important;line-height:1.15' ) ) ), null ),
			'title_weight' => array( array( 'css' => array( array( 'h1', 'font-weight:%s!important' ) ) ), null ),
			'font'         => array( array( 'css' => array( array( 'body', 'font-family:%s' ) ) ), null ),
			'shadow'       => array( array( 'css' => array( array( '.viewer,' . $boxes, 'box-shadow:%s' ) ) ), null ),
		);
		foreach ( $out as $key => $s ) {
			if ( isset( $design[ $key ] ) ) {
				$out[ $key ]['d']         = $design[ $key ][0];
				$out[ $key ]['templates'] = $design[ $key ][1];
			} else {
				// Only meaningful on the storefront engine, not on the ready-made designs.
				$out[ $key ]['templates'] = array();
			}
		}

		// Parts that only some designs have.
		$more = array(
			self::part( 'show_feat', array( 'imagelist', 'mosaic', 'overlay', 'stickybar' ), __( 'Features strip', 'layoutglut' ), '.feat' ),
			self::part( 'show_faq', array( 'cards', 'steps', 'stickybar' ), __( 'FAQ', 'layoutglut' ), '.faq' ),
			// Free designs.
			self::part( 'th_show', array( 'split', 'imagelist', 'wide' ), __( 'Thumbnail strip', 'layoutglut' ), '.th' ),
			self::part( 'ben_show', array( 'split' ), __( 'Benefits list', 'layoutglut' ), '.ben' ),
			self::part( 'cap_show', array( 'split' ), __( 'Photo caption', 'layoutglut' ), '.cap' ),
			self::part( 'box_show', array( 'imagelist' ), __( 'File list box', 'layoutglut' ), '.box' ),
			self::part( 'buy_show', array( 'cards' ), __( 'Buy strip', 'layoutglut' ), '.buy' ),
			self::part( 'specs_show', array( 'wide' ), __( 'Specifications table', 'layoutglut' ), '.cols>div:last-child' ),
			self::part( 'pages_show', array( 'document' ), __( 'Page thumbnails', 'layoutglut' ), '.pages' ),
			self::part( 'guar_show', array( 'document' ), __( 'Guarantee list', 'layoutglut' ), '.guar' ),
			self::option(
				'cards_cols',
				'layout',
				'select',
				__( 'File cards per row', 'layoutglut' ),
				'',
				array( 'cards' ),
				array(
					'options' => array( '' => __( 'Design default', 'layoutglut' ), '2' => '2', '3' => '3', '4' => '4' ),
					'd'       => array( 'css' => array( array( '.cards', 'grid-template-columns:repeat(%s,minmax(0,1fr))', '(min-width:861px)' ) ) ),
				)
			),
			self::option(
				'stage_ratio',
				'layout',
				'select',
				__( 'Viewer shape', 'layoutglut' ),
				'',
				array( 'wide' ),
				array(
					'options' => array( '' => __( 'Design default', 'layoutglut' ), '16 / 6' => __( 'Very wide', 'layoutglut' ), '16 / 9' => '16:9', '4 / 3' => '4:3' ),
					'd'       => array( 'css' => array( array( '.stage .vbody', 'aspect-ratio:%s' ) ) ),
				)
			),
			self::option(
				'viewer_height',
				'layout',
				'number',
				__( 'Viewer height (px)', 'layoutglut' ),
				0,
				array( 'document' ),
				array(
					'min'  => 0,
					'max'  => 1200,
					'help' => __( '0 = the design default.', 'layoutglut' ),
					'd'    => array( 'css' => array( array( '.viewer .vbody', 'min-height:%spx' ) ) ),
				)
			),
		);
		foreach ( $more as $m ) {
			$out[ $m['key'] ] = $m;
		}

		/**
		 * Add Page Builder options (for example, options of your own page designs).
		 *
		 * Build each with LayoutGlut_Builder::option() / ::part(); set `templates` to the design IDs it
		 * applies to, and `d` to the rules used on the design preview.
		 *
		 * @param array $out Options by key.
		 */
		return apply_filters( 'layoutglut_builder_spec', $out );
	}

	/**
	 * All page design IDs except the given ones (null = every design).
	 *
	 * @param array $skip IDs to leave out.
	 * @return array
	 */
	private static function except( array $skip ) {
		return array_values( array_diff( array_keys( LayoutGlut_Templates::all( 'page' ) ), $skip ) );
	}

	/**
	 * Build one builder option.
	 *
	 * @param string     $key       Key.
	 * @param string     $group     content|layout|style.
	 * @param string     $type      switch|number|color|select|text.
	 * @param string     $label     Label.
	 * @param mixed      $default   Default.
	 * @param array|null $templates Design IDs it applies to (null = all).
	 * @param array      $extra     min, max, help, options (value => label), map, d (preview rules).
	 * @return array
	 */
	public static function option( $key, $group, $type, $label, $default, $templates = null, array $extra = array() ) {
		return array_merge(
			array(
				'key'       => $key,
				'group'     => $group,
				'type'      => $type,
				'label'     => $label,
				'default'   => $default,
				'templates' => $templates,
			),
			$extra
		);
	}

	/**
	 * A "show this part" switch (on by default) that hides a part of the design when switched off.
	 *
	 * @param string $key       Key.
	 * @param array  $templates Design IDs.
	 * @param string $label     Label.
	 * @param string $selector  CSS selector of the part.
	 * @return array
	 */
	public static function part( $key, array $templates, $label, $selector ) {
		return self::option( $key, 'content', 'switch', $label, true, $templates, array( 'd' => array( 'off' => array( array( $selector, 'display:none!important' ) ) ) ) );
	}

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		$d = array();
		foreach ( self::spec() as $key => $s ) {
			$d[ $key ] = $s['default'];
		}
		return $d;
	}

	/**
	 * Saved values of one design (each design keeps its own).
	 *
	 * @param string $tpl Design ID (empty = the chosen one).
	 * @return array
	 */
	public static function get( $tpl = '' ) {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$by    = isset( $saved['by'] ) && is_array( $saved['by'] ) ? $saved['by'] : array();
		unset( $saved['by'] );
		$tpl = $tpl ? $tpl : (string) LayoutGlut_Settings::get( 'page_template' );
		return wp_parse_args( isset( $by[ $tpl ] ) ? $by[ $tpl ] : array(), wp_parse_args( $saved, self::defaults() ) );
	}

	/**
	 * Values of every design.
	 *
	 * @return array Design ID => values.
	 */
	public static function get_all() {
		$out = array();
		foreach ( array_keys( LayoutGlut_Templates::all( 'page' ) ) as $id ) {
			$out[ $id ] = self::get( $id );
		}
		return $out;
	}

	/**
	 * Sanitise and save the values of one design.
	 *
	 * @param array  $input Values.
	 * @param string $tpl   Design ID.
	 * @return array Saved values.
	 */
	public static function save( array $input, $tpl = '' ) {
		$tpl   = $tpl ? $tpl : (string) LayoutGlut_Settings::get( 'page_template' );
		$clean = self::get( $tpl );
		foreach ( self::spec() as $key => $s ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$value = $input[ $key ];
			switch ( $s['type'] ) {
				case 'switch':
					$value = (bool) rest_sanitize_boolean( $value );
					break;
				case 'number':
					$value = is_numeric( $value ) ? $value + 0 : $s['default'];
					$value = max( isset( $s['min'] ) ? $s['min'] : 0, min( isset( $s['max'] ) ? $s['max'] : 10000, $value ) );
					break;
				case 'color':
					$color = sanitize_hex_color( (string) $value );
					$value = $color ? $color : '';
					break;
				case 'select':
					$value = isset( $s['options'] ) && array_key_exists( (string) $value, $s['options'] ) ? (string) $value : '';
					break;
				case 'features':
					$items = array();
					foreach ( array_slice( is_array( $value ) ? $value : array(), 0, 6 ) as $item ) {
						$item = (array) $item;
						$icon = isset( $item['icon'] ) ? sanitize_key( $item['icon'] ) : 'star';
						$items[] = array(
							'icon'  => array_key_exists( $icon, self::icons() ) ? $icon : 'star',
							'title' => isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : '',
							'text'  => isset( $item['text'] ) ? sanitize_text_field( $item['text'] ) : '',
						);
					}
					$value = $items;
					break;
				default:
					$value = sanitize_text_field( (string) $value );
			}
			$clean[ $key ] = $value;
		}
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		if ( empty( $saved['by'] ) || ! is_array( $saved['by'] ) ) {
			$saved['by'] = array();
		}
		$saved['by'][ $tpl ] = $clean;
		update_option( self::OPTION, $saved, false );
		return self::get( $tpl );
	}

	/**
	 * Restore the defaults of one design.
	 *
	 * @param string $tpl Design ID.
	 * @return array
	 */
	public static function reset( $tpl = '' ) {
		$tpl   = $tpl ? $tpl : (string) LayoutGlut_Settings::get( 'page_template' );
		$saved = get_option( self::OPTION, array() );
		if ( is_array( $saved ) && isset( $saved['by'][ $tpl ] ) ) {
			unset( $saved['by'][ $tpl ] );
			update_option( self::OPTION, $saved, false );
		}
		return self::get( $tpl );
	}

	/**
	 * Feature icons: key => glyph.
	 *
	 * @return array
	 */
	public static function icons() {
		return array(
			'download' => '⬇',
			'lock'     => '🔒',
			'refresh'  => '↺',
			'mail'     => '✉',
			'star'     => '★',
			'truck'    => '🚚',
			'shield'   => '🛡',
			'clock'    => '⏱',
		);
	}

	/**
	 * CSS for a set of values (the JavaScript twin lives in assets/src/pages/PageBuilder.jsx).
	 *
	 * @param array $values Values.
	 * @return string
	 */
	public static function css( array $values ) {
		$css = '';
		foreach ( self::spec() as $key => $s ) {
			$value = isset( $values[ $key ] ) ? $values[ $key ] : $s['default'];
			$rules = array();
			if ( 'switch' === $s['type'] ) {
				$which = $value ? 'on' : 'off';
				if ( ! empty( $s[ $which ] ) ) {
					$rules = $s[ $which ];
				}
			} elseif ( ! empty( $s['css'] ) && self::is_set( $s, $value ) ) {
				$out = isset( $s['map'] ) ? ( isset( $s['map'][ $value ] ) ? $s['map'][ $value ] : '' ) : $value;
				if ( '' !== $out ) {
					foreach ( $s['css'] as $rule ) {
						$rules[] = array( $rule[0], str_replace( '%s', (string) $out, $rule[1] ) );
					}
				}
			}
			foreach ( $rules as $rule ) {
				$css .= $rule[0] . '{' . $rule[1] . '}';
			}
		}
		return $css;
	}

	/**
	 * Whether an option has a value to apply (0 / empty = use the design default; radius uses -1).
	 *
	 * @param array $s     Option spec.
	 * @param mixed $value Value.
	 * @return bool
	 */
	private static function is_set( array $s, $value ) {
		if ( 'number' === $s['type'] ) {
			return ( isset( $s['min'] ) && $s['min'] < 0 ) ? (float) $value >= 0 : (float) $value > 0;
		}
		return '' !== $value && null !== $value;
	}

	/**
	 * Features strip HTML.
	 *
	 * @param array $values Values.
	 * @return string
	 */
	public static function features_html( array $values ) {
		if ( empty( $values['show_features'] ) || empty( $values['features'] ) ) {
			return '';
		}
		$icons = self::icons();
		$html  = '<div class="lg-features">';
		foreach ( $values['features'] as $item ) {
			$html .= '<div class="lg-feature"><span class="lg-ficon" aria-hidden="true">' . esc_html( isset( $icons[ $item['icon'] ] ) ? $icons[ $item['icon'] ] : '★' ) . '</span><div><b>' . esc_html( $item['title'] ) . '</b><small>' . esc_html( $item['text'] ) . '</small></div></div>';
		}
		return $html . '</div>';
	}

	/**
	 * Data for the admin app.
	 *
	 * @return array
	 */
	public static function for_admin() {
		$spec = array();
		foreach ( self::spec() as $key => $s ) {
			$options = array();
			if ( isset( $s['options'] ) ) {
				foreach ( $s['options'] as $value => $label ) {
					$options[] = array(
						'value' => (string) $value,
						'label' => $label,
					);
				}
			}
			$spec[] = array_merge( $s, array( 'options' => $options ) );
		}
		return array(
			'spec'   => $spec,
			'values' => self::get_all(),
			'icons'  => self::icons(),
		);
	}
}
