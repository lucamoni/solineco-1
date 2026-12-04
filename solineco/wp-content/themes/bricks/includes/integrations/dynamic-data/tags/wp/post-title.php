<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Title extends Base_Wp {

	public function get_value( $post, $args ) {

		if ( ! isset( $post->ID ) ) {
			return '';
		}

		$render_link = false;
		$num_words = false;

		if ( !empty( $args ) ) {
			foreach ( $args as $arg ) {
				if ( is_numeric( $arg ) ) {
					$num_words = $arg;
				} else if ( $arg == 'link' ) {
					$render_link = true;
				}
			}
		}

		// Get the title
		$value = apply_filters( 'the_title', $post->post_title, $post->ID );

		// Trim title if requested
		$value = $num_words ? $this->trim_value( $value, $num_words ) : $value;

		// Read more tag
		if ( 'read_more' == $this->name ) {
			$render_link = true;

			//NOTE: Undocumented
			$read_more_title = apply_filters( 'bricks/dynamic_data/read_more', __( 'Read more', 'bricks' ), $post );
		}

		// Render html anchor if {post_title:link} or {read_more}
		if ( $render_link ) {
			$label = empty( $read_more_title ) ? $value : $read_more_title;

			$aria_label = sprintf( __( 'Read more about %s', 'bricks' ), $value );

			$value = '<a href="'. get_permalink( $post->ID ) .'" aria-label="'. esc_attr( $aria_label ) .'">'. esc_html( $label ) .'</a>';
		}

		return $value;
	}

}
