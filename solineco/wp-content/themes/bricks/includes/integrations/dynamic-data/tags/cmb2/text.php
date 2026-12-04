<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Cmb2;
use Bricks\Theme_Styles as Theme_Styles;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Text extends Base_Cmb2 {

	/**
	 * Supported field types:
	 * - text, text_small, text_medium
	 * - textarea, textarea_small, textarea_code
	 * - text_email
	 * - text_money
	 * - text_url
	 * - text_time, select_timezone, text_date
	 * - text_date_timestamp, text_datetime_timestamp, text_datetime_timestamp_timezone
	 * - colorpicker
	 * - radio, radio_inline
	 * - select
	 * - checkbox
	 * - multicheck, multicheck_inline
	 * - wysiwyg
	 * - oembed
	 * - file, file_list
	 *
	 * @param WP_Post $post
	 * @return string
	 */
	public function get_value( $post, $args ) {

		$raw = get_post_meta( $post->ID, $this->field['name'], true );

		if ( empty( $raw ) && 'checkbox' != $this->field['type'] ) {
			return '';
		}

		// If file field type
		if ( in_array( $this->field['type'], ['file', 'file_list'] ) ) {
			return $this->handle_files( $post );
		}

		// Other text field types
		$raw = empty( $this->field['repeatable'] ) || !is_array( $raw ) ? [ $raw ] : $raw;

		$output = [];

		foreach ( $raw as $row ) {
			switch ( $this->field['type'] ) {
				case 'textarea':
				case 'textarea_small':
					$output[] = wp_kses_post( nl2br( $row ) );
				break;

				case 'textarea_code':
					$theme_styles = Theme_Styles::$active_style_settings;
					$classes = isset( $theme_styles['code']['prettify'] ) ? 'prettyprint ' . $theme_styles['code']['prettify'] : '';
					$output[] = '<pre class="'. $classes .'"><code>'. esc_html( $row ) . '</code></pre>';
				break;

				case 'text_date_timestamp':
				case 'text_datetime_timestamp':
				case 'text_datetime_timestamp_timezone':
					$format = get_option('date_format');
					$format .= strpos( $this->field['type'], 'datetime' ) ? ' ' . get_option('time_format') : '';
					$output[] = date_i18n( $format, $row );
				break;

				case 'radio':
				case 'radio_inline':
				case 'select':
				case 'multicheck':
				case 'multicheck_inline':
					$value = (array) $row;
					$value = array_intersect_key( $this->field['options'], array_fill_keys( $value, '' ) );
					$output[] = implode( ', ', $value );
				break;

				case 'checkbox':
					$original_value = $row;
					$value = $original_value == 'on' ? esc_html__( 'Yes', 'bricks' ) : esc_html__( 'No', 'bricks' );
					/**
					 * NOTE: Undocumented
					 */
					$output[] = apply_filters( 'bricks/cmb2/checkbox_value', $value, $original_value, $this->field, $post );
				break;

				case 'wysiwyg':
					$output[] = apply_filters( 'the_content', $row );
				break;

				case 'oembed':
					$output[] = wp_oembed_get( esc_url( $row ) );
				break;

				default:
					$output[] = wp_kses_post( $row );
			}
		}

		$row_separator = 'wysiwyg' == $this->field['type'] ? ' ' : '<br>';

		$value = implode( $row_separator, $output );

		// When using {my_tag:20}
		if ( !empty( $args[0] ) && is_numeric(  $args[0] ) ) {
			$value = wp_trim_words( $value, $args[0], '' );
		}

		return $value;
	}

	public function handle_files( $post ) {
		if ( 'file_list' == $this->field['type'] ) {
			$raw = get_post_meta( $post->ID, $this->field['name'], true );
		}

		else {
			$id = get_post_meta( $post->ID, $this->field['name'] .'_id', true );
			$url = get_post_meta( $post->ID, $this->field['name'], true );

			if ( empty( $id ) ) {
				return '';
			}
			$raw[$id] = $url;
		}

		$output = [];

		foreach ( $raw as $id => $url ) {
			$output[] = '<a href="'. esc_url( $url ) .'">'. get_the_title( $id ) .'</a>';
		}

		return implode( '<br>', $output );
	}

}
