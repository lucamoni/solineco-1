<?php
namespace Bricks\Integrations\Dynamic_Data\Tags;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

abstract class Base {

	/**
	 * Tag unique name
	 *
	 * @var string
	 */
	public $name;

	/**
	 * Tag Label
	 *
	 * @var string
	 */
	public $label;

	/**
	 * Context applied to this tag (text, link, image, ...)
	 *
	 * @var string
	 */
	public $context;

	/**
	 * Group where the tag belongs to
	 *
	 * @var string
	 */
	public $group;

	public function __construct( $name, $label, $context, $group ) {
		$this->name = $name;
		$this->label = $label;
		$this->context = $context;
		$this->group = $group;
	}

	/**
	 * Get the tag replacement value given the context post
	 *
	 * @param WP_Post $post
	 * @return string
	 */
	public function get_value( $post, $args ) {
		return '';
	}

	public function get_label() {
		return $this->label;
	}

	public function get_name() {
		return $this->name;
	}

	public function get_context() {
		return $this->context;
	}

	public function get_group() {
		return $this->group;
	}

}
