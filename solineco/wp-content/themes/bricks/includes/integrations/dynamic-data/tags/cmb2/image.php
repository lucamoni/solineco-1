<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Cmb2;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Image extends Base_Cmb2 {
	/**
	 * Bricks expects this to return an array of image IDs
	 *
   * Supported field types:
	 * - file
	 * - file_list
	 *
	 * @param WP_Post $post
	 * @return void
	 */
	public function get_value( $post, $args ) {
		if ( 'file_list' == $this->field['type'] ) {
			$raw = get_post_meta( $post->ID, $this->field['name'], true );
			$output = ! empty( $raw ) ? array_keys( $raw ) : [];
		}

		else if ( 'file' == $this->field['type'] ) {
			$id = get_post_meta( $post->ID, $this->field['name'] .'_id', true );
			$output = ! empty( $id ) ? [ $id ] : [];
		}

		return $output;
	}
}
