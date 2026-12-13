<?php
/**
 * Design templates for the product page section and the shop / archive preview button.
 * The free plugin ships 5 per place; add-ons register more with the `layoutglut_templates` filter.
 *
 * @package LayoutGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * Templates registry.
 */
class LayoutGlut_Templates {

	/**
	 * Places that have templates.
	 *
	 * @return string[]
	 */
	public static function contexts() {
		return array( 'page', 'product', 'gallery', 'shop', 'archive' );
	}

	/**
	 * Full product page designs.
	 *
	 * Each: name, description, media (gallery = images and files in one viewer, image = the product
	 * image, none = no image), files (file list template of the product section, '' = files are in the
	 * gallery), mode (how the files open), gallery template for media = gallery ('' = the setting).
	 *
	 * @return array
	 */
	private static function page_templates() {
		return array(
			'split'    => array( __( 'Split', 'layoutglut' ), __( 'Gallery with images and files on the left, title, price and buy box on the right.', 'layoutglut' ), 'gallery', '', 'inline', '' ),
			'imagelist' => array( __( 'Image + file list', 'layoutglut' ), __( 'Featured image on the left; details, a file list and Preview buttons on the right.', 'layoutglut' ), 'image', 'classic', 'modal', '' ),
			'cards'    => array( __( 'Cards only', 'layoutglut' ), __( 'No product image: a centered header and big file cards that open in a popup.', 'layoutglut' ), 'none', 'cards', 'modal', '' ),
			'wide'     => array( __( 'Wide stage', 'layoutglut' ), __( 'A wide gallery across the page, details and description in two columns below.', 'layoutglut' ), 'gallery', '', 'inline', 'dots' ),
			'document' => array( __( 'Document first', 'layoutglut' ), __( 'The file viewer is the main content; a side column holds the image and buy box.', 'layoutglut' ), 'image', 'hero', 'inline', '' ),
		);
	}

	/**
	 * Templates of the product page section.
	 *
	 * Each: name, desc, (unused), layout (list|grid|buttons), mode ('' = setting, inline forces inline).
	 *
	 * @return array
	 */
	private static function product_templates() {
		return array(
			'classic'   => array( __( 'Classic list', 'layoutglut' ), __( 'Bordered rows with file icon, size and a Preview link.', 'layoutglut' ), false, 'list', '' ),
			'cards'     => array( __( 'Cards', 'layoutglut' ), __( 'A grid of file cards with large icons.', 'layoutglut' ), false, 'grid', '' ),
			'pills'     => array( __( 'Pill buttons', 'layoutglut' ), __( 'Compact rounded buttons in one row.', 'layoutglut' ), false, 'buttons', '' ),
			'hero'      => array( __( 'Viewer first', 'layoutglut' ), __( 'A big viewer on top, small file buttons under it.', 'layoutglut' ), false, 'buttons', 'inline' ),
			'sidebar'   => array( __( 'Sidebar', 'layoutglut' ), __( 'File list on the left, viewer on the right.', 'layoutglut' ), false, 'list', 'inline' ),
		);
	}

	/**
	 * Templates of the gallery that replaces the product image.
	 *
	 * Each: name, desc.
	 *
	 * @return array
	 */
	private static function gallery_templates() {
		return array(
			'below'  => array( __( 'Classic with caption', 'layoutglut' ), __( 'Square thumbnails under the viewer, with the file name, type and position shown as a caption.', 'layoutglut' ), 'split' ),
			'left'   => array( __( 'Side rail + badges', 'layoutglut' ), __( 'A vertical thumbnail rail on the left, with a file count and file type badges over the viewer.', 'layoutglut' ), 'narrow' ),
			'right'  => array( __( 'Rail right + actions', 'layoutglut' ), __( 'Thumbnails on the right and Full screen / Open buttons under the viewer.', 'layoutglut' ), 'mirror' ),
			'grid'   => array( __( 'Grouped grid', 'layoutglut' ), __( 'Photos and Files in separate labelled groups, with a short benefits row underneath.', 'layoutglut' ), 'top' ),
			'dots'   => array( __( 'Slider', 'layoutglut' ), __( 'A slider with arrows, counter, dots, a progress bar and a centered caption.', 'layoutglut' ), 'center' ),
		);
	}

