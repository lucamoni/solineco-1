<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Woo;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Product_Rating extends Base_Woo {

	public function get_value( $post, $args ) {

		if ( ! isset( $post->ID ) || $post->post_type != 'product' || ! wc_review_ratings_enabled() ) {
			return '';
		}

		$product = wc_get_product( $post->ID );

		if ( ! $product ) {
			return '';
		}

		// $rating_count = $product->get_rating_count();
		// $review_count = $product->get_review_count();
		$average = $product->get_average_rating();

		return wc_get_rating_html( $average );
	}

}
