<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Url extends Base_Wp {

	public function get_value( $post, $args ) {
		return isset($post->ID) ? esc_url( get_permalink( $post->ID ) ) : '';
	}

}
