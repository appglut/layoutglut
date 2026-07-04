<?php

if ( ! defined( 'ABSPATH' ) ) {
	die;
} // Cannot access directly.

if ( ! class_exists( 'AGLAYOUTGLUT_email_subscribers' ) ) {
	class AGLAYOUTGLUT_email_subscribers extends AGLAYOUTGLUTP {

		/**
		 * Value
		 *
		 * @var array
		 */
		public $value = array();

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		// Render the form and table
		public function render() {
			echo wp_kses_post($this->field_before());

			$args = wp_parse_args(
				$this->field,
				array(
					'from_name' => '',
					'from_email' => '',
					'email_body' => '',
					'send_email' => '',
					'time_value' => '',
					'time_unit' => '',
				)
			);

			$default_value = array(
				'from_name' => '',
				'from_email' => '',
				'email_body' => '',
				'send_email' => '',
				'time_value' => '',
				'time_unit' => '',
			);

			$default_value = ( ! empty( $this->field['default'] ) ) ? wp_parse_args( $this->field['default'], $default_value ) : $default_value;
			$this->value = wp_parse_args( $this->value, $default_value );
			?>

			<div class="agl-fieldset-content">

			</div>

			<div class="agl-user-subscription-table">
				<h3><?php esc_html_e( 'Subscribed Users', 'layoutglut' ); ?></h3>
				<table class="widefat">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Name', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Email', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Subscription Status', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Lock Type', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Expiry Date', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Created At', 'layoutglut' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'layoutglut' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php
						global $wpdb;
						$table_name = $wpdb->prefix . 'layoutglut_lock_settings';
						// Use wpdb::prepare for secure SQL queries - table name is safely escaped and query is prepared
						$subscribed_users = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table query
							$wpdb->prepare(
								"SELECT * FROM %i", // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.UnsupportedIdentifierPlaceholder -- %i is for table identifiers, requires WP 6.2+
								$table_name
							),
							OBJECT
						);

						if ( ! empty( $subscribed_users ) ) {
							foreach ( $subscribed_users as $user ) {
								$name = esc_html( $user->name_subscribe );
								$email = esc_html( $user->email_subscribe );
								$status = esc_html( $user->subscription_status );
								$lock_type = esc_html( $user->lock_type );
								$expiry_date = ! empty( $user->expiry_date ) ? esc_html( $user->expiry_date ) : __( 'N/A', 'layoutglut' );
								$created_at = esc_html( $user->created_at );
								?>
								<tr>
									<td><?php echo esc_html($name); ?></td>
									<td><?php echo esc_html($email); ?></td>
									<td>
										<span class="subscription-status status-<?php echo sanitize_html_class( $status ); ?>">
											<?php echo esc_html($status); ?>
										</span>
									</td>
									<td><?php echo esc_attr($lock_type); ?></td>
									<td><?php echo esc_attr($expiry_date); ?></td>
									<td><?php echo esc_attr($created_at); ?></td>
									<td>
										<button class="agl-send-email-button"
											data-email="<?php echo esc_attr( $user->email_subscribe ); ?>">
											<?php esc_html_e( 'Send Email', 'layoutglut' ); ?>
										</button>
										<button class="agl-edit-user-button" data-id="<?php echo esc_attr( $user->id ); ?>">
											<?php esc_html_e( 'Edit', 'layoutglut' ); ?>
										</button>
									</td>
								</tr>
								<?php
							}
						} else {
							?>
							<tr>
								<td colspan="7"><?php esc_html_e( 'No data available', 'layoutglut' ); ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
			<?php
		}
	}
}