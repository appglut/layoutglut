<?php if ( ! defined( 'ABSPATH' ) ) {
	die;
} // Cannot access directly.
/**
 *
 * Field: position_selector
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'AGLAYOUTGLUT_position_selector' ) ) {
	class AGLAYOUTGLUT_position_selector extends AGLAYOUTGLUTP {

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		public function render() {

			$args = wp_parse_args( $this->field, array(
				'id' => false,
				'positions' => array(),
			) );

			echo wp_kses_post( $this->field_before() );

			$default_positions = array(
				'before_title' => array(
					'title' => __('Before Product Title', 'layoutglut'),
					'description' => __('Display content above the product title', 'layoutglut'),
					'icon' => '↑'
				),
				'after_title' => array(
					'title' => __('After Product Title', 'layoutglut'),
					'description' => __('Display content below the product title', 'layoutglut'),
					'icon' => '↓'
				),
				'before_price' => array(
					'title' => __('Before Price', 'layoutglut'),
					'description' => __('Display content above the price', 'layoutglut'),
					'icon' => '↑'
				),
				'after_price' => array(
					'title' => __('After Price', 'layoutglut'),
					'description' => __('Display content below the price', 'layoutglut'),
					'icon' => '↓'
				),
				'before_add_to_cart' => array(
					'title' => __('Before Add to Cart', 'layoutglut'),
					'description' => __('Display content above the add to cart button', 'layoutglut'),
					'icon' => '↑'
				),
				'after_add_to_cart' => array(
					'title' => __('After Add to Cart', 'layoutglut'),
					'description' => __('Display content below the add to cart button', 'layoutglut'),
					'icon' => '↓'
				),
				'before_meta' => array(
					'title' => __('Before Product Meta', 'layoutglut'),
					'description' => __('Display content above categories/tags', 'layoutglut'),
					'icon' => '↑'
				),
				'after_meta' => array(
					'title' => __('After Product Meta', 'layoutglut'),
					'description' => __('Display content below categories/tags', 'layoutglut'),
					'icon' => '↓'
				),
			);

			$positions = wp_parse_args( $args['positions'], $default_positions );
			$current_value = $this->value ?? 'after_title';

			?>
			<div class="layoutglut-position-selector">
				<?php wp_add_inline_style('layoutglut-dynamic-css', '.layoutglut-position-selector {
					width: 100%;
				}
				.layoutglut-position-options {
					display: grid;
					grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
					gap: 12px;
					margin-top: 10px;
				}
				.layoutglut-position-option {
					border: 2px solid #e0e0e0;
					border-radius: 8px;
					padding: 12px;
					cursor: pointer;
					transition: all 0.3s ease;
					background: white;
					position: relative;
					text-align: center;
				}
				.layoutglut-position-option:hover {
					border-color: #0073aa;
					box-shadow: 0 2px 8px rgba(0,115,170,0.1);
				}
				.layoutglut-position-option.selected {
					border-color: #0073aa;
					background-color: #f7fcff;
				}
				.layoutglut-position-option.selected::after {
					content: \'✓\';
					position: absolute;
					top: 6px;
					right: 6px;
					width: 20px;
					height: 20px;
					background: #0073aa;
					color: white;
					border-radius: 50%;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 12px;
					font-weight: bold;
					box-shadow: 0 2px 4px rgba(0,115,170,0.3);
					z-index: 1;
				}
				.position-icon {
					font-size: 18px;
					margin-bottom: 5px;
					color: #0073aa;
				}
				.position-title {
					font-weight: 600;
					margin-bottom: 5px;
					color: #333;
					font-size: 13px;
				}
				.position-description {
					font-size: 11px;
					color: #666;
					line-height: 1.3;
				}'); ?>

				<div class="layoutglut-position-options">
					<?php foreach ( $positions as $position_key => $position ): ?>
						<div class="layoutglut-position-option <?php echo ($current_value === $position_key) ? 'selected' : ''; ?>"
							 data-position="<?php echo esc_attr( $position_key ); ?>">
							<div class="position-icon"><?php echo esc_html( $position['icon'] ); ?></div>
							<div class="position-title"><?php echo esc_html( $position['title'] ); ?></div>
							<div class="position-description"><?php echo esc_html( $position['description'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>

				<input type="hidden"
					   name="<?php echo esc_attr( $this->field_name() ); ?>"
					   value="<?php echo esc_attr( $current_value ); ?>"
					   <?php echo wp_kses_post( $this->field_attributes() ); ?>>

				<?php
				$js = "jQuery(document).ready(function($) {
						$('.layoutglut-position-selector .layoutglut-position-option').on('click', function() {
							var \$this = $(this);
							var position = \$this.data('position');
							var \$container = \$this.closest('.layoutglut-position-selector');
							\$container.find('.layoutglut-position-option').removeClass('selected');
							\$this.addClass('selected');
							var \$input = \$container.find('input[type=\"hidden\"]');
							if (\$input.length) {
								\$input.val(position);
							}
						});
					});";
				wp_add_inline_script( 'layoutglut-dynamic-js', $js );
				?>
			</div>

			<?php

			echo wp_kses_post( $this->field_after() );

		}

	}
}