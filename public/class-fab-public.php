<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/public
 * @author     Abdullah Sajjad <abdullahsajjad33@gmail.com>
 */
class FAB_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name    The name of the plugin.
	 * @param    string    $version        The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Display Alert Bar as direct HTML output.
	 *
	 * Hooked into wp_body_open so the bar is output directly in the page
	 * markup. Works reliably with both classic and block/Gutenberg themes.
	 *
	 * @since 1.0.0
	 */
	public function display_alert_bar() {
		$fab_settings = get_option( 'fab_settings' );

		if ( empty( $fab_settings ) || ! is_array( $fab_settings ) ) {
			return;
		}

		// Respect Enable/Disable setting (default to enabled when not set, for backward compatibility).
		if ( isset( $fab_settings['enabled'] ) && '1' !== $fab_settings['enabled'] ) {
			return;
		}

		// The bar needs at least WYSIWYG content (news_title) to display.
		$news_title = $fab_settings['news_title'] ?? '';
		if ( empty( trim( wp_strip_all_tags( $news_title ) ) ) ) {
			return;
		}

		// If a post is linked, check its expiry.
		$has_post = ! empty( $fab_settings['post_id'] );
		if ( $has_post && true === $this->check_alert_bar_expiry( $fab_settings['post_id'] ) ) {
			return;
		}

		// Check display mode visibility.
		if ( ! $this->should_display( $fab_settings ) ) {
			return;
		}

		// Build optional post link.
		$post_link_html = '';
		if ( $has_post ) {
			$title = get_post_meta( $fab_settings['post_id'], 'fab-custom-title', true );
			if ( '' === $title || false === $title ) {
				$title = get_the_title( $fab_settings['post_id'] );
			}
			$permalink      = esc_url( get_the_permalink( $fab_settings['post_id'] ) );
			$txt_color_attr = esc_attr( $fab_settings['text_color'] ?? '#ffffff' );
			$post_link_html = '&nbsp;<a style="color:' . $txt_color_attr . ';" href="' . $permalink . '">' . esc_html( $title ) . '</a>';
		}

		$bg_color       = esc_attr( $fab_settings['background_color'] ?? '#ff0000' );
		$txt_color      = esc_attr( $fab_settings['text_color'] ?? '#ffffff' );
		$fab_position   = $fab_settings['fab_position'] ?? 'after-header';
		$font_size      = absint( $fab_settings['font_size'] ?? 14 );
		$padding_top    = absint( $fab_settings['padding_top'] ?? 10 );
		$padding_right  = absint( $fab_settings['padding_right'] ?? 40 );
		$padding_bottom = absint( $fab_settings['padding_bottom'] ?? 10 );
		$padding_left   = absint( $fab_settings['padding_left'] ?? 40 );
		$close_icon_url = $fab_settings['close_icon_url'] ?? '';

		// Build the close icon: custom upload or inline SVG default.
		if ( ! empty( $close_icon_url ) ) {
			$close_icon = '<img src="' . esc_url( $close_icon_url ) . '" alt="close" style="width:14px;height:14px;display:block;" />';
		} else {
			$close_icon = '<svg width="14" height="14" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.6746 0.3254C19.2408-0.1085 18.5373-0.1085 18.1035 0.3254L10 8.4289 1.8965 0.3254C1.4626-0.1085 0.7592-0.1085 0.3254 0.3254-0.1085 0.7592-0.1085 1.4626 0.3254 1.8965L8.4289 10 0.3254 18.1035C-0.1085 18.5374-0.1085 19.2407 0.3254 19.6746 0.7593 20.1085 1.4627 20.1085 1.8965 19.6746L10 11.5711 18.1035 19.6746C18.5373 20.1085 19.2408 20.1085 19.6746 19.6746 20.1084 19.2407 20.1084 18.5374 19.6746 18.1036L11.571 10 19.6746 1.8965C20.1084 1.4626 20.1084 0.7592 19.6746 0.3254Z" fill="' . esc_attr( $txt_color ) . '"/></svg>';
		}

		// Mark the bar with a data attribute for position so the script can move it if needed.
		?>
		<div id="fab-alert-bar"
		     class="fab-alert-bar"
		     data-fab-position="<?php echo esc_attr( $fab_position ); ?>"
		     style="background-color:<?php echo esc_attr( $bg_color ); ?>;color:<?php echo esc_attr( $txt_color ); ?>;font-size:<?php echo esc_attr( $font_size ); ?>px;display:flex;align-items:center;justify-content:center;text-align:center;position:relative;z-index:9999;padding:<?php echo esc_attr( $padding_top ); ?>px <?php echo esc_attr( $padding_right ); ?>px <?php echo esc_attr( $padding_bottom ); ?>px <?php echo esc_attr( $padding_left ); ?>px;">
			<span class="fab-alert-bar-content"><?php echo wp_kses_post( $news_title ); ?><?php echo wp_kses_post( $post_link_html ); ?></span>
			<button type="button" class="fab-alert-bar-close" aria-label="<?php esc_attr_e( 'Dismiss alert', 'fast-alert-bar' ); ?>" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:4px;opacity:0.85;line-height:0;display:flex;align-items:center;justify-content:center;"><?php echo wp_kses( $close_icon, array( 'svg' => array( 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true, 'xmlns' => true ), 'path' => array( 'd' => true, 'fill' => true ), 'img' => array( 'src' => true, 'alt' => true, 'style' => true ) ) ); ?></button>
		</div>
		<?php
		// Output custom CSS if provided.
		$custom_css = $fab_settings['custom_css'] ?? '';
		if ( ! empty( trim( $custom_css ) ) ) :
		?>
		<style id="fab-alert-bar-custom-css"><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS cannot be escaped without breaking selectors; value is wp_strip_all_tags()'d in sanitize_settings_fields() on save. ?></style>
		<?php endif; ?>
		<script type="text/javascript">
			(function(){
				var closeBtn = document.querySelector('.fab-alert-bar-close');
				if ( closeBtn ) {
					closeBtn.addEventListener('click', function() {
						var bar = document.getElementById('fab-alert-bar');
						if ( bar ) {
							bar.style.transition = 'opacity 0.3s, max-height 0.3s';
							bar.style.opacity = '0';
							bar.style.maxHeight = '0';
							bar.style.overflow = 'hidden';
							bar.style.padding = '0';
							bar.style.minHeight = '0';
							setTimeout(function(){ bar.remove(); }, 350);
						}
					});
				}
			})();
		</script>
		<?php
	}

	/**
	 * Output repositioning script in footer.
	 *
	 * @since 1.0.0
	 */
	public function display_alert_bar_script() {
		$fab_settings = get_option( 'fab_settings' );

		if ( ! isset( $fab_settings['post_id'] ) ) {
			return;
		}

		$fab_position = $fab_settings['fab_position'] ?? 'after-header';

		// Only need JS repositioning for "after-header" placement.
		if ( 'after-header' !== $fab_position ) {
			return;
		}
		?>
		<script type="text/javascript">
			document.addEventListener('DOMContentLoaded', function() {
				var bar = document.getElementById('fab-alert-bar');
				if ( ! bar ) return;

				var header = document.querySelector('.site-header')
					|| document.querySelector('#site-header')
					|| document.querySelector('#masthead')
					|| document.querySelector('header.wp-block-template-part')
					|| document.querySelector('.wp-block-template-part header')
					|| document.querySelector('header');

				if ( ! header ) return;

				header.parentNode.insertBefore( bar, header.nextSibling );
			});
		</script>
		<?php
	}

	/**
	 * Determines whether the alert bar should display
	 * on the current page based on display mode settings.
	 *
	 * @param array $fab_settings The plugin settings.
	 * @return bool
	 * @since 1.0.0
	 */
	protected function should_display( array $fab_settings ): bool {
		$display_mode = $fab_settings['display_mode'] ?? 'site_wide';

		switch ( $display_mode ) {
			case 'site_wide':
				return true;

			case 'homepage_only':
				return is_front_page() || is_home();

			case 'specific_pages':
				$selected_pages = isset( $fab_settings['selected_pages'] ) && is_array( $fab_settings['selected_pages'] )
					? $fab_settings['selected_pages']
					: array();

				if ( empty( $selected_pages ) ) {
					return false;
				}

				$current_id = get_queried_object_id();
				return in_array( (string) $current_id, $selected_pages, true );

			default:
				return true;
		}
	}

	/**
	 * Checks the alert bar expiry and unsets
	 * the alert from options
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 * @since 1.0.0
	 */
	protected function check_alert_bar_expiry( $post_id ): bool {
		$is_expiry = get_post_meta( $post_id, 'fab-is-expiry', true );
		if ( empty( $is_expiry ) ) {
			return false;
		}

		$expiry_date_time = get_post_meta( $post_id, 'fab-expiry-date-time', true );
		$current_time     = strtotime( current_time( 'mysql' ) );

		if ( $current_time < $expiry_date_time ) {
			return false;
		}

		// Unset alert bar post.
		$fab_settings = get_option( 'fab_settings' );
		unset( $fab_settings['post_id'] );
		update_option( 'fab_settings', $fab_settings );

		return true;
	}
}
