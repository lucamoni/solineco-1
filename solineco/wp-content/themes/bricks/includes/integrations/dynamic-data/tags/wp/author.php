<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Author extends Base_Wp {

	public function get_value( $post, $args ) {

		$author_id = $this->get_author_id( $post );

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

		switch ( $this->name ) {

			case 'author_id':
				$value = $author_id;
				break;

			case 'author_name':
				if ( get_the_author_meta( 'user_firstname', $author_id ) || get_the_author_meta( 'user_lastname', $author_id ) ) {
					$value = trim( get_the_author_meta( 'user_firstname', $author_id ) . ' ' . get_the_author_meta( 'user_lastname', $author_id ) );
				} else {
					$value = trim( get_the_author_meta( 'display_name', $author_id ) );
				}

				$value = $num_words ? $this->trim_value( $value, $num_words ) : $value;
				break;

			case 'author_email':
				$value = get_the_author_meta( 'email', $author_id );

				$value = is_email( $value ) ? $value : '';

				$aria_label = sprintf( __( 'Send email to %s', 'bricks' ), $value );

				$value = $render_link && ! empty( $value ) ? '<a href="mailto:'. trim( $value ) .'" aria-label="'. esc_attr( $aria_label ) .'">'. esc_html( $value ) .'</a>' : $value;
				break;

			case 'author_bio':
				$value = get_the_author_meta( 'description', $author_id );
				$value = $num_words ? $this->trim_value( $value, $num_words ) : $value;
				break;

			case 'author_website':
				$value = get_the_author_meta( 'url', $author_id );

				$aria_label = sprintf( __( 'Visit the website %s', 'bricks' ), $value );

				$value = $render_link && ! empty( $value ) ? '<a href="'. esc_url( $value ) .'" aria-label="'. esc_attr( $aria_label ) .'">'. esc_html( $value ) .'</a>' : $value;
				break;

			case 'author_avatar':
				$size = empty( $num_words ) ? 96 : $num_words;

				$alt = sprintf( esc_html__( 'Avatar image of %s', 'bricks' ), get_the_author_meta( 'display_name', $author_id ) );

				// @see: https://developer.wordpress.org/reference/functions/get_avatar/
				$value = get_avatar( $author_id, $size, '', $alt );
				break;
		}

		return $value;
	}

	public function get_author_id( $post ) {
		return isset( $post->post_author ) ? $post->post_author : 0;
	}

}
