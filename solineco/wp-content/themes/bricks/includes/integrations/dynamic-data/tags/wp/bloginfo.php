<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Bloginfo extends Base_Wp {

	public function get_value( $post, $args ) {

		$value = '';

		switch ( $this->name ) {
			case 'site_title':
				$value = get_bloginfo('name','display');
				break;

			case 'site_tagline':
				$value = get_bloginfo( 'description', 'display' );
				break;
		}

		return !empty( $args[0] ) ? $this->trim_value( $value, $args[0] ) : $value;
	}

}
