<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Date extends Base_Wp {

	public function get_value( $post, $args ) {

		$value = '';
		$format_option_key = 'date_format';

		switch ( $this->name ) {
			case 'current_date':
				$value = time();
				break;

			case 'post_date':
				$value = get_post_time( 'U', false, $post, false );
				break;

			case 'post_modified':
				$value = get_post_modified_time( 'U', false, $post, false );
				break;

			case 'post_time':
				$value = get_post_time( 'U', false, $post, false );
				$format_option_key = 'time_format';
				break;
		}

		if ( empty( $value ) ) {
			return '';
		}

		// if using "g:i A" format the format will break
		$args = implode( ':', $args );

		$date_format = empty( $args ) ? get_option( $format_option_key ) : $args;

		return date_i18n( $date_format, $value );
	}

}
