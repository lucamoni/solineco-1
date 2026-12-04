<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Featured_Image extends Base_Wp {


	/**
	 * Bricks expects this to return an array of image IDs
	 *
	 * @param WP_Post $post
	 * @return array
	 */
	public function get_value( $post, $args ) {

		$value = get_post_thumbnail_id( $post->ID );

		// Image context
		if ( 'featured_image' == $this->name ) {
			return ! empty( $value ) ? (array)$value : [];
		}

		// Text context: {featured_image_tag:large:link}
		$render_link = false;
		$image_size = 'thumbnail';

		if ( !empty( $args ) ) {
			foreach ( $args as $arg ) {
				if ( $arg == 'link' ) {
					$render_link = true;
				} else {
					$image_size = $arg;
				}
			}
		}

		if ( 'featured_image_tag' == $this->name ) {
			$value = ! empty( $value ) ? wp_get_attachment_image( $value, $image_size, false, [] ) : '';

			if ( $render_link ) {
				$value = ! empty( $value ) ? '<a href="'. get_permalink( $post->ID ) .'">'. $value .'</a>' : '';
			}

			return $value;
		}

	}

}
