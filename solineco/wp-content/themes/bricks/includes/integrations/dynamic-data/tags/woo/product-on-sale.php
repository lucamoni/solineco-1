<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Woo;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Product_On_Sale extends Base_Woo {
	public function get_value( $post, $args ) {
		if ( ! isset( $post->ID ) || $post->post_type != 'product' ) {
			return '';
		}

		$product = wc_get_product( $post->ID );

		return $product && $product->is_on_sale() ? apply_filters( 'woocommerce_sale_flash', '<span class="badge onsale">' . esc_html__( 'Sale!', 'bricks' ) . '</span>', $post, $product ) : '';
	}
}
