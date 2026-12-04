<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Acf;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Video extends Base_Acf {

	/**
	 * Supported field types:
	 *  - file
	 *  - oEmbed
	 *
	 * @param WP_Post $post
	 * @return string video url
	 */
	public function get_value( $post, $args ) {

		if ( 'oembed' === $this->field['type'] ) {
			$value = get_post_meta( $post->ID, $this->field['name'], true );
		} else {
			$value = $this->get_field_value( $post );
		}

		if ( empty( $value ) ) {
			return '';
		}

		if ( isset( $this->field['return_format'] ) ) {

			if ( 'array' === $this->field['return_format'] ) {

				$value = isset( $value['url'] ) ? $value['url'] : '';

			} else if ( 'id' === $this->field['return_format'] ) {

				if ( 'file' === $this->field['type'] ) {
					$value = wp_get_attachment_url( $value );
				}

			}

		}

		return esc_url( $value );
	}

}
