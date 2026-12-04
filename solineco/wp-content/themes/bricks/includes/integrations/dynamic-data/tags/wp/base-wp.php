<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

abstract class Base_Wp extends Base {

	public function trim_value( $value, $num_words ) {
		if ( !empty( $num_words ) && is_numeric( $num_words ) ) {
			$value = wp_trim_words( $value, $num_words, '' );
		}
		return $value;
	}

}
