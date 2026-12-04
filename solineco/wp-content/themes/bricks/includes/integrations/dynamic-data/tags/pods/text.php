<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Pods;
use Bricks\Theme_Styles as Theme_Styles;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Text extends Base_Pods {

	/**
	 * Supported field types:
	 *  - text
	 *  - phone
	 *  - website
	 *  - email
	 *  - password
	 *  - paragraph
	 *  - wysiwyg
	 *  - code
	 *  - datetime
	 *  - date
	 *  - time
	 *  - number
	 *  - currency
	 *  - file
	 *  - oembed
	 *  - pick
	 *  - boolean
	 *  - color
	 *
	 * @param [type] $post
	 * @return void
	 */
	public function get_value( $post, $args ) {

		$value = pods_field_display( $this->field['object'], $post->ID, $this->field['name'] );

		if ( empty( $value ) ) {
			return '';
		}

		switch ( $this->field['type'] ) {
			case 'code':
				$theme_styles = Theme_Styles::$active_style_settings;
				$classes = isset( $theme_styles['code']['prettify'] ) ? 'prettyprint ' . $theme_styles['code']['prettify'] : '';
				$value = '<pre class="'. $classes .'"><code>'. esc_html( $value ) . '</code></pre>';
				break;

			default:
				$value = wp_kses_post( $value );
				break;
		}

		// When using {my_tag:20}
		if ( !empty( $args[0] ) && is_numeric(  $args[0] ) ) {
			$value = wp_trim_words( $value, $args[0], '' );
		}

		return $value;
	}


}
