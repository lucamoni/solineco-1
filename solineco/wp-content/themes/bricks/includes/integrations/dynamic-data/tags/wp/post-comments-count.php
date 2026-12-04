<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Comments_Count extends Base_Wp {

	public function get_value( $post, $args ) {
		return get_comments_number( $post );
	}

}
