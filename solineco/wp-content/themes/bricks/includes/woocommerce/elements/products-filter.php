<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Products_Filters extends Element {
	public $category = 'woocommerce';
	public $name     = 'woocommerce-products-filter';
	public $icon     = 'ti-filter';
	public $scripts  = ['bricksWooProductsFilter'];

	public function get_label() {
		return esc_html__( 'Products filter', 'bricks' );
	}

	public function set_control_groups() {
		$this->control_groups['filters'] = [
			'title' => esc_html__( 'Filters', 'bricks' ),
			'tab' => 'content',
		];

		$this->control_groups['title'] = [
			'title' => esc_html__( 'Title', 'bricks' ),
			'tab' => 'content',
		];
	}

	public function set_controls() {
		// FILTERS

		$this->controls['filters'] = [
			'tab' => 'content',
			'group' => 'filters',
			'type' => 'repeater',
			'titleProperty' => 'type',
			'fields' => [
				'type' => [
					'label' => esc_html__( 'Filter type', 'bricks' ),
					'type' => 'select',
					'options' => [
						'taxonomy' => esc_html__( 'Taxonomy', 'bricks' ),
						'attribute' => esc_html__( 'Product attribute', 'bricks' ),
						'other' => esc_html__( 'Other', 'bricks' ),
					],
				],

				'taxonomyFilter' => [
					'label' => esc_html__( 'Filter by', 'bricks' ),
					'type' => 'select',
					'options' => $this->get_filters_list( 'taxonomy' ),
					'required' => ['type', '=', 'taxonomy'],
				],

				'attributeFilter' => [
					'label' => esc_html__( 'Filter by', 'bricks' ),
					'type' => 'select',
					'options' => $this->get_filters_list( 'attribute' ),
					'required' => ['type', '=', 'attribute'],
				],

				'otherFilter' => [
					'tab' => 'content',
					'group' => 'filter',
					'label' => esc_html__( 'Filter by', 'bricks' ),
					'type' => 'select',
					'options' => $this->get_filters_list( 'other' ),
					'required' => ['type', '=', 'other'],
				],

				// Filter Control
				'inputType' =>[
					'label' => esc_html__( 'Filter input', 'bricks' ),
					'type' => 'select',
					'options' => [
						'dropdown' => esc_html__( 'Dropdown', 'bricks' ),
						'checkbox' => esc_html__( 'Checkbox', 'bricks' ),
						'radio' => esc_html__( 'Radio list', 'bricks' ),
						'list' => esc_html__( 'Text list', 'bricks' ),
						'box' => esc_html__( 'Box list', 'bricks' ),
					],
					'placeholder' => esc_html__( 'None', 'bricks' ),
					'required' => ['type', '=', ['attribute', 'taxonomy']],
				],

				'inputStock' => [
					'label' => esc_html__( 'Filter input', 'bricks' ),
					'type' => 'select',
					'options' => [
						'radio' => esc_html__( 'Radio list', 'bricks' ),
						'dropdown' => esc_html__( 'Dropdown', 'bricks' ),
						'list' => esc_html__( 'Text list', 'bricks' ),
					],
					'required' => ['otherFilter', '=', ['stock']],
				],

				'inputRating' => [
					'label' => esc_html__( 'Filter input', 'bricks' ),
					'type' => 'select',
					'options' => [
						'stars' => esc_html__( 'Stars', 'bricks' ),
						'checkbox' => esc_html__( 'Checkbox', 'bricks' ),
						'radio' => esc_html__( 'Radio list', 'bricks' ),
						'dropdown' => esc_html__( 'Dropdown', 'bricks' ),
						'list' => esc_html__( 'Text list', 'bricks' ),
						'box' => esc_html__( 'Box list', 'bricks' ),
					],
					'required' => ['otherFilter', '=', 'rating'],
				],

				// Stars
				'starsIcon' => [
					'label' => esc_html__( 'Rating icon', 'bricks' ),
					'type' => 'icon',
					'required' => ['inputRating', '=', 'stars'],
				],

				'starsIconTypography' => [
					'label' => esc_html__( 'Rating typography', 'bricks' ),
					'type' => 'typography',
					'inline' => true,
					'css' => [
						[
							'repeaterSelector' => '.filter-wrapper',
							'selector' => '.filter .stars a',
							'property' => 'font',
						],
					],
					'exclude' => [
						'font-family',
						'font-weight',
						'font-style',
						'line-height',
						'text-align',
						'text-decoration',
						'text-shadow',
						'text-transform',
						'letter-spacing',
					],
					'required' => [
						['inputRating', '=', 'stars'],
						['starsIcon.icon', '!=', ''],
					],
				],

				'starsIconActive' => [
					'label' => esc_html__( 'Active rating icon', 'bricks' ),
					'type' => 'icon',
					'required' => ['inputRating', '=', 'stars'],
				],

				'starsIconActiveTypography' => [
					'label' => esc_html__( 'Active rating typography', 'bricks' ),
					'type' => 'typography',
					'inline' => true,
					'css' => [
						[
							'repeaterSelector' => '.filter-wrapper',
							'selector' => '.filter .stars a.active',
							'property' => 'font',
						],
					],
					'exclude' => [
						'font-family',
						'font-weight',
						'font-style',
						'line-height',
						'text-align',
						'text-decoration',
						'text-shadow',
						'text-transform',
						'letter-spacing',
					],
					'required' => [
						['inputRating', '=', 'stars'],
						['starsIconActive.icon', '!=', ''],
					],
				],

				// Related with taxonomies and attributes
				'anyOptionText' => [
					'label' => esc_html__( 'Any option text', 'bricks' ),
					'type' => 'text',
					'placeholder' => esc_html__( 'Any', 'bricks' ),
					'required' => ['inputType', '=', ['dropdown', 'radio']],
				],

				'showEmptyTerms' => [
					'tab' => 'content',
					'group' => 'filter',
					'label' => esc_html__( 'Show empty terms', 'bricks' ),
					'type' => 'checkbox',
					'inline' => true,
					'required' => ['type', '=', ['attribute', 'taxonomy']],
				],

				// Slider
				'sliderMin' => [
					'tab' => 'content',
					'group' => 'filter',
					'label' => esc_html__( 'Min. value', 'bricks' ),
					'type' => 'number',
					'min' => 0,
					'inline' => true,
					'small' => true,
					'required' => ['otherFilter', '=', 'price'],
				],

				'sliderMax' => [
					'label' => esc_html__( 'Max. value', 'bricks' ),
					'type' => 'number',
					'min' => 0,
					'inline' => true,
					'small' => true,
					'required' => ['otherFilter', '=', 'price'],
				],

				// Reset Button [filter = reset]
				'resetText' => [
					'type' => 'text',
					'placeholder' => esc_html__( 'Reset', 'bricks' ),
					'required' => ['otherFilter', '=', 'reset'],
				],

				'resetTypography' => [
					'tab' => 'content',
					'group' => 'filter',
					'label' => esc_html__( 'Typography', 'bricks' ),
					'type' => 'typography',
					'inline' => true,
					'css' => [
						[
							'repeaterSelector' => '.filter-wrapper',
							'selector' => '.reset-button',
							'property' => 'font',
						],
					],
					'required' => ['otherFilter', '=', 'reset'],
				],

				'resetBackgroundColor' => [
					'label' => esc_html__( 'Background', 'bricks' ),
					'type' => 'color',
					'inline' => true,
					'css' => [
						[
							'repeaterSelector' => '.filter-wrapper',
							'selector' => '.reset-button',
							'property' => 'background-color',
						],
					],
					'required' => ['otherFilter', '=', 'reset'],
				],

				'resetBorder' => [
					'type' => 'border',
					'label' => esc_html__( 'Border', 'bricks' ),
					'css' => [
						[
							'repeaterSelector' => '.filter-wrapper',
							'selector' => '.reset-button',
							'property' => 'border',
						],
					],
					'inline' => true,
					'required' => ['otherFilter', '=', 'reset'],
				],

				// Filter title
				'title' => [
					'type' => 'text',
					'placeholder' => esc_html__( 'Filter title', 'bricks' ),
					'required' => [
						['type', '!=', ''],
						['hideTitle', '=', ''],
					],
				],

				'hideTitle' => [
					'label' => esc_html__( 'Hide title', 'bricks' ),
					'type' => 'checkbox',
					'inline' => true,
					'required' => ['type', '!=', ''],
				],

				'collapse' => [
					'label' => esc_html__( 'Collapse', 'bricks' ),
					'type' => 'checkbox',
					'inline' => true,
					'required' => [
						['type', '!=', ''],
						['hideTitle', '=', ''],
					],
				],
			],
		];

		// TITLE
		$this->controls['iconExpanded'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Icon expanded', 'bricks' ),
			'type' => 'icon',
			'default' => [
				'library' => 'ionicons',
				'icon' => 'ion-ios-remove',
			],
			'css' => [
				[
					'selector' => '.icon-svg',
				],
			],
			'rerender' => true,
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['iconCollapsed'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Icon collapsed', 'bricks' ),
			'type' => 'icon',
			'default' => [
				'library' => 'ionicons',
				'icon' => 'ion-ios-add',
			],
			'css' => [
				[
					'selector' => '.icon-svg',
				],
			],
			'rerender' => true,
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['iconTypography'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Icon typography', 'bricks' ),
			'type' => 'typography',
			'css' => [
				[
					'selector' => '.toggle',
					'property' => 'font',
				],
			],
			'inline' => true,
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['iconPosition'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Icon position', 'bricks' ),
			'type' => 'select',
			'options' => [
				'row' => esc_html__( 'Right', 'bricks' ),
				'row-reverse' => esc_html__( 'Left', 'bricks' ),
			],
			'inline' => true,
			'css' => [
				[
					'property' => 'flex-direction',
					'selector' => '.title',
				],
			],
			'placeholder' => esc_html__( 'Right', 'bricks' ),
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['titleMargin'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Margin', 'bricks' ),
			'type' => 'dimensions',
			'css' => [
				[
					'property' => 'margin',
					'selector' => '.title',
				],
			],
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['titlePadding'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Padding', 'bricks' ),
			'type' => 'dimensions',
			'css' => [
				[
					'property' => 'padding',
					'selector' => '.title',
				],
			],
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['titleTypography'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Typography', 'bricks' ),
			'type' => 'typography',
			'css' => [
				[
					'property' => 'font',
					'selector' => '.title .bricks-heading',
				],
			],
			'inline' => true,
			'small' => true,
			'required' => ['hideTitle', '=', ''],
		];

		$this->controls['titleBackgroundColor'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Background color', 'bricks' ),
			'type' => 'color',
			'inline' => true,
			'small' => true,
			'css' => [
				[
					'property' => 'background-color',
					'selector' => '.title',
				],
			],
		];

		$this->controls['titleBorder'] = [
			'tab' => 'content',
			'group' => 'title',
			'label' => esc_html__( 'Border', 'bricks' ),
			'type' => 'border',
			'css' => [
				[
					'property' => 'border',
					'selector' => '.title',
				],
			],
			'inline' => true,
			'small' => true,
		];
	}

	public function render() {
		$settings = $this->settings;

		if ( empty( $settings['filters'] ) ) {
			return $this->render_element_placeholder( [
				'title' => esc_html__( 'Please set at least one product filter.', 'bricks' ),
			] );
		}

		foreach ( $settings['filters'] as $index => $filter ) {
			$filter_type = ! empty( $filter['type'] ) ? $filter['type'] : '';

			$filter_by = ! empty( $filter[$filter_type . 'Filter'] ) ? $filter[$filter_type . 'Filter'] : '';

			if ( $filter_by === 'price' ) {
				$control = 'slider';
			}

			else if ( $filter_by === 'reset' ) {
				$control = 'reset';
			}

			else if ( $filter_type === 'other' )	{
				// Rating, Stock
				$control = isset( $filter['input' . ucfirst( $filter_by )] ) ? $filter['input' . ucfirst( $filter_by )] : '';
			}

			else {
				$control = isset( $filter['inputType'] ) ? $filter['inputType'] : false;
			}

			if ( ! $control ) {
				echo $this->render_element_placeholder( [
					'title' => esc_html__( 'Please select a filter input.', 'bricks' ),
				] );

				continue;
			}

			// Control is reset: Render it
			if ( $control === 'reset' ) {
				$this->render_control_reset( $filter );

				continue;
			}

			// Prepare to render the regular filter
			$control = "render_control_$control";

			if ( ! isset( $filter['hideTitle'] ) ) {
				// Title
				if ( ! isset( $filter['title'] ) ) {
					$filters_list = $this->get_filters_list( $filter_type );
					$title = array_key_exists( $filter_by, $filters_list ) ? $filters_list[$filter_by] : '';
				}

				else {
					$title = $filter['title'];
				}

				$icon_expanded = isset( $settings['iconExpanded'] ) ? self::render_control_icon( $settings['iconExpanded'], ['toggle', 'expanded'] ) : false;
				$icon_collapsed = isset( $settings['iconCollapsed'] ) ? self::render_control_icon( $settings['iconCollapsed'], ['toggle', 'collapsed'] ) : false;

				$this->set_attribute( "title-$index", 'class', 'title' );
			}

			// Filter
			$filter_classes = ['filter-wrapper'];

			if ( ! isset( $filter['collapse'] ) || isset( $filter['hideTitle'] ) || ! empty( $_GET["b_$filter_by"] ) ) {
				$filter_classes[] = 'open';
			}

			$this->set_attribute( "filter-$index", 'class', 	$filter_classes );
			?>

			<div <?php echo $this->render_attributes( "filter-$index" ); ?>>
				<?php if ( ! isset( $filter['hideTitle'] ) ) { ?>
				<div <?php echo $this->render_attributes( "title-$index" ); ?>>
					<h6 class="bricks-heading"><?php echo esc_html( $title ); ?></h6>
					<?php if ( $icon_expanded ) { echo $icon_expanded; } ?>
					<?php if ( $icon_collapsed ) { echo $icon_collapsed; } ?>
				</div>
				<?php
				}

				// Render filter control (e.g.: render_control_dropdown( 'rating' ))
				$this->$control( $filter, $filter_by );
				?>
			</div>
			<?php
		}
	}

	public function render_control_dropdown( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Filter options
		$options = $this->get_filter_options( $filter_by );

		// Current value
		$current_value = isset( $_GET[$query_arg] ) ? wp_unslash( $_GET[$query_arg] ) : '';
		$current_value = is_array( $current_value ) ? current( $current_value ) : $current_value;

		?>
		<form class="filter" method="get">
			<select name="<?php echo $query_arg; ?>" class="dropdown" aria-label="<?php echo esc_attr( $title ); ?>">
				<option value=""><?php echo ! empty( $filter['anyOptionText'] ) ? $filter['anyOptionText'] : esc_html__( 'Any', 'bricks' ); ?></option>

				<?php foreach ( $options as $option ) { ?>
					<option value="<?php echo esc_attr( $option['id'] ); ?>" <?php selected( $current_value, $option['id'] ); ?>><?php echo esc_html( $option['name'] ); ?></option>
				<?php } ?>
			</select>
			<input type="hidden" name="paged" value="1" />
			<?php wc_query_string_form_fields( null, array( $query_arg, 'submit', 'paged', 'product-page' ) ); ?>
		</form>
		<?php
	}

	public function render_control_radio( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Filter options
		$options = $this->get_filter_options( $filter_by );

		// Current value
		$current_value = isset( $_GET[$query_arg] ) ? wp_unslash( $_GET[$query_arg] ) : '';
		$current_value = is_array( $current_value ) ? current( $current_value ) : $current_value;

		$key_base = sanitize_key( $query_arg . '_' . $this->id . '_' );
		?>
		<form class="filter radio" method="get">
			<ul class="radio-buttons" aria-label="<?php echo esc_attr( $title ); ?>">
				<li>
					<input type="radio" id="<?php echo $key_base . 'novalue'; ?>" name="<?php echo $query_arg; ?>" value="">
					<label for="<?php echo $key_base . 'novalue'; ?>"><?php echo ! empty( $filter['anyOptionText'] ) ? $filter['anyOptionText'] : esc_html__( 'Any', 'bricks' ); ?></label>
				</li>

				<?php foreach ( $options as $option ) { ?>
				<li>
					<input type="radio" id="<?php echo $key_base . $option['id']; ?>" name="<?php echo $query_arg; ?>" value="<?php echo esc_attr( $option['id'] ); ?>" <?php checked( $current_value, $option['id'] ); ?>>
					<label for="<?php echo $key_base . $option['id']; ?>"><?php echo esc_html( $option['name'] ); ?></label>
				</li>
				<?php } ?>
			</ul>
			<input type="hidden" name="paged" value="1" />
			<?php wc_query_string_form_fields( null, array( $query_arg, 'submit', 'paged', 'product-page' ) ); ?>
		</form>
		<?php
	}

	public function render_control_checkbox( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Filter options
		$options = $this->get_filter_options( $filter_by );

		// Current value. (array)
		$current_value = isset( $_GET[$query_arg] ) ? (array) wp_unslash( $_GET[$query_arg] ) : [];

		$key_base = sanitize_key( $query_arg . '_' . $this->id . '_' );
		?>
		<form class="filter checkbox" method="get">
			<ul class="checkboxes" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( $options as $option ) { ?>
					<li>
						<input type="checkbox" id="<?php echo $key_base . $option['id']; ?>" name="<?php echo $query_arg; ?>[]" value="<?php echo esc_attr( $option['id'] ); ?>" <?php checked( in_array( $option['id'], $current_value ) ); ?>>
  					<label for="<?php echo $key_base . $option['id']; ?>"><?php echo esc_html( $option['name'] ); ?></label>
					</li>
				<?php } ?>
			</ul>
			<input type="hidden" name="paged" value="1" />
			<?php wc_query_string_form_fields( null, array( $query_arg, 'submit', 'paged', 'product-page' ) ); ?>
		</form>
		<?php
	}

	public function render_control_list( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Filter options
		$options = $this->get_filter_options( $filter_by );

		// Current value.
		$current_value = isset( $_GET[$query_arg] ) ? wp_unslash( $_GET[$query_arg] ) : '';
		$current_value = is_array( $current_value ) ? current( $current_value ) : $current_value;

		$base_url = esc_url( remove_query_arg( ['paged', 'product-page'] ) );
		?>

		<div class="filter text-list">
			<ul class="text-list" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( $options as $option ) {
					if ( $current_value == $option['id'] ) {
						$class = 'class="current"';
						$url = remove_query_arg( $query_arg, $base_url );
					} else {
						$class = '';
						$url = add_query_arg( $query_arg, $option['id'], $base_url );
					}
					?>
					<li <?php echo $class; ?>>
						<a href="<?php echo esc_url( $url ); ?>" title="<?php echo esc_attr( $option['name'] ); ?>"><?php echo esc_html( $option['name'] ); ?></a>
					</li>
				<?php } ?>
			</ul>
		</div>
		<?php
	}

	public function render_control_box( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Filter options
		$options = $this->get_filter_options( $filter_by );

		// Current value.
		$current_value = isset( $_GET[$query_arg] ) ? (array) wp_unslash( $_GET[$query_arg] ) : [];

		$key_base = sanitize_key( $query_arg . '_' . $this->id . '_' );
		?>
		<form class="filter" method="get">
			<ul class="box-list" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( $options as $option ) { ?>
					<li class="<?php echo in_array( $option['id'], $current_value ) ? 'box checked' : 'box'; ?>">
						<label for="<?php echo $key_base . $option['id']; ?>"><?php echo esc_html( $option['name'] ); ?></label>
						<input style="display:none;" type="checkbox" id="<?php echo $key_base . $option['id']; ?>" name="<?php echo $query_arg; ?>[]" value="<?php echo esc_attr( $option['id'] ); ?>" <?php checked( in_array( $option['id'], $current_value ) ); ?>>
					</li>
				<?php } ?>
			</ul>
			<input type="hidden" name="paged" value="1" />
			<?php wc_query_string_form_fields( null, array( $query_arg, 'submit', 'paged', 'product-page' ) ); ?>
		</form>
		<?php
	}

	public function render_control_stars( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query arg
		$query_arg = "b_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Current value
		$current_value = isset( $_GET[$query_arg] ) ? wp_unslash( $_GET[$query_arg] ) : '';
		$current_value = absint( is_array( $current_value ) ? current( $current_value ) : $current_value );

		$selected = $current_value ? 'selected' : '';

		$base_url = esc_url( remove_query_arg( ['paged', 'product-page'] ) );

		// Icons
		$icon = isset( $filter['starsIcon'] ) ? self::render_control_icon( $filter['starsIcon'], ['icon'] ) : false;
		$icon_active = isset( $filter['starsIconActive'] ) ? self::render_control_icon( $filter['starsIconActive'], ['icon', 'active'] ) : false;

		if ( ! $icon && ! $icon_active ) {
			return $this->render_element_placeholder( [
				'title' => esc_html__( 'Please select rating icons.', 'bricks' ),
			] );
		}
		?>
		<div class="filter">
			<div class="stars <?php echo $selected; ?>" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( range( 1, 5 ) as $key ) {
					$class = $current_value && $key <= $current_value ? 'active' : '';
					$url = $current_value == $key ? remove_query_arg( $query_arg, $base_url ) : add_query_arg( $query_arg, $key, $base_url );
					?>
					<a class="<?php echo $class; ?>" href="<?php echo esc_url( $url ); ?>">
						<span><?php echo $key; ?></span>
						<?php echo $icon; ?>
						<?php echo $icon_active; ?>
					</a>
				<?php } ?>
			</div>
		</div>
		<?php
	}

	public function render_control_slider( $filter, $filter_by ) {
		$settings = $this->settings;

		// Query args
		$min_arg = "min_$filter_by";
		$max_arg = "max_$filter_by";

		// Filter title
		$title = isset( $filter['title'] ) ? $filter['title'] : '';

		// Min and Max
		$min_value = absint( isset( $filter['sliderMin'] ) ? $filter['sliderMin'] : 0 );
		$max_value = absint( isset( $filter['sliderMax'] ) ? $filter['sliderMax'] : 200 );

		// Current value.
		$value_min = absint( isset( $_GET[$min_arg] ) ? wp_unslash( $_GET[$min_arg] ) : $min_value );
		$value_max = absint( isset( $_GET[$max_arg] ) ? wp_unslash( $_GET[$max_arg] ) : $max_value );

		$key_base = sanitize_key( $this->id . '_' );
		?>
		<form class="filter" method="get">
			<div class="double-slider-wrap" aria-label="<?php echo esc_html( $title ); ?>" data-currency="<?php echo get_woocommerce_currency_symbol(); ?>">
				<label for="<?php echo $key_base . 'lower'; ?>" class="lower"><?php esc_html_e( 'Min. price', 'bricks' ); ?></label>
				<input id="<?php echo $key_base . 'lower'; ?>" class="lower" name="<?php echo $min_arg; ?>" type="range" min="<?php echo $min_value; ?>" max="<?php echo $max_value; ?>" step="1" value="<?php echo esc_attr( $value_min ); ?>">
				<label for="<?php echo $key_base . 'upper'; ?>" class="upper"><?php esc_html_e( 'Max. price', 'bricks' ); ?></label>
				<input id="<?php echo $key_base . 'upper'; ?>" class="upper" name="<?php echo $max_arg; ?>" type="range" min="<?php echo $min_value; ?>" max="<?php echo $max_value; ?>" step="1" value="<?php echo esc_attr( $value_max ); ?>">
				<div class="value-wrapper">
					<span class="value lower"></span>
					<span class="value upper"></span>
				</div>
			</div>

			<input type="hidden" name="paged" value="1" />
			<?php wc_query_string_form_fields( null, array( $min_arg, $max_arg, 'submit', 'paged', 'product-page' ) ); ?>
		</form>
		<?php
	}

	public function render_control_reset( $filter ) {
		$settings = $this->settings;

		$reset_url = explode( '?', esc_url_raw( add_query_arg( [] ) ) );
		$reset_url = $reset_url[0];

		$text = isset( $filter['resetText'] ) ? trim( $filter['resetText'] ) : esc_html__( 'Reset', 'bricks' ); ?>
		<div class="filter-wrapper">
			<a href="<?php echo esc_url( $reset_url ); ?>" class="reset-button"><?php echo esc_html( $text ); ?></a>
		</div>
		<?php
	}

	public function get_filters_list( $filter_type ) {
		$list = Woocommerce_Helpers::get_filters_list( false );

		return array_key_exists( $filter_type, $list ) ? wp_list_pluck( $list[$filter_type], 'label', 'name' ) : [];
	}

	public function get_filter_options( $filter ) {
		$settings = $this->settings;

		if ( $filter === 'stock' ) {
			$stock_defaults = wc_get_product_stock_status_options();

			foreach ( $stock_defaults as $key => $label ) {
				$options[] = ['id' => $key, 'name' => $label];

				if ( 'instock' == $key ) {
					$options[] = ['id' => 'lowstock', 'name' => esc_html__( 'Low stock', 'bricks' )];
				}
			}

		}

		else if ( $filter === 'rating' ) {
			foreach ( range( 1, 5 ) as $key ) {
				$options[] = ['id' => $key, 'name' => sprintf( esc_html__( 'Rated %s out of 5', 'bricks' ), $key )];
			}
		}

		else {
			$options = [];
			$terms = get_terms([
				'taxonomy' => $filter,
				'hide_empty' => empty( $filter['showEmptyTerms'] )
			]);

			if ( $terms ) {
				foreach ( $terms as $term ) {
					$options[] = ['id' => $term->term_id, 'name' => $term->name];
				}
			}
		}

		// NOTE: Undocumented
		$options = apply_filters( 'bricks/woocommerce/products_filters/options', $options, $settings );

		return $options;
	}
}
