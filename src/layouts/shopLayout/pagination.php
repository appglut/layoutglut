<?php

namespace Layoutglut\layouts\shopLayout;

class pagination {

	public function __construct() {
		// Constructor logic if needed
	}

	public function render_pagination( $option_to_show, $current_page, $total_pages, $page_id ) {
		?>
		<div class="layoutglut-pagination-container">
			<?php if ( $option_to_show === 'pagination-number' ) { ?>
				<div id="numbering-pagination">
					<?php
					$current_page_permalink = get_permalink( $page_id );

					$paginate_output = paginate_links( array(
						'base' => trailingslashit( $current_page_permalink ) . 'page/%#%/',
						'format' => 'page/%#%/',
						'current' => max( 1, $current_page ),
						'total' => $total_pages,
						'prev_text' => __( '←', 'layoutglut' ),
						'next_text' => __( '→', 'layoutglut' ),
						'type' => 'plain',
					) );
					echo wp_kses_post( $paginate_output ?? '' );
					?>
				</div>
			<?php } elseif ( $option_to_show === 'pagination-loadmore' ) { ?>
				<div class="layoutglut-pagination layoutglut-pagination-load-more">
					<button id="load-more-products" data-page="<?php echo esc_attr( $current_page ); ?>">
						<?php esc_html_e( 'Load More', 'layoutglut' ); ?>
					</button>
				</div>
			<?php } elseif ( $option_to_show === 'pagination-nextprev' ) { ?>
				<div class="layoutglut-pagination layoutglut-pagination-prev-next">
					<div id="next-prev-pagination">
						<?php if ( $current_page > 1 ) : ?>
							<a href="#" id="prev-page"
								data-page="<?php echo esc_attr( $current_page - 1 ); ?>"><?php esc_html_e( '« Previous', 'layoutglut' ); ?></a>
						<?php endif; ?>
						<?php if ( $current_page < $total_pages ) : ?>
							<a href="#" id="next-page"
								data-page="<?php echo esc_attr( $current_page + 1 ); ?>"><?php esc_html_e( 'Next »', 'layoutglut' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php } ?>
		</div>
		<?php
	}

}
