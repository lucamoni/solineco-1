<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Style_Default extends Style_Base {

	public function get_id() {
		return 'default';
	}

	public function get_label() {
		return esc_html__( 'Default', 'bricks' );
	}

	public function get_settings() {
		$settings = [];

		// Group: Links
		$settings['links'] = [
			'typography' => [
				'color' => [
					'hex' => '#2196f3',
				],
			],
		];

		// Group: Typography
		$settings['typography'] = [
			'typographyBody' => [
				'font-family' => 'Ubuntu', // 'Source Sans Pro',
				'font-size' => '18px',
			],

			'typographyHeadings' => [
				'font-family' => 'Lato',
				'font-weight' => 700,
			],

			'typographyHero' => [
				'font-size' => '2.6em',
			],

			'typographyLead' => [
				'font-size' => '1.4em',
			],
		];

		return $settings;
	}

}
