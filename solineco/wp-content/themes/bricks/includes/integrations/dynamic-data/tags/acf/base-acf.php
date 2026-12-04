<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Acf;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

abstract class Base_Acf extends Base {

	/**
	 * ACF Field Settings
	 *
	 * @var array
	 */
	public $field;

	public function __construct( $name, $label, $context, $group, $field ) {
		parent::__construct( $name, $label, $context, $group );

		$this->field = $field;
	}

	/**
	 * Checks if this specific field is a ACF Options page
	 *
	 * @return mixed
	 */
	public function get_field_value( $post ) {
		if ( isset( $this->field['_bricks_is_options'] ) ) {
			return get_field( $this->field['key'], 'option' );
		} else {
			return get_field( $this->field['key'], $post->ID );
		}
	}

}
