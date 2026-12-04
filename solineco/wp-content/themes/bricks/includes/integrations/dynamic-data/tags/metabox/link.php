<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Metabox;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Link extends Base_Mb {
	/**
	 * Supported field types:
	 * - url
	 * - email
	 * - oembed
	 * - post
	 * - taxonomy_advanced, taxonomy
	 * - file
	 * - file_input
	 * - file_upload
	 * - file_advanced
	 *
	 * @param WP_Post $post
	 * @return void
	 */

	public function get_value( $post, $args ) {

		$value = rwmb_get_value( $this->field['name'], ['limit' => 1], $post->ID );

		if ( empty( $value ) ) {
			return '';
		}

		// This is a single link field. If field returns multiple, choose the first one.
		$value =  is_array( $value ) && isset( $value[0] ) ? $value[0] : $value;

		switch ( $this->field['type'] ) {
			case 'email':
				$value = 'mailto:'. trim( $value );
				break;

			case 'taxonomy_advanced':
			case 'taxonomy':
				$value = ! empty( $this->field['clone'] ) && is_array( $value ) ? $value[0] : $value;
				$value = is_a( $value, 'WP_Term' ) ? get_term_link( $value ) : '';
				break;

			case 'post':
				$value = get_permalink( $value );
				break;

			case 'file':
			case 'file_upload':
			case 'file_advanced':
				$value = isset( $value['url'] ) ? $value : current( $value );
				$value = $value['url'];
				break;
		}

		return esc_url( $value );
	}

}
