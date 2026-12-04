<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Style_Milo extends Style_Base {

	public function get_id() {
		return 'milo';
	}

	public function get_label() {
		return 'Milo (' . esc_html__( 'Template Bundle', 'bricks' ) . ')';
	}

	public function get_settings() {
		$settings = [];

		// Group: Colors

		$settings['colors'] = [
			'colorPrimary' => [
				'hex' => '#03A9F4',
			],
			'colorSecondary' => [
				'hex' => '#81d4fa',
			],
		];

		// Group: Button

		$settings['button'] = [
			'primaryTypography' => [
				'color' => [
					'hex' => '#ffffff',
				],
			],
		];

		// Group: Typography

		$settings['typography'] = [
			'typographyHero' => [
				'font-size' => '2.8em',
			],
			'typographyLead' => [
				'font-size' => '1.6em',
			],
			'typographyBody' => [
				'font-family' => 'Ubuntu',
			],
			'typographyHeadings' => [
				'font-family' => 'Raleway',
				'font-weight' => 600,
			],
		];

		return $settings;
	}

}
