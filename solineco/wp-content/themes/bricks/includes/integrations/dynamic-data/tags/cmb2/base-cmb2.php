<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Cmb2;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

abstract class Base_Cmb2 extends Base {

	/**
	 * Meta Box Field Settings
	 *
	 * @var array
	 */
	public $field;

	public function __construct( $name, $label, $context, $group, $field ) {
		parent::__construct( $name, $label, $context, $group );

		$this->field = $field;
	}

}
