<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Wp;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Post_Terms extends Base_Wp {
	public function get_value( $post, $args ) {
		if ( !isset( $post->ID ) ) {
			return '';
		}

		$taxonomy = str_replace( 'post_terms_', '', $this->name );

		$terms = wp_get_post_terms( $post->ID, $taxonomy );

		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}

		//NOTE: Undocumented. Let Bricks know how to render the terms: with links to their archives or not
		$has_links = apply_filters( 'bricks/render_dynamic_data_post_terms_links', true, $post, $taxonomy );

		$output = [];

		foreach ( $terms as $term ) {

			$item = $term->name;

			if ( $has_links ) {
				$url = get_term_link( $term );

				if ( ! empty( $url ) && !is_wp_error( $url ) ) {
					$item = '<a href="' . esc_url( $url ) . '">' . $item . '</a>';
				}
			}

			$output[] = $item;
		}

		return implode( ', ', $output );
	}
}
