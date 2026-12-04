<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Comments extends Base_Wp {

	public function get_value( $post, $args ) {
		$comments_number = get_comments_number( $post );
		// Translators: %s = the number of comments
		return sprintf( _nx( '%s comment', '%s comments', $comments_number, 'Translators: %s = the number of comments', 'bricks' ), $comments_number );
	}

}
