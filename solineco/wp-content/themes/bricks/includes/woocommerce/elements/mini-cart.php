<?php
namespace Bricks;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Mini_Cart extends Element {
  public $category     = 'woocommerce';
  public $name         = 'woocommerce-mini-cart';
  public $icon         = 'ti-shopping-cart';

  public function get_label() {
    return esc_html__( 'Mini cart', 'bricks' );
  }

  public function set_control_groups() {
		$this->control_groups['cartCount'] = [
			'title' => esc_html__( 'Cart count', 'bricks' ),
			'tab' => 'content',
		];

		$this->control_groups['cartSubtotal'] = [
			'title' => esc_html__( 'Cart subtotal', 'bricks' ),
			'tab' => 'content',
		];

		$this->control_groups['cartDetails'] = [
			'title' => esc_html__( 'Cart Details', 'bricks' ),
			'tab' => 'content',
		];
	}

  public function set_controls() {
    $this->controls['icon'] = [
			'tab' => 'content',
      'label' => esc_html__( 'Icon', 'bricks' ),
      'type' => 'icon',
      'default' => [
        'library' => 'themify',
        'icon' => 'ti-shopping-cart',
      ],
			'css' => [
				[
					'selector' => '.icon-svg',
				],
			],
    ];

    $this->controls['iconTypography'] = [
			'tab' => 'content',
      'label' => esc_html__( 'Icon typography', 'bricks' ),
      'type' => 'typography',
      'css' => [
        [
          'property' => 'font',
          'selector' => 'i',
				],
      ],
			'exclude' => [
				'font-family',
				'font-weight',
				'font-style',
				'text-align',
				'text-decoration',
				'text-transform',
				'line-height',
				'letter-spacing',
			],
			'inline' => true,
			'required' => ['icon.icon', '!=', ''],
		];

		// Cart Count
		$this->controls['cartCount'] = [
			'tab' => 'content',
			'group' => 'cartCount',
			'label' => esc_html__( 'Visibility', 'bricks' ),
			'type' => 'select',
			'options' => [
				'none' => esc_html__( 'Hide', 'bricks' ),
				'flex' => esc_html__( 'Show', 'bricks' ),
			],
			'placeholder' => esc_html__( 'Show', 'bricks' ),
			'inline' => true,
			'css'	 => [
 				[
          'property'  => 'display',
          'selector'  => '.cart-count',
					'important' => true,
				 ],
			],
		];

		$this->controls['cartCountTypography'] = [
			'tab' => 'content',
			'group' => 'cartCount',
			'label' => esc_html__( 'Typography', 'bricks' ),
			'type' => 'typography',
			'css' => [
				[
					'property' => 'font',
					'selector' => '.mini-cart-link .cart-icon .cart-count',
				],
			],
			'inline' => true,
			'small' => true,
			'required' => ['cartCount', '!=', 'none'],
		];

    $this->controls['cartCountBackground'] = [
			'tab' => 'content',
			'group' => 'cartCount',
      'label' => esc_html__( 'Background color', 'bricks' ),
      'type' => 'color',
      'inline' => true,
      'css' => [
        [
          'property' => 'background-color',
          'selector' => '.cart-count',
        ]
      ],
			'required' => ['cartCount', '!=', 'none'],
		];

		$this->controls['cartCountBorder'] = [
			'tab' => 'content',
			'group' => 'cartCount',
			'type' => 'border',
			'label' => esc_html__( 'Border', 'bricks' ),
			'css' => [
				[
					'property' => 'border',
					'selector' => '.mini-cart-link .cart-icon .cart-count',
				],
			],
			'inline' => true,
			'required' => ['cartCount', '!=', 'none'],
		];

		$this->controls['cartCountHeight'] = [
			'tab' => 'content',
			'group' => 'cartCount',
			'label' => esc_html__( 'Height', 'bricks' ),
			'type' => 'slider',
			'css' => [
        [
          'property' => 'height',
          'selector' => '.cart-count',
				],
      ],
			'required' => ['cartCount', '!=', 'none'],
		];

		$this->controls['cartCountWidth'] = [
			'tab' => 'content',
			'group' => 'cartCount',
			'label' => esc_html__( 'Width', 'bricks' ),
			'type' => 'slider',
			'css' => [
        [
          'property' => 'width',
          'selector' => '.cart-count',
				],
      ],
			'required' => ['cartCount', '!=', 'none'],
		];

		$this->controls['cartCountTop'] = [
			'tab' => 'style',
			'group' => 'cartCount',
			'label' => esc_html__( 'Top', 'bricks' ),
			'type' => 'slider',
			'css' => [
				[
					'property' => 'top',
					'selector' => '.mini-cart-link .cart-icon .cart-count',
				],
			],
			'required' => ['cartCount', '!=', 'none'],
		];

		$this->controls['cartCountRight'] = [
			'tab' => 'style',
			'group' => 'cartCount',
			'label' => esc_html__( 'Right', 'bricks' ),
			'type' => 'slider',
			'css' => [
				[
					'property' => 'right',
					'selector' => '.mini-cart-link .cart-icon .cart-count',
				],
			],
			'required' => ['cartCount', '!=', 'none'],
		];

		// Subtotal
		$this->controls['subtotalPosition'] = [
			'tab' => 'content',
			'group' => 'cartSubtotal',
			'label' => esc_html__( 'Position', 'bricks' ),
			'type' => 'select',
			'options' => [
				'row' => esc_html__( 'Right', 'bricks' ),
				'row-reverse' => esc_html__( 'Left', 'bricks' ),
			],
			'css' => [
				[
					'property' => 'flex-direction',
					'selector' => '.mini-cart-link',
				],
			],
			'inline' => true,
			'placeholder' => esc_html__( 'Hide', 'bricks' ),
		];

		$this->controls['subtotalTypography'] = [
			'tab' => 'content',
			'group' => 'cartSubtotal',
			'label' => esc_html__( 'Typography', 'bricks' ),
			'type' => 'typography',
			'css' => [
				[
					'property' => 'font',
					'selector' => '.mini-cart-link .cart-subtotal',
				],
			],
			'inline' => true,
			'small' => true,
			'required' => ['subtotalPosition', '!=', '']
		];

		// Cart detail
		$this->controls['hideCartDetails'] = [
			'tab' => 'content',
			'group' => 'cartDetails',
			'label' => esc_html__( 'Hide cart details', 'bricks' ),
			'type' => 'checkbox',
			'inline' => true,
			'description' => esc_html__( 'Hide cart details to link directly to the cart.', 'bricks' ),
		];
  }

