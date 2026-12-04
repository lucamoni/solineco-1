<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Acf;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Text extends Base_Acf {

	public function get_value( $post, $args ) {

		$value = $this->get_field_value( $post );

		if ( empty( $value ) ) {
			return '';
		}

		switch ( $this->field['type'] ) {

			case 'select':
			case 'checkbox':
			case 'radio':
			case 'button_group':
				$value = $this->process_choices_fields( $value );
				break;

			case 'true_false':
				$value = $value ? esc_html__( 'True', 'bricks' ) : esc_html__( 'False', 'bricks' );
				break;

			case 'user':
				$value = $this->process_user_field( $value );
				break;

			case 'google_map':
				$value = $this->process_google_map_field( $value );
				break;

			case 'taxonomy':
				$value = $this->process_taxonomy_field( $value );
				break;

			case 'image':

				if ( ! empty( $this->field['return_format'] ) ) {

					if ( 'array' === $this->field['return_format'] ) {
						$value = isset( $value['url'] ) ? $value['url'] : '';
					} else if ( 'id' === $this->field['return_format'] ) {
						$value = wp_get_attachment_image_url( $value, 'full' );
					}

				}
				break;

		}

		// When using {my_tag:20}
		if ( !empty( $args[0] ) && is_numeric(  $args[0] ) ) {
			$value = wp_trim_words( $value, $args[0], '' );
		}

		return $value;
	}


	public function process_choices_fields( $value ) {

		$value = (array) $value;

		if ( ! empty( $this->field['return_format'] ) ) {
			if ( 'array' === $this->field['return_format'] ) {
				if ( isset( $value['label'] ) ) {
					unset( $value['value'] );
				} else {
					$value = wp_list_pluck( $value, 'label' );
				}
			} else if ( 'value' === $this->field['return_format']  ) {
				$value = array_intersect_key( $this->field['choices'], array_fill_keys( $value, '' ) );
			}
		}

		$value = implode( ', ', $value );

		return $value;

	}


	public function process_user_field( $users ) {

		// ACF allows for single or multiple users
		$users = $this->field['multiple'] ? $users : [ $users ];
		$value = [];

		foreach ( $users as $user ) {
			$user_obj = 'id' === $this->field['return_format'] ? get_user_by( 'id', $user ) : (object) $user;
			if ( ! empty( $user_obj->display_name ) ) {
				$value[] = $user_obj->display_name;
			}
		}

		$value = implode( ', ', $value );

		return $value;
	}


	public function process_google_map_field( $value ) {
		//NOTE: Undocumented. By default, the google map field will show as an address, if ACF version >= 5.6.8 @see https://www.advancedcustomfields.com/resources/google-map/
		$show_as_address = apply_filters( 'bricks/acf/google_map/show_as_address', defined('ACF_VERSION') && version_compare( ACF_VERSION, '5.6.8', '>='), $value, $this->field );

		$output = [];

		if ( $show_as_address ) {
			// NOTE: Undocumented. Filter or order the address parts
			$address_parts = apply_filters( 'bricks/acf/google_map/address_parts', [ 'street_name', 'street_number', 'city', 'state', 'post_code', 'country' ], $value, $this->field );

			foreach ( $address_parts as $key ) {
				if ( ! empty( $value[$key] ) ) {
					$output[] = sprintf( '<span class="acf-map-%s">%s</span>', $key, $value[$key] );
				}
			}

		} else {
			foreach ( ['lat', 'lng'] as $key ) {
				if ( ! empty( $value[$key] ) ) {
					$output[] = sprintf( '<span class="acf-map-%s">%s</span>, ', $key, $value[$key] );
				}
			}
		}

		// NOTE: Undocumented.
		return apply_filters( 'bricks/acf/google_map/text_output', implode( ', ', $output ), $value, $this->field );
	}

	public function process_taxonomy_field( $value ) {
		$value = (array) $value;

		/**
		 * NOTE: Undocumented
		 */
		$show_as_link = apply_filters( 'bricks/acf/taxonomy/show_as_link', true, $value, $this->field );

		$output = [];

    foreach ( $value as $term ) {
			$term = is_a( $term, 'WP_Term' ) ? $term : get_term_by( 'id', $term, $this->field['taxonomy'] );

			if ( $term ) {
				$output[] = $show_as_link ? '<a href="'. esc_url( get_term_link( $term ) ) .'">'. esc_html( $term->name ) .'</a>' : esc_html( $term->name );
			}
		}

		$output = implode( ', ', $output );

		return $output;
	}

}
