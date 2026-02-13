<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/admin
 * @author     Abdullah Sajjad <abdullahsajjad33@gmail.com>
 */
class FAB_Admin {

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
	 * @param    string    $plugin_name    The name of this plugin.
	 * @param    string    $version        The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, FAB_PLUGIN_URL . 'admin/assets/css/fab-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts( $hook ) {
		$plugin_pages = array( 'toplevel_page_fast-alert-bar', 'alert-bar_page_fast-alert-bar-advanced' );

		wp_enqueue_script( $this->plugin_name, FAB_PLUGIN_URL . 'admin/assets/js/fab-admin.js', array( 'jquery' ), $this->version, false );

		// Enqueue media library on the plugin Design page for close icon upload.
		if ( in_array( $hook, $plugin_pages, true ) ) {
			wp_enqueue_media();
		}
	}

	/**
	 * Add Settings link to the plugin row on the Plugins screen.
	 *
	 * @param array $links Existing plugin row links.
	 * @return array Modified links.
	 * @since 1.0.0
	 */
	public function add_plugin_action_links( $links ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return $links;
		}

		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=fast-alert-bar' ) ),
			esc_html__( 'Settings', 'fast-alert-bar' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	/**
	 * Adds the Settings Page and subpages in Admin Dashboard
	 *
	 * @since 1.0.0
	 */
	public function add_admin_page() {
		add_menu_page(
			__( 'Alert Bar', 'fast-alert-bar' ),
			__( 'Alert Bar', 'fast-alert-bar' ),
			'manage_options',
			'fast-alert-bar',
			array( $this, 'settings_page_callback' ),
			'dashicons-megaphone',
			90
		);

		// Rename the auto-created first submenu to "Design".
		add_submenu_page(
			'fast-alert-bar',
			__( 'Design — Alert Bar', 'fast-alert-bar' ),
			__( 'Design', 'fast-alert-bar' ),
			'manage_options',
			'fast-alert-bar',
			array( $this, 'settings_page_callback' )
		);

		add_submenu_page(
			'fast-alert-bar',
			__( 'Advanced — Alert Bar', 'fast-alert-bar' ),
			__( 'Advanced', 'fast-alert-bar' ),
			'manage_options',
			'fast-alert-bar-advanced',
			array( $this, 'advanced_page_callback' )
		);
	}

	/**
	 * Main Settings Page Callback method
	 *
	 * @since 1.0.0
	 */
	public function settings_page_callback() {
		require_once FAB_PLUGIN_PATH . 'admin/templates/fab-admin-display.php';
	}

	/**
	 * Advanced Settings Page Callback method
	 *
	 * @since 1.0.0
	 */
	public function advanced_page_callback() {
		require_once FAB_PLUGIN_PATH . 'admin/templates/fab-advanced-display.php';
	}

	/**
	 * Adds Custom Meta boxes of the plugin
	 *
	 * @since 1.0.0
	 */
	public function add_custom_meta_box() {
		add_meta_box(
			'fab_fields',
			__( 'Alert Bar', 'fast-alert-bar' ),
			array( $this, 'fab_meta_box_callback' ),
			$this->get_supported_post_types(),
			'advanced',
			'high'
		);
	}

	/**
	 * Return names of all registered post types
	 *
	 * @access protected
	 * @return mixed|void
	 * @since 1.0.0
	 */
	protected function get_supported_post_types() {
		$args = array(
			'public' => true,
		);

		$output   = 'names';
		$operator = 'and';

		return apply_filters( 'fab_supported_post_types', get_post_types( $args, $output, $operator ) );
	}

	/**
	 * Custom metabox Callback, displays all custom meta fields
	 *
	 * Meta Fields
	 * - Feature in Alert Bar (checkbox)  => is_alert_bar
	 * - Custom title (text)              => fab_custom_title
	 * - Set Expiry Date (checkbox)       => fab_expiry
	 * - Expiry Date (Date)               => fab_expiry_date
	 * - Expiry Time (Time)               => fab_expiry_time
	 *
	 * @since 1.0.0
	 */
	public function fab_meta_box_callback( $post ) {

		wp_nonce_field( 'fab_meta_nonce', 'fab_meta_nonce' );

		$fab_settings = get_option( 'fab_settings' );

		$current_alert_bar = '';
		if ( isset( $fab_settings['post_id'] ) && ! empty( $fab_settings['post_id'] ) ) {
			$current_alert_bar = $fab_settings['post_id'];
		}

		$fab_is_expiry    = get_post_meta( $post->ID, 'fab-is-expiry', true );
		$fab_custom_title = get_post_meta( $post->ID, 'fab-custom-title', true );
		$fab_expiry       = $this->fab_date_time( $post->ID );
		?>
		<div class="fab-meta-main">
			<div class="fab-meta-control">
				<label class="fab-label" for="is-alert-bar"><?php esc_html_e( 'Feature in Alert Bar', 'fast-alert-bar' ); ?></label>
				<label class="fab-checkbox">
					<input name="is_alert_bar" id="is-alert-bar" type="checkbox" <?php checked( $current_alert_bar, $post->ID ); ?> />
					<span class="slider round"></span>
				</label>
				<small class="fab-small-description"><?php esc_html_e( 'Enable to display this post in the alert bar', 'fast-alert-bar' ); ?></small>
			</div>
			<div class="fab-meta-control">
				<label class="fab-label" for="fab-custom-title"><?php esc_html_e( 'Custom Title', 'fast-alert-bar' ); ?></label>
				<input class="fab-meta-field" name="fab_custom_title" id="fab-custom-title" type="text" value="<?php echo esc_attr( $fab_custom_title ?? '' ); ?>"/>
				<small class="fab-small-description"><?php esc_html_e( 'Add a custom title to display in the alert bar instead of the post title', 'fast-alert-bar' ); ?></small>
			</div>
			<div class="fab-meta-control">
				<label class="fab-label" for="fab-expiry"><?php esc_html_e( 'Set Expiry Date', 'fast-alert-bar' ); ?></label>
				<label class="fab-checkbox">
					<input name="fab_expiry" id="fab-expiry" type="checkbox" <?php checked( $fab_is_expiry, 'on' ); ?>/>
					<span class="slider round"></span>
				</label>
				<small class="fab-small-description"><?php esc_html_e( 'Enable to add an expiry date', 'fast-alert-bar' ); ?></small>
			</div>
			<div class="fab-meta-control <?php echo 'on' !== $fab_is_expiry ? 'fab-hide' : ''; ?>">
				<label class="fab-label" for="fab-expiry-date"><?php esc_html_e( 'Expiry Date & Time', 'fast-alert-bar' ); ?></label>
				<input class="fab-meta-field" name="fab_expiry_date" id="fab-expiry-date" type="date" value="<?php echo esc_attr( $fab_expiry['expiry_date'] ?? '' ); ?>"/>
				<input class="fab-meta-field" name="fab_expiry_time" id="fab-expiry-time" type="time" value="<?php echo esc_attr( $fab_expiry['expiry_time'] ?? '' ); ?>"/>
				<small class="fab-small-description"><?php esc_html_e( 'Set Expiry Date & Time', 'fast-alert-bar' ); ?></small>
			</div>
		</div>
		<?php
	}

	/**
	 * Save Meta Fields data on post save
	 *
	 * Meta Keys
	 * - fab-custom-title
	 * - fab-is-expiry
	 * - fab-expiry-date-time
	 *
	 * @param int $post_id Post ID.
	 *
	 * @since 1.0.0
	 */
	public function save_meta_data( $post_id ) {

		// Return if we're doing an auto save.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Nonce Verification.
		if ( ! isset( $_POST['fab_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fab_meta_nonce'] ) ), 'fab_meta_nonce' ) ) {
			return;
		}

		$is_alert_bar = isset( $_POST['is_alert_bar'] ) ? sanitize_text_field( wp_unslash( $_POST['is_alert_bar'] ) ) : '';

		if ( 'on' !== $is_alert_bar ) {
			// Remove this post from the alert bar.
			$fab_settings = get_option( 'fab_settings' );
			unset( $fab_settings['post_id'] );
			update_option( 'fab_settings', $fab_settings );
			return;
		}

		$fab_custom_title     = isset( $_POST['fab_custom_title'] ) ? sanitize_text_field( wp_unslash( $_POST['fab_custom_title'] ) ) : '';
		$fab_expiry           = isset( $_POST['fab_expiry'] ) ? sanitize_text_field( wp_unslash( $_POST['fab_expiry'] ) ) : '';
		$fab_expiry_date_time = ( isset( $_POST['fab_expiry_date'] ) ? sanitize_text_field( wp_unslash( $_POST['fab_expiry_date'] ) ) : '' ) .
		                        ' ' .
		                        ( isset( $_POST['fab_expiry_time'] ) ? sanitize_text_field( wp_unslash( $_POST['fab_expiry_time'] ) ) : '' );

		// Set this post as the alert bar post.
		$fab_settings            = get_option( 'fab_settings' );
		$fab_settings['post_id'] = $post_id;
		update_option( 'fab_settings', $fab_settings );

		update_post_meta( $post_id, 'fab-custom-title', $fab_custom_title );
		update_post_meta( $post_id, 'fab-is-expiry', $fab_expiry );
		update_post_meta( $post_id, 'fab-expiry-date-time', strtotime( $fab_expiry_date_time ) );
	}

	/**
	 * Returns Alert Bar Expiry Date and time
	 *
	 * Gets UNIX timestamp from post meta and returns
	 * the expiry date-time in an associative array
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public function fab_date_time( $post_id ): array {
		$expiry_date_time = get_post_meta( $post_id, 'fab-expiry-date-time', true );
		$expiry           = array();
		if ( '' !== $expiry_date_time ) {
			$expiry = explode( ' ', gmdate( 'Y-m-d H:i', $expiry_date_time ) );
			$expiry = array_combine( array( 'expiry_date', 'expiry_time' ), $expiry );
		}

		if ( ! empty( $expiry ) ) {
			return $expiry;
		}

		return array();
	}
}
