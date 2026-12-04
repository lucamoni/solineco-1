<?php
namespace Bricks\Integrations\Dynamic_Data\Tags\Pods;
use Bricks\Integrations\Dynamic_Data\Tags\Base as Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

abstract class Base_Pods extends Base {

	/**
	 * Pods Field
	 *
	 * @var array
	 */
	public $field;

	public function __construct( $name, $label, $context, $group, $field ) {
		parent::__construct( $name, $label, $context, $group );

		$this->field = $field;
	}

}
