<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Acf;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Image extends Base_Acf {

	/**
	 * Bricks expects this to return an array of image IDs
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$value = $this->get_field_value( $post );

		if( empty( $value ) ) {
			return [];
		}

		// Handle both image and gallery field's type
		$value = (array) $value;

		if ( ! empty( $this->field['return_format'] ) ) {

			if ( 'array' === $this->field['return_format'] ) {
				$value = isset( $value['id'] ) ? [$value['id']] : wp_list_pluck( $value, 'id' );
			} else if ( 'url' === $this->field['return_format'] ) {
				$value = array_map( 'attachment_url_to_postid', $value );
				$value = array_filter( $value );
			}

		}

		return $value;
	}

}
