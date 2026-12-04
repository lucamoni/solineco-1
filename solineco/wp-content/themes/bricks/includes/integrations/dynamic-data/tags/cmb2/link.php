<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Cmb2;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Link extends Base_Cmb2 {

	/**
	 * Supported field types:
	 * - text_email
	 * - text_url
	 * - oembed
	 * - file
	 * - file_list
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$value = get_post_meta( $post->ID, $this->field['name'], true );

		if ( empty( $value ) ) {
			return '';
		}

		if ( is_array( $value ) ) {
			$value = current( $value );
		}

		switch ( $this->field['type'] ) {

			case 'text_email':
				$value = 'mailto:'. trim( $value );
				break;

		}

		return esc_url( $value );
	}

}
