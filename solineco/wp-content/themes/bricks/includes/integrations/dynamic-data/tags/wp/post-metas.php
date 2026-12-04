<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Metas extends Base_Wp {

	public function get_value( $post, $args ) {

		$meta_key = str_replace( 'cf_', '', $this->name );

		$value = isset( $post->ID ) ? get_post_meta( $post->ID, $meta_key, true ) : '';

		//NOTE: Undocumented
		$value = apply_filters( 'bricks/dynamic_data/meta_value/'. $meta_key, $value, $post );

		return !empty( $args[0] ) ? $this->trim_value( $value, $args[0] ) : $value;
	}

}
