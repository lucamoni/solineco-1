<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Content extends Base_Wp {

	public function get_value( $post, $args ) {
		wp_enqueue_style( 'wp-block-library' );

		$value = $this->get_the_content( $post );

		return !empty( $args[0] ) ? $this->trim_value( $value, $args[0] ) : $value;
	}

	public function get_the_content( $post ) {
		if ( empty( $post ) ) {
      return '';
    }

		$content = get_the_content( null, false, $post );

		$content = apply_filters( 'the_content', $content );

		return $content;
	}

}
