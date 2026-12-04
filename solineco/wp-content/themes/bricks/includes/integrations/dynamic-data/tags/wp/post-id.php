<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Id extends Base_Wp {

	public function get_value( $post, $args ) {
		return isset($post->ID) ? $post->ID : '';
	}

}
