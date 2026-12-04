<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Products_Pagination extends Element {
	public $category = 'woocommerce';
	public $name     = 'woocommerce-products-pagination';
	public $icon     = 'ti-angle-double-right';

	public function get_label() {
		return esc_html__( 'Products pagination', 'bricks' );
	}

	public function set_controls() {
		$this->controls['justifyContent'] = [
			'tab' => 'content',
			'label' =>  esc_html__( 'Alignment', 'bricks' ),
			'type' => 'justify-content',
			'css' => [
				[
					'selector' => '.woocommerce-pagination',
					'property' => 'justify-content',
				],
			],
			'exclude' => [
				'space-between',
				'space-around',
				'space-evenly',
			],
			'inline' => true,
		];

		$this->controls['prevIcon'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Previous Icon', 'bricks' ),
			'type' => 'icon',
		];

		$this->controls['nextIcon'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Next Icon', 'bricks' ),
			'type' => 'icon',
		];

		$this->controls['endSize'] = [
			'tab' => 'content',
			'label' => esc_html__( 'End Size', 'bricks' ),
			'type' => 'number',
			'min' => 1,
			'inline' => true,
			'small' => true,
			'description' => esc_html__( 'How many numbers on either the start and the end list edges. Defaults to 3', 'bricks' ),
		];

		$this->controls['midSize'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Mid Size', 'bricks' ),
			'type' => 'number',
			'min' => 1,
			'inline' => true,
			'small' => true,
			'description' => esc_html__( 'How many numbers to either side of the current page. Default to 3.', 'bricks' ),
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
			'current_page' => (int) max( 1, $wp_query->get( 'paged', 1 ) ),
		] );

		// Hooks
		add_filter( 'woocommerce_pagination_args', [$this, 'woocommerce_pagination_args'] );

		// Render
		woocommerce_pagination();

		// Reset hooks
		remove_filter( 'woocommerce_pagination_args', [$this, 'woocommerce_pagination_args'] );

		if ( bricks_is_ajax_call() || bricks_is_builder() ) {
			wc_reset_loop();
		}
	}

	public function woocommerce_pagination_args( $args ) {
		$settings = $this->settings;

		if ( isset( $settings['prevIcon']['icon'] ) ) {
			$args['prev_text'] = '<i class="icon '. $settings['prevIcon']['icon'] .'"></i>';
		}

		if ( isset( $settings['nextIcon']['icon'] ) ) {
			$args['next_text'] = '<i class="icon '. $settings['nextIcon']['icon'] .'"></i>';
		}

		if ( isset( $settings['endSize'] ) ) {
			$args['end_size'] = $settings['endSize'];
		}

		if ( isset( $settings['midSize'] ) ) {
			$args['mid_size'] = $settings['midSize'];
		}

		return $args;
	}
}
