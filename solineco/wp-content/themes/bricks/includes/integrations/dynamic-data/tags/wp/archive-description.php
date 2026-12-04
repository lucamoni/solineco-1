<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Archive_Description extends Base_Wp {

	public function get_value( $post, $args ) {
		$value = get_the_archive_description();
		return !empty( $args[0] ) ? $this->trim_value( $value, $args[0] ) : $value;
	}

}
