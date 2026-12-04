<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Element_Row extends Element {

	public $name = 'row';

	public function get_label() {
		return esc_html__( 'Row', 'bricks' );
	}

	public function set_controls() {

		// Columns
		$this->controls['_columnsSeparator'] = [
			'type' => 'separator',
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Columns', 'bricks' ),
		];

		$this->controls['_columnsWidth'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Width', 'bricks' ),
			'type' => 'slider',
			'css' => [
				[
					'property' => 'width',
					'selector' => '.bricks-column-wrapper',
				],
			],
			'description' => esc_html__( 'Precedes individual column width.', 'bricks' ),
		];

		$this->controls['_columnsMargin'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Margin', 'bricks' ),
			'type' => 'dimensions',
			'css' => [
				[
					'property' => 'margin',
					'selector' => '.bricks-column-wrapper',
				],
			],
		];

		$this->controls['_columnsPadding'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Padding', 'bricks' ),
			'type' => 'dimensions',
			'css' => [
				[
					'property' => 'padding',
					'selector' => '.bricks-column-wrapper',
				],
			],
			'placeholder' => [
				'top' => 15,
				'right' => 15,
				'bottom' => 15,
				'left' => 15,
			],
		];

		$this->controls['_columnsDirection'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Direction', 'bricks' ),
			'title' => 'flex-direction',
			'type' => 'select',
			'options' => $this->control_options['flexDirection'],
			'css' => [
				[
					'property' => 'flex-direction',
				],
				[
					'selector' => '.bricks-column-wrapper',
					'property' => 'width',
					'value'    => '100%',
				],
			],
			'placeholder' => esc_html__( 'Side By Side (Row)', 'bricks' ),
		];

		$this->controls['_justifyContent'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Justify content', 'bricks' ),
			'type' => 'select',
			'options' => $this->control_options['justifyContent'],
			'css' => [
				[
					'property' => 'justify-content',
				],
			],
			'description' => esc_html__( 'Alignment along main axis', 'bricks' ),
		];

		$this->controls['_alignItems'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Align items', 'bricks' ),
			'type' => 'select',
			'options' => $this->control_options['alignItems'],
			'css' => [
				[
					'property' => 'align-items',
				],
			],
			'description' => esc_html__( 'Alignment along cross axis', 'bricks' ),
		];

		$this->controls['_columnsWrap'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Wrap', 'bricks' ),
			'title' => 'flex-wrap',
			'type' => 'select',
			'options' => $this->control_options['flexWrap'],
			'css' => [
				[
					'property' => 'flex-wrap',
				],
			],
			'description' => esc_html__( 'Columns wrap on mobile by default.', 'bricks' ),
			'placeholder' => esc_html__( 'Wrap', 'bricks' ),
		];

	}

}
