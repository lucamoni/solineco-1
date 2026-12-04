<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Element_Instagram_Feed extends Element {
	public $category   = 'social';
	public $name       = 'instagram-feed';
	public $icon       = 'ti-instagram';
	public $deprecated = true; //NOTE Undocumented

	public function get_label() {
		return esc_html__( 'Instagram feed', 'bricks' );
	}

	public function set_controls() {
		$this->controls['accessTokenInfo'] = [
			'tab' => 'content',
			'content' => sprintf(
				esc_html__( 'Instagram access token required! Add token in dashboard under: %s', 'bricks' ),
				'<a href="' . Helpers::settings_url( '#tab-api-keys' ) . '" target="_blank">' . esc_html__( 'Bricks > Settings > API Keys', 'bricks' ) . '</a>'
			),
			'type' => 'info',
			'required' => ['accessTokenInstagram', '=', '', 'globalSettings'],
		];

		$this->controls['count'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show latest .. posts', 'bricks' ),
			'type' => 'number',
			'inline' => true,
			'small' => true,
			'placeholder' => 8,
		];

		$this->controls['columns'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Columns', 'bricks' ),
			'type' => 'number',
			'min' => 1,
			'breakpoints' => true, // NOTE: Undocumented
			'inline' => true,
			'small' => true,
			'placeholder' => 4,
		];

		$this->controls['gutter'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Spacing in px', 'bricks' ),
			'type' => 'number',
			'unit' => 'px',
			'inline' => true,
			'small' => true,
			'css' => [
				[
					'property' => 'padding',
					'selector' => '.bricks-instagram-feed-wrapper > li',
				],
			],
		];

		$this->controls['imageBorderRadius'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Border radius', 'bricks' ),
			'type' => 'number',
			'unit' => 'px',
			'inline' => true,
			'small' => true,
			'css' => [
				[
					'property' => 'border-radius',
					'selector' => '.bricks-instagram-feed-wrapper .image',
				],
			],
		];

		$this->controls['showLikes'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show likes', 'bricks' ),
			'type' => 'checkbox',
			'default' => true,
		];

		$this->controls['showComments'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show comments', 'bricks' ),
			'type' => 'checkbox',
			'default' => true,
		];

		$this->controls['showTags'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show tags', 'bricks' ),
			'type' => 'checkbox',
		];

		$this->controls['showDate'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show date', 'bricks' ),
			'type' => 'checkbox',
		];

		$this->controls['showLocation'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show location', 'bricks' ),
			'type' => 'checkbox',
		];

		$this->controls['showProfile'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Show profile header', 'bricks' ),
			'type' => 'checkbox',
		];

		$this->controls['avatarSize'] = [
			'tab' => 'content',
			'label' => esc_html__( 'Profile photo size', 'bricks' ),
			'type' => 'number',
			'unit' => 'px',
			'inline' => true,
			'small' => true,
			'css' => [
				[
					'property' => 'width',
					'selector' => '.bricks-instagram-user-wrapper img',
				],
			],
			'required' => ['showProfile', '!=', ''],
		];
	}

	/**
	 * https://developers.facebook.com/docs/instagram-basic-display-api/overview
	 *
	 * @param string $resource What kind of information to request (i.e. 'users/self', 'media/search' etc.)
	 * @param array $params Additional params to add to request (i.e. 'count' for media)
	 *
	 * @since 1.0
	 */
	public function get_response_body( $resource, $params = [] ) {
		$api_key = Database::get_setting( 'accessTokenInstagram', '' );
		$params = '&' . join( '&', $params );
		$url = 'https://api.instagram.com/v1/' . $resource . '?access_token=' . $api_key . $params;

		$response = Helpers::remote_get( $url );

		if ( ! is_wp_error( $response ) ) {
			return json_decode( wp_remote_retrieve_body( $response ), true );
		} else {
			return false;
		}
	}

	public function get_instagram_account() {
		$response_body = $this->get_response_body( 'users/self' );

		if ( isset( $response_body['data'] ) ) {
			return $response_body['data'];
		} else {
			$account = false;
		}

		return $account;
	}

	public function get_instagram_feed( $params ) {
		$response_body = $this->get_response_body( 'users/self/media/recent', $params );

		if ( isset( $response_body['error_message'] ) ) {
			return ['error' => $response_body['error_message']];
		}

		if ( isset( $response_body['data'] ) ) {
			$images = $response_body['data'];
		} else {
			$images = [];
		}

		return $images;
	}

	/**
	 * Render element on the frontend
	 */
	public function render() {
		$settings = $this->settings;
		$user_data = $this->get_instagram_account();

		$columns_width_mobile_portrait = isset( $settings['columns_mobile_portrait'] ) ? $this->calc_column_width( $settings['columns_mobile_portrait'] ) : 100;
		$columns_width_mobile_landscape = isset( $settings['columns_mobile_landscape'] ) ? $this->calc_column_width( $settings['columns_mobile_landscape'] ) : 100;
		$columns_width_tablet_portrait = isset( $settings['columns_tablet_portrait'] ) ? $this->calc_column_width( $settings['columns_tablet_portrait'] ) : 100;

		// Element placeholder
		if ( ! $user_data ) {
			return $this->render_element_placeholder( [
				'title' => esc_html__( 'No Instagram access token provided.', 'bricks' ),
			] );
		}

		$params[] = isset( $settings['count'] ) ? 'count=' . $settings['count'] : 'count=8';
		$feed_data = $this->get_instagram_feed( $params );

		$output = '';

		// Check for response error (i.e. exceeded rate limit)
		if ( isset( $feed_data['error'] ) ) {
			echo '<div class="bricks-element-alert"><div class="alert bricks-color-info">' . $feed_data['error'] . '</div></div>';
			return;
		}

		if ( isset( $settings['showProfile'] ) ) {
			$output .= '<div class="bricks-instagram-user-wrapper">';
			$output .= '<img src="' . esc_url( $user_data['profile_picture'] ) . '">';

			$output .= '<div class="user-data">';
			$output .= '<h5 class="name">';
			$output .= '<a href="https://www.instagram.com/' . esc_attr( $user_data['username'] ) . '" target="_blank" title="@'. esc_attr( $user_data['username'] ) . '">' . $user_data['username'] . '</a>';
			$output .= '</h5>';
			$output .= '<div class="bio">' . $user_data['bio'] . '</div>';
			$output .= '</div>';

			$output .= '</a>';
			$output .= '</div>';
		}

		$this->set_attribute( 'wrapper', 'class', 'bricks-instagram-feed-wrapper' );

		if ( isset( $settings['gutter'] ) ) {
			$this->set_attribute( 'wrapper', 'style', 'margin: -' . $settings['gutter'] . 'px' );
		}

		$columns = isset( $settings['columns'] ) ? intval( $settings['columns'] ) : 4;

		$posts_per_column = floor( 100 / $columns );

		$item_classes = ['bricks-col' . $posts_per_column];

		if ( $columns_width_mobile_portrait ) {
			$item_classes[] = 'bricks-col-mobile-portrait-' . $columns_width_mobile_portrait;
		}

		if ( $columns_width_mobile_landscape ) {
			$item_classes[] = 'bricks-col-mobile-landscape-' . $columns_width_mobile_landscape;
		}

		if ( $columns_width_tablet_portrait ) {
			$item_classes[] = 'bricks-col-tablet-portrait-' . $columns_width_tablet_portrait;
		}

		$this->set_attribute( 'item', 'class', $item_classes );

		$output .= '<ul ' . $this->render_attributes( 'wrapper' ) . '>';

		foreach ( $feed_data as $item ) {
			$output .= '<li ' . $this->render_attributes( 'item' ) . '>';
			$output .= '<a href="' . $item['link'] . '" target="_blank">';
			$output .= '<div class="image css-filter" style="background-image: url(' . $item['images']['standard_resolution']['url'] . ')"></div>';

			$output .= '<div class="meta-data">';

			if ( isset( $settings['showLikes'] ) || isset( $settings['showComments'] ) ) {
				$output .= '<div class="likes-comments">';
			}

			if ( isset( $settings['showLikes'] ) ) {
				$output .= '<span class="likes"><i class="ti-heart"></i><span>' . $item['likes']['count'] . '</span></span>';
			}

			if ( isset( $settings['showComments'] ) ) {
				$output .= '<span class="comments"><i class="ti-comments"></i><span>' . $item['comments']['count'] . '</span></span>';
			}

			if ( isset( $settings['showLikes'] ) || isset( $settings['showComments'] ) ) {
				$output .= '</div>';
			}

			if ( isset( $settings['showTags'] ) && count( $item['tags'] ) ) {
				$output .= '<ul class="tags">';
				$tags = [];

				foreach ( $item['tags'] as $tag ) {
					$tags[] = '<li>#' . $tag . '</li>';
				}

				$output .= join( ' ', $tags );

				$output .= '</ul>';
			}

			if ( isset( $settings['showDate'] ) ) {
				$output .= '<span class="date">' . date( get_option( 'date_format' ),  $item['created_time'] ) . '</span>';
			}

			if ( isset( $settings['showLocation'] ) && ! empty( $item['location']['name'] ) ) {
				$output .= '<span class="location">' . $item['location']['name'] . '</span>';
			}

			if (
				! isset( $settings['showLikes'] ) &&
				! isset( $settings['showComments'] ) &&
				! isset( $settings['showDate'] ) &&
				! isset( $settings['showTags'] )
				) {
				$output .= '<i class="ti-instagram instagram"></i>';
			}

			$output .= '</div>';

			$output .= '</a>';
			$output .= '</li>';
		}

		$output .= '</ul>';

		echo $output;
	}
}
