<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Pods;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Image extends Base_Pods {

	/**
	 * Bricks expects this to return an array of image IDs
	 * Supported field types:
	 * 	- file
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$value = pods_field( $this->field['object'], $post->ID, $this->field['name'] );

		if( empty( $value ) ) {
			return [];
		}

		// Handle multiple values
		$value = isset( $value['ID'] ) ? [$value['ID']] : wp_list_pluck( $value, 'ID' );

		return $value;
	}

}
