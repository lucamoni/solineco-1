<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Pods;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Link extends Base_Pods {

	/**
	 * Supported field types:
	 *  - website
	 *  - email
	 * 	- file
	 * 	- oembed
	 *  - pick
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$value = pods_field( $this->field['object'], $post->ID, $this->field['name'], true );

		switch ( $this->field['type'] ) {

			case 'file':
				$value = isset( $value['guid'] ) ? $value['guid'] : ( isset( $value['ID'] ) ? wp_get_attachment_url( $value['ID'] ) : '' );
				break;

			case 'pick':
				$value = isset( $value['ID'] ) ? get_permalink( $value['ID'] ) : '';
				break;

			case 'email':
				$value = 'mailto:'. trim( $value );
				break;
		}


		if ( empty( $value ) ) {
			return '';
		}

		return esc_url( $value );
	}

}
