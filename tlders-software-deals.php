<?php
/**
 * Plugin Name:       TLDers Software Deals
 * Plugin URI:        https://tlders.com/
 * Description:       SaaS, software, WordPress plugin and theme deals with coupon reveal, lifetime-deal badges and expiry. Shortcode: [tlders_software_deals]
 * Version:           0.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Requires Plugins:  tlders-core
 * Author:            TLDers
 * License:           GPL-2.0-or-later
 * Text Domain:       tlders-software-deals
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'tlders_core_loaded',
	static function (): void {
		if ( version_compare( TLDERS_CORE_VERSION, '0.3.0', '<' ) ) {
			add_action(
				'admin_notices',
				static function (): void {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'TLDers Software Deals needs TLDers Core 0.3.0 or newer. Please update TLDers Core.', 'tlders-software-deals' ) . '</p></div>';
				}
			);
			return;
		}
		require_once __DIR__ . '/src/Module.php';
		( new TLDers\SoftwareDeals\Module( __FILE__ ) )->boot();
	}
);

register_activation_hook(
	__FILE__,
	static function (): void {
		update_option( 'tlders_flush_software-deals', 1 );
	}
);

register_deactivation_hook(
	__FILE__,
	static function (): void {
		wp_clear_scheduled_hook( 'tlders_deals_cleanup_software-deals' );
		flush_rewrite_rules();
	}
);

add_action(
	'admin_notices',
	static function (): void {
		if ( ! did_action( 'tlders_core_loaded' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'TLDers Software Deals requires the TLDers Core plugin.', 'tlders-software-deals' ) . '</p></div>';
		}
	}
);