	/**
	 * Templates of the product card button (shop and archive).
	 *
	 * Each: name, desc, (unused), style (button|icon|link).
	 *
	 * @return array
	 */
	private static function card_templates() {
		return array(
			'solid'     => array( __( 'Solid button', 'layoutglut' ), __( 'Filled button in your accent colour.', 'layoutglut' ), false, 'button' ),
			'outline'   => array( __( 'Outline button', 'layoutglut' ), __( 'Bordered button that fills on hover.', 'layoutglut' ), false, 'button' ),
			'icon'      => array( __( 'Round icon', 'layoutglut' ), __( 'A small round eye icon.', 'layoutglut' ), false, 'icon' ),
			'link'      => array( __( 'Text link', 'layoutglut' ), __( 'An underlined text link.', 'layoutglut' ), false, 'link' ),
			'block'     => array( __( 'Full width', 'layoutglut' ), __( 'A full-width soft button under the card.', 'layoutglut' ), false, 'button' ),
		);
	}

	/**
	 * Templates of a place, as arrays.
	 *
	 * @param string $context page|product|gallery|shop|archive.
	 * @return array id => { id, name, desc, layout?, mode?, style? }
	 */
	public static function all( $context ) {
		$out = array();
		if ( 'page' === $context ) {
			foreach ( self::page_templates() as $id => $t ) {
				$out[ $id ] = array(
					'id'      => $id,
					'name'    => $t[0],
					'desc'    => $t[1],
					'media'   => $t[2],
					'files'   => $t[3],
					'mode'    => $t[4],
					'gallery' => $t[5],
				);
			}
		} elseif ( 'gallery' === $context ) {
			foreach ( self::gallery_templates() as $id => $t ) {
				$out[ $id ] = array(
					'id'     => $id,
					'name'   => $t[0],
					'desc'   => $t[1],
					'orient' => isset( $t[2] ) ? $t[2] : 'split',
				);
			}
		} elseif ( 'product' === $context ) {
			foreach ( self::product_templates() as $id => $t ) {
				$out[ $id ] = array(
					'id'     => $id,
					'name'   => $t[0],
					'desc'   => $t[1],
					'layout' => $t[3],
					'mode'   => $t[4],
				);
			}
		} else {
			foreach ( self::card_templates() as $id => $t ) {
				$out[ $id ] = array(
					'id'    => $id,
					'name'  => $t[0],
					'desc'  => $t[1],
					'style' => $t[3],
				);
			}
		}

		/**
		 * Templates of a place (product|shop|archive). Add-ons can add their own; a template needs
		 * matching CSS on `.lg-tpl-{id}` (product) or `.lg-ctpl-{id}` (cards).
		 *
		 * @param array  $out     Templates.
		 * @param string $context Place.
		 */
		return apply_filters( 'layoutglut_templates', $out, $context );
	}

	/**
	 * Default template of a place.
	 *
	 * @param string $context Place.
	 * @return string
	 */
	public static function default_id( $context ) {
		$defaults = array(
			'product' => 'classic',
			'page'    => 'split',
			'gallery' => 'below',
		);
		return isset( $defaults[ $context ] ) ? $defaults[ $context ] : 'solid';
	}

	/**
	 * Whether a template exists.
	 *
	 * @param string $context Place.
	 * @param string $id      Template ID.
	 * @return bool
	 */
	public static function usable( $context, $id ) {
		$all = self::all( $context );
		return isset( $all[ $id ] );
	}

	/**
	 * Template used for a place (and product).
	 *
	 * @param string $context    product|shop|archive.
	 * @param int    $product_id Product ID (0 = global only).
	 * @return array Template.
	 */
	public static function get( $context, $product_id = 0 ) {
		$all = self::all( $context );
		$id  = (string) LayoutGlut_Settings::get( $context . '_template', self::default_id( $context ) );

		/**
		 * Template ID used for a place and product (add-ons use it for per-product templates).
		 *
		 * @param string $id         Template ID.
		 * @param string $context    Place.
		 * @param int    $product_id Product ID.
		 */
		$id = (string) apply_filters( 'layoutglut_template', $id, $context, $product_id );

		if ( ! self::usable( $context, $id ) ) {
			$id = self::default_id( $context );
		}
		return $all[ $id ];
	}

	/**
	 * Templates as sent to the admin picker.
	 *
	 * @param string $context Place.
	 * @return array
	 */
	public static function for_admin( $context ) {
		$list = array_values( self::all( $context ) );
		if ( 'page' === $context ) {
			// Each page design has a ready-made responsive demo page used by the preview modal.
			foreach ( $list as $i => $t ) {
				if ( file_exists( LAYOUTGLUT_PLUGIN_DIR . 'assets/designs/page/' . $t['id'] . '.html' ) ) {
					$list[ $i ]['design'] = LAYOUTGLUT_PLUGIN_URL . 'assets/designs/page/' . $t['id'] . '.html?v=' . LAYOUTGLUT_VERSION;
				}
			}
		}
		return $list;
	}
}
