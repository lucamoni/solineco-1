<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Style_Rank extends Style_Base {

	public function get_id() {
		return 'rank';
	}

	public function get_label() {
		return 'Rank (' . esc_html__( 'Template Bundle', 'bricks' ) . ')';
	}

	public function get_settings() {
		$settings = [];

		// Group: General

		$settings['general'] = [
			'sectionMargin' => [
				'top' => 0,
				'right' => 0,
				'bottom' => 120,
				'left' => 0,
			],
		];

		// Group: Colors

		$settings['colors'] = [
			'colorPrimary' => [
				'hex' => '#35a7ff',
			],

			'colorSecondary' => [
				'hex' => '#ff5964',
			],
		];

		// Group: Typography

		$settings['typography'] = [
			'typographyBody' => [
				'font-family' => 'Nunito',
			],

			'typographyHeadingH1' => [
				'font-size' => '3em',
				'line-height' => '1.2',
			],

			'typographyHeadingH2' => [
				'font-size' => '2.4em',
			],

			'typographyLead' => [
				'font-size' => '1.3em',
			],
		];

		// Group: Element - Button

		$settings['button'] = [
			'typography' => [
				'font-weight' => '400',
				'color' => [
					'hex' => '#ffffff',
				],
			],

			'border' => [
				'radius' => [
					'top' => 60,
					'right' => 60,
					'bottom' => 60,
					'left' => 60,
				],
			],

			'primaryTypograpyh' => [
				'color' => [
					'hex' => '#ffffff',
				],
			],

			'primaryBackground' => [
				'hex' => '#35a7ff',
			],

			'secondaryBackground' => [
				'hex' => '#ffffff',
			],

			'secondaryBorder' => [
				'color' => [
					'hex' => '#35a7ff',
				],
				'style' => 'solid',
				'width' => [
					'top' => 2,
					'right' => 2,
					'bottom' => 2,
					'left' => 2,
				],
			],

			'secondaryTypography' => [
				'color' => [
					'hex' => '#35a7ff',
				],
			],

			'darkBackground' => [
				'hex' => '#ff5964',
			],
		];

		return $settings;
	}

}
