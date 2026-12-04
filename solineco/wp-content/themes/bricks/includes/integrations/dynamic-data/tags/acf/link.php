<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Acf;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Link extends Base_Acf {

	public function get_value( $post, $args ) {

		// oEmbed field: retrieve the link only (not the iframe)
		if ( 'oembed' === $this->field['type'] ) {
			$value = get_post_meta( $post->ID, $this->field['name'], true );
		} else {
			$value = $this->get_field_value( $post );
		}

		// This is a single link field. If field returns multiple, choose the first one.
		if ( is_array( $value ) && isset( $value[0] ) ) {
			$value = $value[0];
		}

		if ( empty( $value ) ) {
			return '';
		}

		/**
		 * Supported ACF fields (return formats):
		 *  - url
		 *  - email
		 *  - file (array, url, id)
		 *  - link (array, url)
		 *  - post_object (post object, id)
		 *  - page_link
		 *  - relationship (post object, id)
		 * 	- taxonomy (term object, term id)
		 *  - oEmbed (retrieve the embed link only)
		 */

		if ( 'email' === $this->field['type'] ) {
			$value = 'mailto:'. trim( $value );
		}

		if ( isset( $this->field['return_format'] ) ) {

			if ( 'array' === $this->field['return_format'] ) {

				$value = isset( $value['url'] ) ? $value['url'] : '';

			} else if ( 'id' === $this->field['return_format'] ) {

				if ( 'file' === $this->field['type'] ) {
					$value = wp_get_attachment_url( $value );
				} else if ( 'taxonomy' === $this->field['type'] ) {
					$value = get_term_link( $value, $this->field['taxonomy'] );
					$value = !is_wp_error( $value ) && is_string( $value ) ? $value : '';
				} else {
					$value = get_permalink( $value );
				}

			} else if ( 'object' === $this->field['return_format'] ) {

				if ( 'taxonomy' === $this->field['type'] ) {
					$value = get_term_link( $value, $this->field['taxonomy'] );
					$value = !is_wp_error( $value ) && is_string( $value ) ? $value : '';
				} else {
					$value = isset( $value->ID ) ? get_permalink( $value->ID ) : '';
				}

			}

		}

		return esc_url( $value );
	}

}
