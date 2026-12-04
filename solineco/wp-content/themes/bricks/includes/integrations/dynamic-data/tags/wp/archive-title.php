<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Archive_Title extends Base_Wp {

	public function get_value( $post, $args ) {

		$add_context = false;

		// Check for tag arguments
		if ( !empty( $args ) ) {
			foreach ( $args as $arg ) {
				if ( is_numeric( $arg ) ) {
					$num_words = $arg;
				} else if ( $arg == 'context' || $arg == 'prefix' ) {
					$add_context = true;
				}
			}
		}

		if ( ! $add_context ) {
			add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
		}

		$value = get_the_archive_title();

		if ( ! $add_context ) {
			remove_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
		}

		return !empty( $num_words ) ? $this->trim_value( $value, $num_words ) : $value;
	}

}
