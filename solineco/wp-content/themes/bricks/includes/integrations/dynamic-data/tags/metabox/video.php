<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Metabox;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Video extends Base_Mb {

	/**
	 * Supported field types:
	 * - file
	 * - file_input
	 * - file_upload
	 * - file_advanced
	 * - oEmbed
	 * - video
	 *
	 * @param WP_Post $post
	 * @return string video url
	 */
	public function get_value( $post, $args ) {

		$value = rwmb_get_value( $this->field['name'], ['limit' => 1], $post->ID );

		if ( empty( $value ) ) {
			return '';
		}

		// Handle multiple values, select the first
		$value =  is_array( $value ) && isset( $value[0] ) ? $value[0] : $value;

		switch ( $this->field['type'] ) {

			case 'file':
			case 'file_upload':
			case 'file_advanced':
				$value = isset( $value['url'] ) ? $value : current( $value );
				$value = $value['url'];
				break;

			case 'video':
				$value = is_array( $value ) && !isset( $value['src'] ) ? current( $value ) : $value;
				$value = isset( $value['src'] ) ? $value['src'] : '';
				break;

		}

		return esc_url( $value );
	}

}
