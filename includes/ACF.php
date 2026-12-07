<?php
namespace LeadEngagement;

defined( 'ABSPATH' ) || exit;

class ACF {
	public function __construct() {
		add_action( 'acf/init', [ $this, 'options_pages' ] );
	}

	public function options_pages(): void {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page( [
				'page_title' => __( 'Lead Engagement Settings', 'lead-engagement' ),
				'menu_title' => __( 'Lead Engagement', 'lead-engagement' ),
				'menu_slug'  => 'lead-engagement-settings',
				'capability' => 'manage_options',
				'redirect'   => false,
			] );
		}
	}
}