  public function render() {
    $settings = $this->settings;

		// Mini cart link
		$this->set_attribute( 'a', 'href', isset( $settings['hideCartDetails'] ) ? wc_get_cart_url() : '#' );

		$cart_icon = isset( $settings['icon'] ) ? self::render_control_icon( $settings['icon'] ) : false;
		$cart_count = is_object( WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		$subtotal_position = isset( $settings['subtotalPosition'] ) ? $settings['subtotalPosition'] : false;
		$subtotal = is_object( WC()->cart ) && $subtotal_position ? WC()->cart->get_cart_subtotal() : 0;

		$this->set_attribute( 'a', 'class', [
			'mini-cart-link',
			'toggle-button',
			isset( $settings['hideCartDetails'] ) ? '' : 'bricks-woo-toggle',
			$cart_count == 0 ? 'hide-count' : '',
		] );
    ?>

    <div class="mini-cart-wrapper">
			<a <?php echo $this->render_attributes( 'a' ); ?> data-toggle-target=".cart-detail">
				<span class="cart-icon">
					<?php echo $cart_icon; ?>
					<span class="cart-count"><?php echo absint( $cart_count ); ?></span>
				</span>

				<?php if ( $subtotal_position ) { ?>
					<span class="cart-subtotal"><?php echo $subtotal; ?></span>
				<?php } ?>
			</a>

			<?php if ( ! isset( $settings['hideCartDetails'] ) ) { ?>
				<div class="cart-detail">
					<div class="widget_shopping_cart_content"></div>
				</div>
			<?php } ?>
    </div>

	<?php
	}

  public static function render_builder() { ?>
    <script type="text/x-template" id="tmpl-bricks-element-woocommerce-mini-cart">
			<a class="mini-cart-link toggle-button">
				<span class="cart-icon">
					<icon-svg v-if="settings.icon" :iconSettings="settings.icon"/>
					<span class="cart-count">0</span>
				</span>

				<span v-if="settings.subtotalPosition" class="cart-subtotal">$0,00</span>
			</a>
		</script>
    <?php
	}
}
