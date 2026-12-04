<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Woo;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Product_Sku extends Base_Woo {

	public function get_value( $post, $args ) {

		if ( ! isset( $post->ID ) || $post->post_type != 'product' ) {
			return '';
		}

		$product = wc_get_product( $post->ID );

		return $product && wc_product_sku_enabled() && $product->get_sku() ? $product->get_sku() : '';
	}

}
