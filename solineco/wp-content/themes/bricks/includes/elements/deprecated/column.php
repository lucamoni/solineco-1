<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Element_Column extends Element {

	public $name = 'column';

	public function get_label() {
		return esc_html__( 'Column', 'bricks' );
	}

	public function set_controls() {

		// Elements
		$this->controls['_elementsSeparator'] = [
			'type' => 'separator',
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Elements', 'bricks' ),
		];

		$this->controls['_elementsWidthAuto'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Auto width', 'bricks' ),
			'type' => 'checkbox',
			'css' => [
				[
					'property' => 'width',
					'selector' => '.bricks-element-wrapper',
					'value'    => 'auto',
				],
				[
					'property' => 'margin-bottom',
					'selector' => '.bricks-element-wrapper',
					'value'    => 0,
				],
			],
			'description' => esc_html__( 'Enable to enforce alignments along axis.', 'bricks' ),
		];

		$this->controls['_elementsWidthEqual'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Equal width', 'bricks' ),
			'type' => 'checkbox',
			'css' => [
				[
					'property' => 'flex',
					'selector' => '.bricks-element-wrapper',
					'value'    => 1,
				],
			],
		];

		$this->controls['_elementsMargin'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Margin', 'bricks' ),
			'type' => 'dimensions',
			'css' => [
				[
					'property' => 'margin',
					'selector' => '.bricks-element-wrapper',
				],
			],
			'description' => esc_html__( 'Default', 'bricks' ) . ': margin-bottom: 15px',
		];

		$this->controls['_elementsDirection'] = [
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
			],
			// 'placeholder' => esc_html__( 'Stacked (Column)', 'bricks' ), // NOTE: Column has no flex-direction by default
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
				[
					'property' => 'align-content',
				],
			],
			'description' => esc_html__( 'Alignment along cross axis', 'bricks' ),
		];

		$this->controls['_elementsWrap'] = [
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
			'description' => esc_html__( 'Elements wrap by default.', 'bricks' ),
			'placeholder' => esc_html__( 'Wrap', 'bricks' ),
		];

	}

}
