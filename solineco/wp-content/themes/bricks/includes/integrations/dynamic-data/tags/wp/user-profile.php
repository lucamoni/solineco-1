<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class User_Profile extends Base_Wp {

	public function get_value( $post, $args ) {

		$user = wp_get_current_user();

		$field_type = str_replace( 'wp_user_', '', $this->name );

		$value = '';

		if ( empty( $field_type ) ) {
			return $value;
		}

		if ( 0 !== $user->ID ) {

			switch ( $field_type ) {

				case 'id':
					$value = $user->ID;
					break;

				case 'login':
				case 'email':
				case 'url':
				case 'nicename':
					$field = 'user_' . $field_type;
					$value = isset( $user->{$field} ) ? $user->{$field} : '';
					break;

				case 'description':
				case 'first_name':
				case 'last_name':
				case 'display_name':
					$value = isset( $user->{$field_type} ) ? $user->{$field_type} : '';
					break;

				case 'picture':
					// Render as image url (text context)
					$value = get_avatar_url( $user->ID );
					break;

				case 'meta':
					$meta_key = false;
					$num_words = false;

					if ( ! empty( $args ) ) {
						foreach ( $args as $arg ) {
							if ( is_numeric( $arg ) ) {
								$num_words = $arg;
							} else {
								$meta_key = $arg;
							}
						}
					}

					if ( ! empty( $meta_key ) ) {
						$value = get_user_meta( $user->ID, $meta_key, true );
					}

					if ( ! empty( $num_words ) ) {
						$value = $this->trim_value( $value, $num_words );
					}

					break;
			}
		}

		if ( $field_type !== 'meta' && ! empty( $args[0] ) ) {
			$value = $this->trim_value( $value, $args[0] );
		}

		//NOTE: Undocumented
		$value = apply_filters( 'bricks/dynamic_data/user_value/', $value, $field_type, $args );

		return wp_kses_post( $value );
	}

}
