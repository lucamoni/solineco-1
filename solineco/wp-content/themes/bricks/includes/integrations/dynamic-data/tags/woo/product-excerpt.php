<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Woo;
use Bricks\Integrations\Dynamic_Data\Tags\Wp\Post_Excerpt as Post_Excerpt;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Product_Excerpt extends Post_Excerpt {

	public function get_value( $post, $args ) {

		if ( ! isset( $post->post_excerpt ) || $post->post_type != 'product' ) {
			return '';
		}

		$value = $this->get_the_excerpt( $post, ! empty( $args[0] ) ? $args[0] : 55 );

		return apply_filters( 'woocommerce_short_description', $value );
	}

}
