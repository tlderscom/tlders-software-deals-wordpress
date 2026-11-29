<?php
namespace TLDers\SoftwareDeals;

use TLDers\Core\DealsModule;
use WP_Post;

defined( 'ABSPATH' ) || exit;

final class Module extends DealsModule {

	public function slug(): string {
		return 'software-deals';
	}

	public function name(): string {
		return 'TLDers Software Deals';
	}

	public function version(): string {
		return '0.1.0';
	}

	public function description(): string {
		return __( 'SaaS, software, WordPress plugin and theme deals.', 'tlders-software-deals' );
	}

	public function post_type(): string {
		return 'tlders_software_deal';
	}

	public function shortcode_tag(): string {
		return 'tlders_software_deals';
	}

	protected function labels(): array {
		return array(
			'singular' => __( 'Software Deal', 'tlders-software-deals' ),
			'plural'   => __( 'Software Deals', 'tlders-software-deals' ),
		);
	}

	protected function rewrite_slug(): string {
		return 'software-deals';
	}

	protected function menu_title(): string {
		return __( 'Software Deals Settings', 'tlders-software-deals' );
	}

	protected function merchant_label(): string {
		return __( 'Vendor', 'tlders-software-deals' );
	}

	protected function extra_group_title(): string {
		return __( 'Product', 'tlders-software-deals' );
	}

	public static function categories(): array {
		return array(
			'saas'             => __( 'SaaS / web app', 'tlders-software-deals' ),
			'wordpress-plugin' => __( 'WordPress plugin', 'tlders-software-deals' ),
			'wordpress-theme'  => __( 'WordPress theme', 'tlders-software-deals' ),
			'desktop'          => __( 'Desktop software', 'tlders-software-deals' ),
			'mobile'           => __( 'Mobile app', 'tlders-software-deals' ),
			'security'         => __( 'VPN & security', 'tlders-software-deals' ),
			'course'           => __( 'Course / ebook', 'tlders-software-deals' ),
			'other'            => __( 'Other', 'tlders-software-deals' ),
		);
	}

	protected function extra_fields(): array {
		return array(
			'product'   => array( 'group' => 'extra', 'type' => 'string', 'label' => __( 'Product', 'tlders-software-deals' ), 'help' => __( 'e.g. Elementor Pro, NordVPN', 'tlders-software-deals' ) ),
			'category'  => array( 'group' => 'extra', 'type' => 'select', 'label' => __( 'Category', 'tlders-software-deals' ), 'options' => self::categories(), 'default' => 'saas' ),
			'lifetime'  => array( 'group' => 'extra', 'type' => 'boolean', 'label' => __( 'Lifetime deal', 'tlders-software-deals' ), 'help' => __( 'Pay once instead of a subscription.', 'tlders-software-deals' ) ),
			'platforms' => array( 'group' => 'extra', 'type' => 'string', 'label' => __( 'Platforms', 'tlders-software-deals' ), 'help' => __( 'e.g. Windows, macOS, iOS', 'tlders-software-deals' ) ),
			'license'   => array( 'group' => 'extra', 'type' => 'string', 'label' => __( 'License', 'tlders-software-deals' ), 'help' => __( 'e.g. 1 site, 5 devices, unlimited users', 'tlders-software-deals' ) ),
		);
	}

	protected function filter_map(): array {
		return array(
			'vendor'   => 'merchant',
			'product'  => 'product',
			'category' => 'category',
			'lifetime' => 'lifetime_flag',
		);
	}

	protected function hooks(): void {
		parent::hooks();
		add_filter( 'tlders_deal_data', array( $this, 'enrich' ), 10, 3 );
	}

	public function enrich( array $d, WP_Post $post, $module ): array {
		if ( $module === $this ) {
			$d['lifetime_flag'] = $d['lifetime'] ? 'yes' : 'no'; // For [tlders_software_deals lifetime="yes"].
		}
		return $d;
	}

	protected function meta_line( array $d ): string {
		$parts = array();
		$cats  = self::categories();
		if ( isset( $cats[ $d['category'] ] ) ) {
			$parts[] = $cats[ $d['category'] ];
		}
		foreach ( array( 'platforms', 'license' ) as $k ) {
			if ( '' !== (string) $d[ $k ] ) {
				$parts[] = $d[ $k ];
			}
		}
		$html = $parts ? '<p class="tlders-deal__meta">' . esc_html( implode( ' · ', $parts ) ) . '</p>' : '';
		if ( $d['lifetime'] ) {
			$html = '<p class="tlders-deal__badges"><span class="tlders-deal__badge tlders-deal__badge--excl">' . esc_html__( 'Lifetime deal', 'tlders-software-deals' ) . '</span></p>' . $html;
		}
		return $html;
	}
}
