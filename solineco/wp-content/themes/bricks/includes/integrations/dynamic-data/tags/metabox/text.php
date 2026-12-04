<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Metabox;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Text extends Base_Mb {
	/**
	 * Supported field types:
	 * - text
	 * - textarea
	 * - checkbox
	 * - email
	 * - number
	 * - password
	 * - range
	 * - select_advanced
	 * - radio
	 * - select
	 * - url
	 * - autocomplete
	 * - fieldset_text
	 * - date, time, datetime
	 * - slider
	 * - color
	 * - map (by default rendered as map, or coordinates)
	 * - oembed
	 * - text_list
	 * - wysiwyg
	 * - taxonomy_advanced, taxonomy
	 * - user
	 * - file, file_input, file_upload, file_advanced
	 *
	 *
	 * @param WP_Post $post
	 * @return string
	 */
	public function get_value( $post, $args ) {

		// Special cases: map and file types
		if ( 'map' == $this->field['type'] ) {
			/**
			 * NOTE: Undocumented
			 */
			$show_as_map = apply_filters( 'bricks/metabox/show_as_map', true, $this->field, $post );
			if ( $show_as_map ) {
				return rwmb_meta( $this->field['name'], null, $post->ID );
			}
		}

		if ( in_array( $this->field['type'], ['file', 'file_input', 'file_advanced', 'file_upload' ] ) ) {
			return rwmb_the_value( $this->field['name'], null, $post->ID, false );
		}

		// The other fields
		$raw = rwmb_get_value( $this->field['name'], null, $post->ID );

		if ( empty( $raw ) && 'checkbox' != $this->field['type'] ) {
			return '';
		}

		$raw = empty( $this->field['clone'] ) || !is_array( $raw ) ? [ $raw ] : $raw;
		$output = [];

		foreach ( $raw as $clone ) {

			switch ( $this->field['type'] ) {

				case 'radio':
				case 'select':
				case 'checkbox_list':
				case 'select_advanced':
				case 'autocomplete':
					$value = (array) $clone;
					$value = array_intersect_key( $this->field['options'], array_fill_keys( $value, '' ) );
					$output[] = implode( ', ', $value );
					break;

				case 'checkbox':
					$original_value = $clone;
					$value = $original_value ? esc_html__( 'Yes', 'bricks' ) : esc_html__( 'No', 'bricks' );
					/**
					 * NOTE: Undocumented
					 */
					$output[] = apply_filters( 'bricks/metabox/checkbox_value', $value, $original_value, $this->field, $post );
					break;

				case 'fieldset_text':
					$value = (array) $clone;

					if ( isset( $this->field['options'] ) ) {
						foreach ( $this->field['options'] as $key => $label ) {
							$output[] = esc_html( $label ) . ': ' . esc_html( $value[$key] );
						}
					} else {
						$output[] = implode( ', ', array_values( $value ) );
					}
					break;

				case 'text_list':
					$value = (array) $clone;
					$output[] = esc_html( implode( ', ', array_values( $value ) ) );
					break;

				case 'map':
					$value = [];

					foreach ( ['latitude', 'longitude'] as $key ) {
						if ( ! empty( $clone[$key] ) ) {
							$value[] = sprintf( '<span class="metabox-map-%s">%s</span>, ', $key, $clone[$key] );
						}
					}

					$output[] = implode( ', ', $value );
					break;

				case 'date':
				case 'datetime':
					if ( ! empty( $this->field['timestamp'] ) ) {
						$format = get_option('date_format');
						$format .= 'datetime' == $this->field['type'] ? ' ' . get_option('time_format') : '';
						$output[] = date_i18n( $format, $clone );
					} else {
						$output[] = $clone;
					}
					break;

				case 'taxonomy_advanced':
				case 'taxonomy':
					$output[] = $this->process_taxonomy_field( $clone );
					break;

				case 'user':
					$user = get_user_by( 'id', $clone );

					if ( ! empty( $user->display_name ) ) {
						$output[] = $user->display_name;
					}
					break;

				case 'wysiwyg':
					$output[] = apply_filters( 'the_content', $clone );
					break;

				case 'oembed':
					$output[] = wp_oembed_get( esc_url( $clone ) );
					break;

				default:
					$output[] = wp_kses_post( $clone );
			}
		}

		$clone_separator = 'wysiwyg' == $this->field['type'] ? ' ' : '<br>';

		$value = implode( $clone_separator, $output );

		// When using {my_tag:20}
		if ( !empty( $args[0] ) && is_numeric(  $args[0] ) ) {
			$value = wp_trim_words( $value, $args[0], '' );
		}

		return $value;
	}

	public function process_taxonomy_field( $value ) {
		$value = is_a( $value, 'WP_Term' ) ? [$value] : $value;

		// NOTE: Undocumented
		$show_as_link = apply_filters( 'bricks/metabox/taxonomy/show_as_link', true, $value, $this->field );

		$output = [];

    foreach ( $value as $term ) {
			if ( is_a( $term, 'WP_Term' ) ) {
				$output[] = $show_as_link ? '<a href="'. esc_url( get_term_link( $term ) ) .'">'. esc_html( $term->name ) .'</a>' : esc_html( $term->name );
			}
		}

		$output = implode( ', ', $output );

		return $output;
	}
}
