<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Cmb2;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Video extends Base_Cmb2 {

	/**
	 * Supported field types:
	 * - file
	 * - file_list
	 * - oEmbed
	 *
	 * @param WP_Post $post
	 * @return string video url
	 */
	public function get_value( $post, $args ) {

		$value = get_post_meta( $post->ID, $this->field['name'], true );

		if ( empty( $value ) ) {
			return '';
		}

		if ( is_array( $value ) ) {
			$value = current( $value );
		}

		return esc_url( $value );
	}

}
