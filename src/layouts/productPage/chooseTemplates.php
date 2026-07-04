<?php
namespace Layoutglut\layouts\productPage;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class chooseTemplates {

	public function __construct() {

		add_action( 'admin_post_create_product_page_layout', array( $this, 'handleCreateProductPageLayout' ) );
		add_action( 'wp_ajax_layoutglut_get_template_demo_content', array( $this, 'handleGetTemplateDemoContent' ) );

	}
	public function loadProductPageTemplates() {
		// Enqueue template demo CSS files for HTML preview templates
		$template1_css = LAYOUTGLUT_URL . 'src/layouts/productPage/templates/template1/template1-demo.css';
		$template2_css = LAYOUTGLUT_URL . 'src/layouts/productPage/templates/template2/template2-demo.css';
		wp_enqueue_style('layoutglut-template1-demo', $template1_css, array('layoutglut-template-html-demo'), LAYOUTGLUT_VERSION);
		wp_enqueue_style('layoutglut-template2-demo', $template2_css, array('layoutglut-template-html-demo'), LAYOUTGLUT_VERSION);

		$tab_names = [
			'tab1' => [
				'name' => esc_html__("Templates", 'layoutglut'),
				'templates' => ['template1', 'template2']
			]

		];

		$template_names = [
			'template1' => esc_html__("Template One", 'layoutglut'),
			'template2' => esc_html__("Template Two ", 'layoutglut'),
		];

		// Define template images using the constant
		$template_images = [
			'template1' => 'template1.jpg',
			'template2' => 'template2.jpg',
		];

		// Define which templates use HTML preview vs image preview
		$html_preview_templates = ['template1', 'template2'];

		?>
		<div class="shopg-tab-container shopg-template-gallery" id="shopg-template-gallery">
			<!-- Template Gallery Loader -->
			<div id="template-gallery-loader" class="template-gallery-loader">
				<div class="loader-spinner"></div>
			</div>

			<div class="gallery-content-wrapper" >
				<ul class="shopg-tabs">
					<?php foreach ($tab_names as $tab_id => $tab): ?>
						<li class="shopg-tab" data-tab="<?php echo esc_attr($tab_id); ?>">
							<?php echo esc_html($tab['name']); ?>
						</li>
					<?php endforeach; ?>
				</ul>

			<?php foreach ($tab_names as $tab_id => $tab): ?>
				<div class="shopg-tab-content" id="<?php echo esc_attr($tab_id); ?>" style="background: transparent !important; border: none !important; padding: 20px 0 !important; flex-direction: column !important; gap: 0 !important;">
					<?php
					$template_count = 0;
					foreach ($tab['templates'] as $layout_template):
					$template_count++;
					$is_html_preview = in_array($layout_template, $html_preview_templates);
					?>
						<div class="shopg-template-preview" data-template="<?php echo esc_attr($layout_template); ?>" style="border: 3px solid #e1e5e9 !important; border-radius: 16px !important; margin: 0 auto !important; padding: 0 !important; background: #fff !important; box-shadow: 0 6px 20px rgba(0,0,0,0.15), 0 2px 8px rgba(0,0,0,0.1) !important; transition: all 0.3s ease !important; overflow: hidden !important; position: relative !important; display: block !important; width: 90% !important; box-sizing: border-box !important;">
							<!-- Enhanced Gradient Accent Bar -->
							<div class="template-header" style="padding: 22px 20px 18px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); background: linear-gradient(135deg, #2271b1 0%, #2a80b8 100%); color: white; position: relative;">
								<h2 style="margin: 0 auto; font-size: 16px; font-weight: 600; text-align: center; color:#fff; text-shadow: 0 1px 2px rgba(0,0,0,0.1);"><?php echo wp_kses_post($template_names[$layout_template]) ?? ''; ?></h2>
							</div>

							<div class="template-content product-demo">
								<?php if ($is_html_preview): ?>
									<!-- HTML Demo Preview for <?php echo esc_html($layout_template); ?> -->
									<div class="template-html-container">
										<!-- Background: Scaled HTML Preview -->
										<div class="html-preview-background">
											<?php $this->renderTemplatePreview($layout_template); ?>
										</div>

										<!-- Foreground: View Demo Button with Overlay -->
										<div class="html-preview-overlay">
											<button type="button" class="demo-view-btn" onclick="(typeof openHtmlDemoModal !== 'undefined' ? openHtmlDemoModal : window.originalOpenHtmlDemoModal)('<?php echo esc_attr($layout_template); ?>', 'product-page')">
												<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
													<circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
												<span>View Live Demo</span>
											</button>
										</div>
									</div>
								<?php else: ?>
									<!-- Image Preview for <?php echo esc_html($layout_template); ?> -->
									<div class="template-image-container" onclick="openImageModal('<?php echo esc_attr($template_images[$layout_template]); ?>')">
										<!-- Loading Placeholder -->
										<div class="image-loading-placeholder">
											<div class="loading-skeleton">
												<div class="skeleton-shimmer"></div>
											</div>
											<div class="loading-icon">
												<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M21 19V5C21 3.9 20.1 3 19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19ZM8.5 13.5L11 16.51L14.5 12L19 18H5L8.5 13.5Z" fill="#e0e0e0"/>
												</svg>
											</div>
										</div>

										<!-- Template Image (same for preview and modal) -->
										<img src="<?php echo esc_url(LAYOUTGLUT_URL .'global-assets/images/demo-image.png');// phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage ?>"
											 alt="<?php echo esc_attr($template_names[$layout_template]); ?>"
											 class="template-preview-image"
											 loading="lazy">

										<!-- Hover Overlay -->
										<div class="image-overlay">
											<div class="expand-icon-container">
												<svg class="expand-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M15 3H21V9M9 21H3V15M21 3L14 10M3 21L10 14" stroke="#333333" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</div>
										</div>
									</div>
								<?php endif; ?>
							</div>

							<div class="template-footer">
									<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
										<input type="hidden" name="action" value="create_product_page_layout">
										<input type="hidden" name="layout_template" value="<?php echo esc_attr($layout_template); ?>">
										<?php
										global $wpdb;
										$table_name = $wpdb->prefix . 'layoutglut_product_page_layout';

										// Get next layout ID with caching
										$cache_key = 'layoutglut_product_page_max_layout_id';
										$max_id = wp_cache_get( $cache_key );

										if ( false === $max_id ) {
												// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Required for MAX ID lookup
											$max_id = $wpdb->get_var(
												"SELECT MAX(id) FROM {$wpdb->prefix}layoutglut_product_page_layout"
											);
											wp_cache_set( $cache_key, $max_id, '', 300 ); // Cache for 5 minutes
										}

										$layout_id = intval($max_id) + 1 ?: 1;
										?>
										<input type="hidden" name="layout_id" value="<?php echo esc_attr($layout_id); ?>">
										<?php wp_nonce_field('create_product_page_layout_nonce', 'create_product_page_layout_nonce'); ?>
										<button type="submit" class="choose-template-btn">
											<?php esc_html_e("Choose & Customize", 'layoutglut'); ?>
										</button>
									</form>
							</div>
						</div>

						<!-- Add professional divider between templates -->
						<?php if ($template_count < count($tab['templates'])): ?>
						<div style="margin: 40px 0; padding: 20px 0;">
							<div style="width:90%; margin:0 auto; height: 3px; background: linear-gradient(90deg,
								#d1d5db 0%,
								#3b82f6 25%,
								#1d4ed8 50%,
								#3b82f6 75%,
								#d1d5db 100%);
								border-radius: 2px;
								box-shadow: 0 2px 4px rgba(29, 78, 216, 0.1);">
							</div>
						</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			</div><!-- End of gallery-content-wrapper -->
		</div>

		<!-- Image Modal -->
		<div id="imageModal" class="layoutglut-template-modal-image-modal" style="display: none;">
			<div class="layoutglut-template-modal-modal-content">
				<span class="layoutglut-template-modal-close-modal" onclick="closeImageModal()">&times;</span>
				<div class="layoutglut-template-modal-modal-body">
					<img id="modalMainImage" src="" alt="Template Preview" class="layoutglut-template-modal-modal-image"><?php // phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage ?>
				</div>
			</div>
		</div>

		<!-- HTML Demo Modal -->
		<div id="layoutglut-html-demo-modal" class="layoutglut-template-modal-image-modal" style="display: none;">
			<div class="layoutglut-template-modal-modal-content layoutglut-html-demo-modal-content">
				<span class="layoutglut-template-modal-close-modal" onclick="closeHtmlDemoModal('product-page')">&times;</span>
				<div class="layoutglut-template-modal-modal-body">
					<div class="html-demo-header" id="htmlDemoHeader">
						<h3 class="html-demo-header-title" id="htmlDemoTitle">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M15 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.7893 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M15 3V7H9V3H15Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							Template Preview
						</h3>
						<p class="html-demo-header-subtitle">Explore the full interactive product page layout below</p>
					</div>
					<div id="htmlDemoContent" class="html-demo-full-view">
						<?php $this->renderTemplatePreview('template1'); ?>
					</div>
				</div>
			</div>
		</div>



		<!-- Include global template CSS and JS -->
			<?php wp_enqueue_style("layoutglut-template-html-demo", esc_url(LAYOUTGLUT_URL . "global-assets/css/template-html-demo.css"), array(), LAYOUTGLUT_VERSION); ?>

		<!-- Define global variables for the template HTML demo -->
				<?php wp_add_inline_script('layoutglut-dynamic-js', 'window.layoutglut_admin_vars = {
			ajax_url: \'<?php echo esc_js(admin_url(\'admin-ajax.php\')); ?>\',
			nonce: \'<?php echo esc_js(wp_create_nonce(\'layoutglut_admin_nonce\')); ?>\'
		};'); ?>
			<?php wp_enqueue_script("layoutglut-template-html-demo", esc_url(LAYOUTGLUT_URL . "global-assets/js/template-html-demo.js"), array(), LAYOUTGLUT_VERSION, true); ?>

		<?php wp_add_inline_style('layoutglut-dynamic-css', '/* Ensure proper overflow for all templates */
		.shopg-template-preview .html-preview-background {
			height: 400px !important;
			overflow: hidden !important;
			position: relative !important;
		}




		.shopg-template-preview .layoutglut-single-template2 .container {
			max-width: none !important;
			padding: 0 !important;
		}

		.shopg-template-preview .layoutglut-single-template2 .product-page {
			gap: 30px !important;
		}

		.shopg-template-preview .layoutglut-single-template2 .product-tabs,
		.shopg-template-preview .layoutglut-single-template2 .related-products {
			display: none !important;
		}



		.shopg-template-preview .layoutglut-product-page.template1 .product-page-container {
			max-width: none !important;
		}

		/* Ensure the template footer is visible for all templates */
		.template-footer {
			display: block !important;
		}

		/* Fix Template1 display in modal */
		.html-demo-full-view .layoutglut-product-page.template1 {
			background: #ffffff !important;
			width: 100% !important;
			max-width: none !important;
			margin: 0 !important;
			padding: 0 !important;
			box-sizing: border-box !important;
		}

		.html-demo-full-view .layoutglut-product-page.template1 .product-page-container {
			background: #ffffff !important;
			max-width: 1200px !important;
			margin: 0 auto !important;
			padding: 0 !important;
			width: 100% !important;
		}

		.html-demo-full-view .layoutglut-product-page.template1 .product-main-wrapper {
			display: grid !important;
			grid-template-columns: 1fr 1fr !important;
			gap: 40px !important;
			width: 100% !important;
		}

		/* Fix Template2 display in modal */
		.html-demo-full-view .layoutglut-single-template2 {
			background: #ffffff !important;
			width: 100% !important;
			max-width: none !important;
			margin: 0 !important;
			padding: 0 !important;
			box-sizing: border-box !important;
		}

		.html-demo-full-view .layoutglut-single-template2 .container {
			max-width: 1200px !important;
			margin: 0 auto !important;
			padding: 0 20px !important;
			width: 100% !important;
		}

		.html-demo-full-view .layoutglut-single-template2 .product-page {
			display: grid !important;
			grid-template-columns: 1fr 1fr !important;
			gap: 40px !important;
			width: 100% !important;
		}

		.html-demo-full-view .layoutglut-single-template2 .product-gallery {
			width: 100% !important;
		}

		.html-demo-full-view .layoutglut-single-template2 .product-details {
			width: 100% !important;
		}

		/* Ensure Template1 and Template2 styles don\'t break in modal */
		.html-demo-full-view .layoutglut-product-page *,
		.html-demo-full-view .layoutglut-product-page .product-page-container *,
		.html-demo-full-view .layoutglut-product-page .product-main-wrapper *,
		.html-demo-full-view .layoutglut-single-template2 *,
		.html-demo-full-view .layoutglut-single-template2 .container *,
		.html-demo-full-view .layoutglut-single-template2 .product-page * {
			box-sizing: border-box !important;
		}

		/* Fix responsive layout */
		@media (max-width: 768px) {
			.html-demo-full-view .layoutglut-product-page.template1 .product-main-wrapper,
			.html-demo-full-view .layoutglut-single-template2 .product-page {
				grid-template-columns: 1fr !important;
				gap: 20px !important;
			}
		}

		/* Reset any conflicting CSS */
		.shopg-template-preview .html-preview-background * {
			box-sizing: border-box !important;
		}

		.shopg-template-preview .html-preview-background > div {
			float: none !important;
			clear: both !important;

		 }'); ?>
        <?php
        }



	/**
	 * Render Template Preview (dynamic for any template)
	 */
	private function renderTemplatePreview($template_id) {
		// Security: Only allow free templates
		$allowed_templates = array('template1', 'template2');
		if (!in_array($template_id, $allowed_templates, true)) {
			return;
		}

		// Regular templates use template-specific file names: template1Markup.php, template1Style.php
		$markup_class = "\\Layoutglut\\layouts\\productPage\\templates\\{$template_id}\\{$template_id}Markup";
		$style_class = "\\Layoutglut\\layouts\\productPage\\templates\\{$template_id}\\{$template_id}Style";

		// Include the template files
		$markup_file = LAYOUTGLUT_PATH . "src/layouts/productPage/templates/{$template_id}/{$template_id}Markup.php";
		$style_file = LAYOUTGLUT_PATH . "src/layouts/productPage/templates/{$template_id}/{$template_id}Style.php";

		if (file_exists($markup_file) && file_exists($style_file)) {
			require_once $markup_file;
			require_once $style_file;

			if (class_exists($markup_class) && class_exists($style_class)) {
				$markup = new $markup_class();
				$style = new $style_class();

				// Render the markup
				$markup->layout_render(array('layout_id' => 0));

				// Load JavaScript for interactive functionality
				$js_file = LAYOUTGLUT_PATH . 'src/layouts/productPage/templates/' . $template_id . '/' . $template_id . '-frontend.js';

				if (file_exists($js_file)) {
					$js_content = file_get_contents($js_file); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JS content is from trusted local template files, not user input. The template_id is validated against allowed values (template1, template2) before this point.
						wp_add_inline_script('layoutglut-dynamic-js', $js_content);
				}
			}
		}
	}

	/**
	 * Render Template Full Demo (dynamic for any template)
	 */
	private function renderTemplateFullDemo($template_id) {
		// Security: Only allow free templates
		$allowed_templates = array('template1', 'template2');
		if (!in_array($template_id, $allowed_templates, true)) {
			return;
		}

		// Regular templates use template-specific file names: template1Markup.php, template1Style.php
		$markup_class = "\\Layoutglut\\layouts\\productPage\\templates\\{$template_id}\\{$template_id}Markup";
		$style_class = "\\Layoutglut\\layouts\\productPage\\templates\\{$template_id}\\{$template_id}Style";

		// Include the template files
		$markup_file = LAYOUTGLUT_PATH . "src/layouts/productPage/templates/{$template_id}/{$template_id}Markup.php";
		$style_file = LAYOUTGLUT_PATH . "src/layouts/productPage/templates/{$template_id}/{$template_id}Style.php";

		if (file_exists($markup_file) && file_exists($style_file)) {
			require_once $markup_file;
			require_once $style_file;

			if (class_exists($markup_class) && class_exists($style_class)) {
				$markup = new $markup_class();
				$style = new $style_class();


				// Add additional modal-specific styles to ensure proper display
				wp_add_inline_style('layoutglut-dynamic-css', '.template-demo-container {
					padding: 20px !important;
					background: #fff !important;
					border-radius: 8px !important;
					margin: 0 !important;
				}
				.template-demo-container .layoutglut-product-page,
				.template-demo-container .layoutglut-single-template2 {
					background: #fff !important;
				}');

				// Add container with proper padding
				echo '<div class="template-demo-container">';

				// Render the markup with default settings
				$template_data = array(
					'layout_id' => 0,
					'settings' => array()
				);

				$markup->layout_render($template_data);

				echo '</div>';

				// Load JavaScript for interactive functionality
				$js_file = LAYOUTGLUT_PATH . 'src/layouts/productPage/templates/' . $template_id . '/' . $template_id . '-frontend.js';

				if (file_exists($js_file)) {
					$js_content = file_get_contents($js_file); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JS content is from trusted local template files, not user input. The template_id is validated against allowed values (template1, template2) before this point.
						wp_add_inline_script('layoutglut-dynamic-js', $js_content);
				}
			}
		}
	}

	/**
	 * Handle AJAX request for template demo content
	 */
	public function handleGetTemplateDemoContent() {
		// Verify nonce
		if (!isset($_POST["nonce"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["nonce"])), 'layoutglut_admin_nonce')) {
			wp_die('Security check failed', 'Error', ['response' => 403]);
		}

		if ( ! current_user_can( 'manage_options' ) ) { wp_send_json_error( array( 'message' => 'Unauthorized' ) ); }

		$template_id = isset($_POST['template_id']) ? sanitize_text_field(wp_unslash($_POST["template_id"])) : '';
		$module_type = isset($_POST['module_type']) ? sanitize_text_field(wp_unslash($_POST["module_type"])) : '';

		if (empty($template_id) || $module_type !== 'product-page') {
			wp_die('Invalid parameters', 'Error', ['response' => 400]);
		}

		ob_start();

		// Use dynamic rendering for any template
		$this->renderTemplateFullDemo($template_id);

		$html = ob_get_clean();

		// Allow style and script tags in admin AJAX responses for template demos
		$allowed_html = wp_kses_allowed_html('post');

		// Allow style and script tags
		$allowed_html['style'] = array('media' => true);
		$allowed_html['script'] = array(
			'src' => true,
			'type' => true,
			'id' => true,
			'async' => true,
			'defer' => true
		);
		$allowed_html['link'] = array(
			'href' => true,
			'rel' => true,
			'type' => true,
			'id' => true,
			'media' => true
		);

		// Allow common attributes for all elements
		$common_attrs = array(
			'class' => true,
			'id' => true,
			'style' => true,
			'data-*' => true,
			'aria-*' => true,
			'role' => true,
			'hidden' => true,
		);

		// Apply common attributes to block elements
		$block_elements = array('div', 'section', 'article', 'aside', 'header', 'footer', 'nav', 'main');
		foreach ($block_elements as $tag) {
			if (!isset($allowed_html[$tag])) {
				$allowed_html[$tag] = array();
			}
			$allowed_html[$tag] = array_merge($allowed_html[$tag], $common_attrs);
		}

		// Specific element attributes
		$allowed_html['div'] = array_merge($allowed_html['div'] ?? array(), array(
			'data-layout-id' => true,
			'data-demo-mode' => true,
			'data-index' => true,
			'data-image-full' => true,
			'data-lightbox-enabled' => true,
			'data-cursor-style' => true,
			'data-hover-zoom-enabled' => true,
			'data-hover-zoom-level' => true,
			'data-alignment' => true,
			'data-hover-scale' => true,
			'data-tab' => true,
			'data-value' => true,
			'data-badge' => true,
		));

		$allowed_html['img'] = array_merge($allowed_html['img'] ?? array(), array(
			'src' => true,
			'alt' => true,
			'class' => true,
			'id' => true,
			'style' => true,
			'width' => true,
			'height' => true,
			'loading' => true,
			'data-index' => true,
			'data-image-full' => true,
			'srcset' => true,
			'sizes' => true,
		));

		$allowed_html['button'] = array_merge($allowed_html['button'] ?? array(), array(
			'type' => true,
			'class' => true,
			'id' => true,
			'style' => true,
			'name' => true,
			'value' => true,
			'disabled' => true,
			'onclick' => true,
			'data-value' => true,
			'aria-label' => true,
			'aria-disabled' => true,
		));

		$allowed_html['span'] = array_merge($allowed_html['span'] ?? array(), $common_attrs);
		$allowed_html['i'] = array_merge($allowed_html['i'] ?? array(), array(
			'class' => true,
			'style' => true,
			'aria-hidden' => true,
		));

		$allowed_html['svg'] = array_merge($allowed_html['svg'] ?? array(), array(
			'width' => true,
			'height' => true,
			'viewBox' => true,
			'fill' => true,
			'xmlns' => true,
			'class' => true,
			'style' => true,
		));

		$allowed_html['path'] = array_merge($allowed_html['path'] ?? array(), array(
			'd' => true,
			'stroke' => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'fill' => true,
			'fill-rule' => true,
		));

		$allowed_html['polyline'] = array_merge($allowed_html['polyline'] ?? array(), array(
			'points' => true,
			'stroke' => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'fill' => true,
		));

		$allowed_html['form'] = array_merge($allowed_html['form'] ?? array(), array(
			'action' => true,
			'method' => true,
			'class' => true,
			'id' => true,
			'data-product_id' => true,
		));

		$allowed_html['input'] = array_merge($allowed_html['input'] ?? array(), array(
			'type' => true,
			'name' => true,
			'value' => true,
			'class' => true,
			'id' => true,
			'placeholder' => true,
			'min' => true,
			'max' => true,
			'step' => true,
			'required' => true,
			'checked' => true,
			'disabled' => true,
			'style' => true,
		));

		$allowed_html['a'] = array_merge($allowed_html['a'] ?? array(), array(
			'href' => true,
			'class' => true,
			'id' => true,
			'target' => true,
			'rel' => true,
			'onclick' => true,
			'style' => true,
			'aria-label' => true,
		));

		$allowed_html['ul'] = array_merge($allowed_html['ul'] ?? array(), $common_attrs);
		$allowed_html['li'] = array_merge($allowed_html['li'] ?? array(), array(
			'class' => true,
			'id' => true,
			'style' => true,
			'data-tab' => true,
		));

		$allowed_html['h1'] = array_merge($allowed_html['h1'] ?? array(), $common_attrs);
		$allowed_html['h2'] = array_merge($allowed_html['h2'] ?? array(), $common_attrs);
		$allowed_html['h3'] = array_merge($allowed_html['h3'] ?? array(), $common_attrs);
		$allowed_html['h4'] = array_merge($allowed_html['h4'] ?? array(), $common_attrs);
		$allowed_html['h5'] = array_merge($allowed_html['h5'] ?? array(), $common_attrs);
		$allowed_html['h6'] = array_merge($allowed_html['h6'] ?? array(), $common_attrs);

		$allowed_html['p'] = array_merge($allowed_html['p'] ?? array(), $common_attrs);
		$allowed_html['label'] = array_merge($allowed_html['label'] ?? array(), array(
			'class' => true,
			'id' => true,
			'for' => true,
			'style' => true,
		));

		$allowed_html['select'] = array_merge($allowed_html['select'] ?? array(), array(
			'name' => true,
			'class' => true,
			'id' => true,
			'style' => true,
		));

		$allowed_html['textarea'] = array_merge($allowed_html['textarea'] ?? array(), array(
			'name' => true,
			'class' => true,
			'id' => true,
			'rows' => true,
			'cols' => true,
			'style' => true,
		));

		echo wp_kses($html, $allowed_html);
		wp_die();
	}

