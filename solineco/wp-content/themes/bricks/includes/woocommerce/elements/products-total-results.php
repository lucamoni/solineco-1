<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Products_Total_Results extends Element {
	public $category = 'woocommerce';
	public $name     = 'woocommerce-products-total-results';
	public $icon     = 'ti-info';

	public function get_label() {
		return esc_html__( 'Products total results', 'bricks' );
	}

	// public function set_controls() {}

	public function render() {
		$settings = $this->settings;

		global $wp_query;

		wc_setup_loop( [
			'name'         => 'bricks-products',
			'is_shortcode' => true,
			'is_search'    => false,
			'is_paginated' => true,
			'total'        => (int) $wp_query->found_posts,
			'total_pages'  => (int) $wp_query->max_num_pages,
			'per_page'     => (int) $wp_query->get( 'posts_per_page' ),
			'current_page' => (int) max( 1, $wp_query->get( 'paged', 1 ) )
		] );

		woocommerce_result_count();

		wc_reset_loop();
	}
}
