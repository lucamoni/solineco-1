<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Style_Sizzle extends Style_Base {

	public function get_id() {
		return 'sizzle';
	}

	public function get_label() {
		return 'Sizzle (' . esc_html__( 'Template Bundle', 'bricks' ) . ')';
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
				'hex' => '#ebaa33',
			],
		];

		// Group: Typography

		$settings['typography'] = [
			'typographyBody' => [
				'font-family' => 'Cabin',
			],

			'typographyHeadings' => [
				'font-family' => 'PT Serif Caption',
			],

			'typographyLead' => [
				'font-family' => 'Great Vibes',
				'line-height' => '1',
			],
		];

		// Group: Element - Button

		$settings['button'] = [
			'typography' => [
				'color' => [
					'hex' => '#ebaa33',
				],
			],

			'border' => [
				'color' => [
					'hex' => '#ebaa33',
				],
				'style' => 'solid',
				'width' => [
					'top' => 2,
					'right' => 2,
					'bottom' => 2,
					'left' => 2,
				]
			],

			'primaryTypography' => [
				'color' => [
					'hex' => '#ffffff',
				],
			],

			'primaryBackground' => [
				'hex' => '#ebaa33',
			],
		];

		// Group: Element - List

		$settings['list'] = [
			'descriptionTypography' => [
				'color' => [
					'hex' => '#9e9e9e',
				],
				'font-size' => '14px',
			],

			'highlightLabelBackground' => [
				'hex' => '#ebaa33',
			],

			'highlightLabelBorder' => [
				'radius' => [
					'top' => 20,
					'right' => 20,
					'bottom' => 20,
					'left' => 20,
				],
			],

			'highlightLabelPadding' => [
				'top' => 4,
				'right' => 6,
				'bottom' => 4,
				'left' => 6,
			],

			'highlightLabelTypography' => [
				'color' => [
					'hex' => '#ffffff',
				],

				'font-size' => '10px',

				'font-weight' => '600',

				'letter-spacing' => '1px',

				'line-height' => '1',

				'text-transform' => 'uppercase',
			],

			'itemMargin' => [
				'top' => 0,
				'right' => 0,
				'bottom' => 15,
				'left' => 0,
			],

			'separatorColor' => [
				'hex' => '#e0e0e0',
			],

			'separatorHeight' => '1',

			'separatorStyle' => 'dashed',
		];

		return $settings;
	}

}
