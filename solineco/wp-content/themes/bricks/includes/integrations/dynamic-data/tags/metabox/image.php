<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Metabox;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Image extends Base_Mb {

	/**
	 * Bricks expects this to return an array of image IDs
	 *
   * Supported field types:
	 * - file
	 * - file_input
	 * - file_upload
	 * - file_advanced
	 * - image
	 * - single_image
	 * - image_upload
	 * - image_advanced
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$raw = rwmb_get_value( $this->field['name'], null, $post->ID );

		if ( empty( $raw ) ) {
			return [];
		}

		if ( in_array( $this->field['type'], ['file_input', 'single_image'] ) || empty( $this->field['clone'] ) ) {
			$value = isset( $raw['ID'] ) || ! is_array( $raw ) ? [$raw] : $raw;
		} else {
			// Flatten the array for clones
			$value = array_merge( [],...$raw );
		}

		switch ( $this->field['type'] ) {

			case 'file_input':
				$value = array_map( 'attachment_url_to_postid', $value );
				$value = array_filter( $value );
				break;

			case 'file':
			case 'file_upload':
			case 'file_advanced':
			case 'image':
			case 'image_advanced':
			case 'image_upload':
			case 'single_image':
				$value = array_values( wp_list_pluck( $value, 'ID' ) );
				break;

		}

		return $value;

	}

}
