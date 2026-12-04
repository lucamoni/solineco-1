<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Excerpt extends Base_Wp {

	public function get_value( $post, $args ) {
		return $this->get_the_excerpt( $post, ! empty( $args[0] ) ? $args[0] : 55 );
	}

	public function get_the_excerpt( $post, $num_words ) {
		if ( empty( $post ) ) {
      return '';
    }

		if ( post_password_required( $post ) ) {
			return esc_html__( 'There is no excerpt because this is a protected post.', 'bricks' );
		}

		/**
     * Filters the retrieved post excerpt.
     *
     * @since 1.2.0
     * @since 4.5.0 Introduced the `$post` parameter.
     *
     * @param string  $post_excerpt The post excerpt.
     * @param WP_Post $post         Post object.
     */
    return $this->wp_trim_excerpt( $post->post_excerpt, $post, $num_words );
  }


  public static function wp_trim_excerpt( $text = '', $post = null, $num_words = 55 ) {
    $raw_excerpt = $text;

		// No excerpt, generate one
    if ( '' == $text ) {
      $post = get_post( $post );

      $text = get_the_content( '', false, $post );
      $text = strip_shortcodes( $text );
      $text = excerpt_remove_blocks( $text );
      $text = str_replace( ']]>', ']]&gt;', $text );
    }

		$excerpt_length = apply_filters( 'excerpt_length', $num_words );

		$excerpt_more = apply_filters( 'excerpt_more', ' '.'[&hellip;]' );

		$text = wp_trim_words( $text, $excerpt_length, $excerpt_more );

    /**
     * Filters the trimmed excerpt string.
     *
     * @param string $text The trimmed text.
     * @param string $raw_excerpt The text prior to trimming.
     *
     * @since 2.8.0
     */
    return apply_filters( 'wp_trim_excerpt', $text, $raw_excerpt );
  }

}
