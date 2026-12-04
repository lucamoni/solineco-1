<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Element_Section extends Element {

	public $name = 'section';
	public $scripts  = ['bricksBackgroundVideoInit'];

	public function get_label() {
		return esc_html__( 'Section', 'bricks' );
	}

	public function set_controls() {

		// Rows
		$this->controls['_rowsSeparator'] = [
			'type' => 'separator',
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Rows', 'bricks' ),
		];

		$this->controls['_rowsWidth'] = [
			'tab' => 'style',
			'group' => '_layout',
			'label' => esc_html__( 'Width', 'bricks' ),
			'type' => 'slider',
			'css' => [
				[
					'property' => 'width',
					'selector' => '.bricks-row-wrapper',
				],
			],
			'description' => esc_html__( 'Precedes individual row width.', 'bricks' ),
		];

		$this->controls['_rowsDirection'] = [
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
			'placeholder' => esc_html__( 'Stacked (Column)', 'bricks' ),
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
			'placeholder' => esc_html__( 'Center', 'bricks' ),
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

		$this->controls['_rowsWrap'] = [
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
			'placeholder' => esc_html__( 'No wrap', 'bricks' ),
		];

	}

}
