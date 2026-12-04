<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Products_Orderby extends Element {
	public $category = 'woocommerce';
	public $name     = 'woocommerce-products-orderby';
	public $icon     = 'ti-exchange-vertical';

	public function get_label() {
		return esc_html__( 'Products orderby', 'bricks' );
	}

	public function set_controls() {
		$this->controls['orderby'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Order by items', 'bricks' ),
			'type' => 'select',
			'options' => Woocommerce_Helpers::get_default_orderby_control_options(),
			'multiple' => true,
			'description' => esc_html__( 'Leave empty to use WooCommerce default list.', 'bricks' )
		];
	}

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

		add_filter( 'woocommerce_catalog_orderby', [$this, 'woocommerce_catalog_orderby'] );

		woocommerce_catalog_ordering();

		remove_filter( 'woocommerce_catalog_orderby', [$this, 'woocommerce_catalog_orderby'] );

		wc_reset_loop();
	}

	public function woocommerce_catalog_orderby( $orderby ) {
		// Check: Show user-selected sort by options
		if ( ! empty( $this->settings['orderby'] ) ) {
			$orderby = array_intersect_key( Woocommerce_Helpers::get_default_orderby_control_options(), array_fill_keys( $this->settings['orderby'], '' ) );
		}

		return $orderby;
	}
}