	public function handleCreateProductPageLayout() {

		// 2. Verify nonce and capabilities
		if (
	    !isset($_POST['create_product_page_layout_nonce']) ||
	    !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['create_product_page_layout_nonce'])), 'create_product_page_layout_nonce') ||
	    !current_user_can('manage_options')
		) {
			wp_die('Security check failed', 'Error', ['response' => 403]);
		}
		try {

			// 4. Validate required POST data
			if (!isset($_POST['layout_id']) || !isset($_POST['layout_template'])) {
				wp_die('Missing required fields', 'Error', ['response' => 400]);
			}

			// 5. Prepare data for insertion
			$current_time = current_time('mysql');
			$data = array(
				'id' => absint($_POST['layout_id']),
				'layout_name' => sanitize_text_field('Layout(#' . absint($_POST['layout_id']) . ')'),
				'layout_template' => sanitize_text_field(wp_unslash($_POST['layout_template'])),
				'layout_settings' => '{}', // Default empty JSON object
				'created_at' => $current_time,
				'updated_at' => $current_time
			);

			// 6. Format specifiers for wpdb
			$format = array(
				'%d',  // id
				'%s',  // layout_name
				'%s',  // layout_template
				'%s',  // layout_settings
				'%s',  // created_at
				'%s'   // updated_at
			);

			// 7. Database insertion
			global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$table_name = $wpdb->prefix . 'layoutglut_product_page_layout';

			// Ensure the table exists before trying to insert
				$cache_key = "layoutglut_single_table_exists_" . md5($table_name);
				$table_exists = wp_cache_get($cache_key, "layoutglut");
				if (false === $table_exists) {
					$table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name)) === $table_name; // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Cached result
					wp_cache_set($cache_key, $table_exists, "layoutglut", HOUR_IN_SECONDS);
				}
			if ( ! $table_exists ) {
				// Table doesn't exist, create it
				\Layoutglut\LayoutglutDatabase::create_single_layouts();
			}

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$inserted = $wpdb->insert($table_name, $data, $format);

			if ($inserted === false) {
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
				wp_die('Database insertion failed: ' . wp_kses_post($wpdb->last_error), 'Error', ['response' => 500]);
			}

			// 8. Redirect on success
			$redirect_url = add_query_arg(
				array(
					'page' => 'layoutglut_layouts',
					'editor' => 'product_page',
					'layout_id' => absint($_POST['layout_id'])
				),
				admin_url('admin.php')
			);

			wp_safe_redirect($redirect_url);
			exit;

		} catch (Exception $e) {
			wp_die('An error occurred: ' . wp_kses_post($e->getMessage()), 'Error', ['response' => 500]);
		}
	}

	public static function get_instance() {
		static $instance;

		if ( is_null( $instance ) ) {
			$instance = new self();
		}
		return $instance;
	}
}
