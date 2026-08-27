<?php
/**
 * Admin area view for the main Alert Bar settings.
 *
 * Includes a live visual preview that updates in real-time as settings change.
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/admin/templates
 */

// If this file is called directly, abort.
defined( 'ABSPATH' ) || die();

$fab_settings   = get_option( 'fab_settings' );
$bg_color       = esc_attr( $fab_settings['background_color'] ?? '#ff0000' );
$txt_color      = esc_attr( $fab_settings['text_color'] ?? '#ffffff' );
$font_size      = absint( $fab_settings['font_size'] ?? 14 );
$padding_top    = absint( $fab_settings['padding_top'] ?? 10 );
$padding_right  = absint( $fab_settings['padding_right'] ?? 40 );
$padding_bottom = absint( $fab_settings['padding_bottom'] ?? 10 );
$padding_left   = absint( $fab_settings['padding_left'] ?? 40 );
$news_title     = $fab_settings['news_title'] ?? '';
$custom_css     = $fab_settings['custom_css'] ?? '';
$close_icon_url = $fab_settings['close_icon_url'] ?? '';
$default_icon   = FAB_PLUGIN_URL . 'admin/assets/img/close-default.svg';

settings_errors();
?>
<div class="wrap fab-wrap">

	<!-- Admin Header -->
	<div class="fab-admin-header">
		<div class="fab-admin-header-inner">
			<span class="dashicons dashicons-megaphone fab-header-icon"></span>
			<div>
				<h1 class="fab-admin-title"><?php esc_html_e( 'Alert Bar', 'fast-alert-bar' ); ?></h1>
				<p class="fab-admin-subtitle"><?php esc_html_e( 'Design and configure your site-wide alert bar.', 'fast-alert-bar' ); ?></p>
			</div>
		</div>
		<span class="fab-version-badge">v<?php echo esc_html( FAB_VERSION ); ?></span>
	</div>

	<!-- Live Preview (sticky) -->
	<div class="fab-preview-wrapper" id="fab-preview-wrapper">
		<div class="fab-preview-label">
			<span class="dashicons dashicons-visibility"></span>
			<?php esc_html_e( 'Live Preview', 'fast-alert-bar' ); ?>
		</div>
		<style id="fab-preview-custom-css"><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS cannot be escaped without breaking selectors; value is wp_strip_all_tags()'d in sanitize_settings_fields() on save. ?></style>
		<div id="fab-live-preview"
		     class="fab-live-preview fab-alert-bar"
		     style="background-color:<?php echo esc_attr( $bg_color ); ?>;color:<?php echo esc_attr( $txt_color ); ?>;font-size:<?php echo esc_attr( $font_size ); ?>px;padding:<?php echo esc_attr( $padding_top ); ?>px <?php echo esc_attr( $padding_right ); ?>px <?php echo esc_attr( $padding_bottom ); ?>px <?php echo esc_attr( $padding_left ); ?>px;">
			<span class="fab-live-preview-content fab-alert-bar-content" id="fab-preview-content"><?php echo wp_kses_post( $news_title ); ?></span>
			<span class="fab-live-preview-close fab-alert-bar-close" id="fab-preview-close">
				<?php if ( ! empty( $close_icon_url ) ) : ?>
					<img src="<?php echo esc_url( $close_icon_url ); ?>" alt="close" style="width:14px;height:14px;" />
				<?php else : ?>
					<svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.6746 0.3254C19.2408-0.1085 18.5373-0.1085 18.1035 0.3254L10 8.4289 1.8965 0.3254C1.4626-0.1085 0.7592-0.1085 0.3254 0.3254-0.1085 0.7592-0.1085 1.4626 0.3254 1.8965L8.4289 10 0.3254 18.1035C-0.1085 18.5374-0.1085 19.2407 0.3254 19.6746 0.7593 20.1085 1.4627 20.1085 1.8965 19.6746L10 11.5711 18.1035 19.6746C18.5373 20.1085 19.2408 20.1085 19.6746 19.6746 20.1084 19.2407 20.1084 18.5374 19.6746 18.1036L11.571 10 19.6746 1.8965C20.1084 1.4626 20.1084 0.7592 19.6746 0.3254Z" fill="<?php echo esc_attr( $txt_color ); ?>"/></svg>
				<?php endif; ?>
			</span>
		</div>
	</div>

	<!-- Settings Form -->
	<form method="post" action="options.php" id="fab-settings-form">
		<div class="fab-settings-content">
			<?php
			/**
			 * Populates All Setting Sections and Fields
			 *
			 * @action  - FAB_Settings->do_settings_fields
			 *
			 * @since 1.0.0
			 */
			do_action( 'fab_settings_content' );
			?>
		</div>
		<?php submit_button( __( 'Save Changes', 'fast-alert-bar' ) ); ?>
	</form>
</div>
