<?php if ( ! defined( 'ABSPATH' ) ) {
	die;
} // Cannot access directly.
/**
 *
 * Field: swatch_design_selector
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'AGLAYOUTGLUT_swatch_design_selector' ) ) {
	class AGLAYOUTGLUT_swatch_design_selector extends AGLAYOUTGLUTP {

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		public function render() {

			$args = wp_parse_args( $this->field, array(
				'id' => false,
				'designs' => array(),
			) );

			echo wp_kses_post( $this->field_before() );

			$default_designs = array(
				'round' => array(
					'title' => __('Round Swatches', 'layoutglut'),
					'description' => __('Circular swatch buttons with smooth edges', 'layoutglut'),
					'demo' => '<div class="swatch-demo-round">
						<span class="swatch-round" style="background: #ff6b6b; width: 32px; height: 32px; border-radius: 50%; display: inline-block;"></span>
						<span class="swatch-round" style="background: #4ecdc4; width: 32px; height: 32px; border-radius: 50%; display: inline-block;"></span>
					</div>'
				),
				'square' => array(
					'title' => __('Square Swatches', 'layoutglut'),
					'description' => __('Square swatch buttons with sharp corners', 'layoutglut'),
					'demo' => '<div class="swatch-demo-square">
						<span class="swatch-square" style="background: #ff6b6b; width: 32px; height: 32px; display: inline-block;"></span>
						<span class="swatch-square" style="background: #4ecdc4; width: 32px; height: 32px; display: inline-block;"></span>
					</div>'
				),
				'rounded_square' => array(
					'title' => __('Rounded Square', 'layoutglut'),
					'description' => __('Square swatches with slightly rounded corners', 'layoutglut'),
					'demo' => '<div class="swatch-demo-rounded">
						<span class="swatch-rounded" style="background: #ff6b6b; width: 32px; height: 32px; border-radius: 4px; display: inline-block;"></span>
						<span class="swatch-rounded" style="background: #4ecdc4; width: 32px; height: 32px; border-radius: 4px; display: inline-block;"></span>
					</div>'
				),
			);

			$designs = wp_parse_args( $args['designs'], $default_designs );
			$current_value = $this->value ?? 'round';

			?>
			<div class="layoutglut-swatch-design-selector">
				<?php
				$css = '.layoutglut-swatch-design-selector {
						width: 100%;
					}
					.layoutglut-swatch-design-options {
						display: flex;
						gap: 15px;
						flex-wrap: wrap;
						margin-top: 10px;
					}
					.layoutglut-swatch-design-option {
						border: 2px solid #e0e0e0;
						border-radius: 8px;
						padding: 15px;
						cursor: pointer;
						transition: all 0.3s ease;
						flex: 1;
						min-width: 180px;
						background: white;
						position: relative;
					}
					.layoutglut-swatch-design-option:hover {
						border-color: #0073aa;
						box-shadow: 0 4px 12px rgba(0,115,170,0.15);
						transform: translateY(-2px);
					}
					.layoutglut-swatch-design-option.selected {
						border-color: #0073aa;
						background-color: #f7fcff;
					}
					.layoutglut-swatch-design-option.selected::after {
						content: \'✓\';
						position: absolute;
						top: 8px;
						right: 8px;
						width: 24px;
						height: 24px;
						background: #0073aa;
						color: white;
						border-radius: 50%;
						display: flex;
						align-items: center;
						justify-content: center;
						font-size: 14px;
						font-weight: bold;
						box-shadow: 0 2px 4px rgba(0,115,170,0.3);
						z-index: 1;
					}
					.swatch-design-title {
						font-weight: 600;
						margin-bottom: 10px;
						color: #333;
						font-size: 14px;
					}
					.swatch-design-demo {
						background: #f9f9f9;
						padding: 12px;
						border-radius: 4px;
						margin-bottom: 10px;
						border: 1px solid #e0e0e0;
						display: flex;
						gap: 8px;
						align-items: center;
						justify-content: center;
						min-height: 50px;
					}
					.swatch-design-description {
						font-size: 12px;
						color: #666;
						line-height: 1.4;
					}';
				wp_add_inline_style('layoutglut-dynamic-css', $css );
				?>

				<div class="layoutglut-swatch-design-options">
					<?php foreach ( $designs as $design_key => $design ): ?>
						<div class="layoutglut-swatch-design-option <?php echo esc_attr( ($current_value === $design_key) ? 'selected' : '' ); ?>"
							 data-design="<?php echo esc_attr( $design_key ); ?>">
							<div class="swatch-design-title"><?php echo esc_html( $design['title'] ); ?></div>
							<div class="swatch-design-demo">
								<?php echo wp_kses_post( $design['demo'] ); ?>
							</div>
							<div class="swatch-design-description"><?php echo esc_html( $design['description'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>

				<input type="hidden"
					   name="<?php echo esc_attr( $this->field_name() ); ?>"
					   value="<?php echo esc_attr( $current_value ); ?>"
					   <?php echo wp_kses_post( $this->field_attributes() ); ?>>

				<?php
				$js = 'jQuery(document).ready(function($) {
						$(".layoutglut-swatch-design-selector .layoutglut-swatch-design-option").on("click", function() {
							var $this = $(this);
							var design = $this.data("design");
							var $container = $this.closest(".layoutglut-swatch-design-selector");

							$container.find(".layoutglut-swatch-design-option").removeClass("selected");
							$this.addClass("selected");

							var $input = $container.find("input[type=\"hidden\"]");
							if ($input.length) {
								$input.val(design);
							}
						});
					});';
				wp_add_inline_script('layoutglut-dynamic-js', $js);
				?>
			</div>

			<?php

			echo wp_kses_post( $this->field_after() );

		}

	}
}
