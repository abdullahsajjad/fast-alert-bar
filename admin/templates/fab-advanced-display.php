<?php
/**
 * Admin view for the Advanced settings subpage.
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/admin/templates
 */

// If this file is called directly, abort.
defined( 'ABSPATH' ) || die();

settings_errors();
?>
<div class="wrap fab-wrap">
	<div class="fab-admin-header">
		<div class="fab-admin-header-inner">
			<span class="dashicons dashicons-megaphone fab-header-icon"></span>
			<div>
				<h1 class="fab-admin-title"><?php esc_html_e( 'Advanced Settings', 'fast-alert-bar' ); ?></h1>
				<p class="fab-admin-subtitle"><?php esc_html_e( 'Data management and advanced options.', 'fast-alert-bar' ); ?></p>
			</div>
		</div>
	</div>

	<form method="post" action="options.php">
		<?php settings_fields( 'fab_advanced_settings' ); ?>

		<div class="fab-card">
			<div class="fab-card-header">
				<h2 class="fab-card-title">
					<span class="dashicons dashicons-database"></span>
					<?php esc_html_e( 'Data Management', 'fast-alert-bar' ); ?>
				</h2>
			</div>
			<div class="fab-card-body">
				<table class="form-table fab-form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Remove Plugin Data', 'fast-alert-bar' ); ?></th>
						<td>
							<?php do_action( 'fab_advanced_remove_data_field' ); ?>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<?php submit_button( __( 'Save Changes', 'fast-alert-bar' ) ); ?>
	</form>
</div>
