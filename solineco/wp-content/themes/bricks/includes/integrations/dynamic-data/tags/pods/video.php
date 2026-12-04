<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Pods;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Video extends Base_Pods {

	/**
	 * Bricks expects this to return an array of video url
	 * Supported field types:
	 * 	- file
	 *  - oEmbed
	 *
	 * @param WP_Post $post
	 * @return array
	 */
	public function get_value( $post, $args ) {

		$value = pods_field( $this->field['object'], $post->ID, $this->field['name'] );

		if( empty( $value ) ) {
			return '';
		}

		// Handle multiple values, select the first
		$value = isset( $value[0] ) ? $value[0] : $value;

		switch ( $this->field['type'] ) {

			case 'file':
				$value = isset( $value['guid'] ) ? $value['guid'] : ( isset( $value['ID'] ) ? wp_get_attachment_url( $value['ID'] ) : '' );
				break;

		}

		return esc_url( $value );
	}

}
