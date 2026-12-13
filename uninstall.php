<?php
/**
 * Remove LayoutGlut data when the plugin is deleted (only if the setting asks for it).
 *
 * @package LayoutGlut
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$layoutglut_settings = get_option( 'layoutglut_settings', array() );
if ( empty( $layoutglut_settings['delete_on_uninstall'] ) ) {
	return;
}

global $wpdb;
// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE %s", $wpdb->esc_like( '_layoutglut_' ) . '%' ) );
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'layoutglut_' ) . '%' ) );
// phpcs:enable
