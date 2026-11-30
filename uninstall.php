<?php
/**
 * TLDers Software Deals uninstall.
 *
 * Deals and settings are kept unless "Delete a TLDers plugin's data when the plugin is deleted"
 * is ticked on the TLDers dashboard. Tracked /go/ links created in the Link Manager are kept either
 * way, because posts may still use them.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

wp_clear_scheduled_hook( 'tlders_deals_cleanup_software-deals' );

if ( ! get_option( 'tlders_delete_data' ) ) {
	return;
}

global $wpdb;
$tlders_ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'tlders_software_deal' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
foreach ( $tlders_ids as $tlders_id ) {
	wp_delete_post( (int) $tlders_id, true );
}
delete_option( 'tlders_software_deals' );
