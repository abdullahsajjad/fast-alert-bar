<?php
/**
 * Main Admin Settings Class.
 *
 * This file is used to define admin settings using settings API.
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/admin/includes
 */

// If this file is called directly, abort.
defined( 'ABSPATH' ) || die();

/**
 * Main Admin Settings Class
 *
 * This Class is used to define admin settings
 *
 * @since 1.0.0
 */
class FAB_Settings {

	/**
	 * Holds all saved settings options
	 *
	 * @var array $fab_settings
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $fab_settings;

	/**
	 * Class Constructor
	 */
	public function __construct() {
		$this->fab_settings = get_option( 'fab_settings' );
	}

	/**
	 * Displays settings fields
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function do_settings_fields() {
		settings_fields( 'fab_settings' );
		do_settings_sections( 'fab_settings' );
	}

	/**
	 * Registers plugin settings using WP Settings API
	 *
	 * @since 1.0.0
	 */
	public function fab_register_settings() {
		register_setting( 'fab_settings', 'fab_settings', array(
			'sanitize_callback' => array( $this, 'sanitize_settings_fields' ),
		) );

		add_settings_section(
			'fab_settings_section',
			__( 'General Settings', 'fast-alert-bar' ),
			array( $this, 'fab_settings_section_callback' ),
			'fab_settings'
		);

		add_settings_field(
			'fab_enabled',
			__( 'Enable Alert Bar', 'fast-alert-bar' ),
			array( $this, 'fab_enabled_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_title',
			__( 'Alert Content', 'fast-alert-bar' ),
			array( $this, 'fab_title_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_background_colour',
			__( 'Background Color', 'fast-alert-bar' ),
			array( $this, 'fab_bg_color_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_text_colour',
			__( 'Text Color', 'fast-alert-bar' ),
			array( $this, 'fab_text_color_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_font_size',
			__( 'Font Size', 'fast-alert-bar' ),
			array( $this, 'fab_font_size_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_padding',
			__( 'Padding', 'fast-alert-bar' ),
			array( $this, 'fab_padding_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_close_icon',
			__( 'Close Icon', 'fast-alert-bar' ),
			array( $this, 'fab_close_icon_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_position',
			__( 'Bar Position', 'fast-alert-bar' ),
			array( $this, 'fab_selected_position_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_display_mode',
			__( 'Display On', 'fast-alert-bar' ),
			array( $this, 'fab_display_mode_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_selected_pages',
			'',
			array( $this, 'fab_selected_pages_callback' ),
			'fab_settings',
			'fab_settings_section'
		);

		add_settings_field(
			'fab_custom_css',
			__( 'Custom CSS', 'fast-alert-bar' ),
			array( $this, 'fab_custom_css_callback' ),
			'fab_settings',
			'fab_settings_section'
		);
	}

	/**
	 * Registers advanced settings (separate settings group for the Advanced subpage)
	 *
	 * @since 1.0.0
	 */
	public function fab_register_advanced_settings() {
		register_setting( 'fab_advanced_settings', 'fab_settings', array(
			'sanitize_callback' => array( $this, 'sanitize_settings_fields' ),
		) );
	}

	/**
	 * Main Settings Section Callback
	 *
	 * @since 1.0.0
	 */
	public function fab_settings_section_callback() {
	}

	/**
	 * Settings Field - Enable Alert Bar callback
	 *
	 * @since 1.0.0
	 */
	public function fab_enabled_callback() {
		$value = isset( $this->fab_settings['enabled'] ) && $this->fab_settings['enabled'] ? '1' : '';
		?>
		<label class="fab-checkbox">
			<input name="fab_settings[enabled]" id="fab_enabled" type="checkbox" value="1" <?php checked( $value, '1' ); ?> />
			<span class="slider round"></span>
		</label>
		<small class="fab-field-description"><?php esc_html_e( 'Turn the alert bar on or off. When disabled, the bar will not appear on your site.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - title callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_title_callback() {
		$content = $this->fab_settings['news_title'] ?? '';
		wp_editor( $content, 'fab_news_title', array(
			'textarea_name' => 'fab_settings[news_title]',
			'textarea_rows' => 5,
			'media_buttons' => false,
			'teeny'         => true,
			'quicktags'     => true,
			'tinymce'       => array(
				'toolbar1' => 'bold,italic,underline,link,unlink,forecolor',
				'toolbar2' => '',
			),
		) );
		?>
		<small class="fab-field-description"><?php esc_html_e( 'Enter the alert bar content. Supports bold, italic, links, and text color.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Background Color Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_bg_color_callback() {
		$value = esc_attr( $this->fab_settings['background_color'] ?? '#ff0000' );
		?>
		<div class="fab-color-field">
			<input class="fab-color-swatch" id="fab_background_color_picker" type="color" value="<?php echo esc_attr( $value ); ?>" />
			<input class="fab-color-text" name="fab_settings[background_color]" id="fab_background_color" type="text"
			       value="<?php echo esc_attr( $value ); ?>" maxlength="7" placeholder="#000000" />
		</div>
		<?php
	}

	/**
	 * Settings Field - Text Color Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_text_color_callback() {
		$value = esc_attr( $this->fab_settings['text_color'] ?? '#ffffff' );
		?>
		<div class="fab-color-field">
			<input class="fab-color-swatch" id="fab_text_color_picker" type="color" value="<?php echo esc_attr( $value ); ?>" />
			<input class="fab-color-text" name="fab_settings[text_color]" id="fab_text_color" type="text"
			       value="<?php echo esc_attr( $value ); ?>" maxlength="7" placeholder="#000000" />
		</div>
		<?php
	}

	/**
	 * Settings Field - Font Size Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_font_size_callback() {
		$value = $this->fab_settings['font_size'] ?? '14';
		?>
		<div class="fab-range-field">
			<input class="fab-settings-field" name="fab_settings[font_size]" id="fab_font_size" type="range"
			       min="10" max="32" step="1" value="<?php echo esc_attr( $value ); ?>" />
			<span id="fab-font-size-value" class="fab-range-value"><?php echo esc_html( $value ); ?>px</span>
		</div>
		<small class="fab-field-description"><?php esc_html_e( 'Set the font size of the alert bar text (10px - 32px).', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Padding Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_padding_callback() {
		$top    = esc_attr( $this->fab_settings['padding_top'] ?? '10' );
		$right  = esc_attr( $this->fab_settings['padding_right'] ?? '40' );
		$bottom = esc_attr( $this->fab_settings['padding_bottom'] ?? '10' );
		$left   = esc_attr( $this->fab_settings['padding_left'] ?? '40' );
		?>
		<div class="fab-padding-field">
			<div class="fab-padding-inputs">
				<div class="fab-padding-input-group">
					<label for="fab_padding_top"><?php esc_html_e( 'Top', 'fast-alert-bar' ); ?></label>
					<input type="number" name="fab_settings[padding_top]" id="fab_padding_top" class="fab-padding-input" value="<?php echo esc_attr( $top ); ?>" min="0" max="100" />
				</div>
				<div class="fab-padding-input-group">
					<label for="fab_padding_right"><?php esc_html_e( 'Right', 'fast-alert-bar' ); ?></label>
					<input type="number" name="fab_settings[padding_right]" id="fab_padding_right" class="fab-padding-input" value="<?php echo esc_attr( $right ); ?>" min="0" max="200" />
				</div>
				<div class="fab-padding-input-group">
					<label for="fab_padding_bottom"><?php esc_html_e( 'Bottom', 'fast-alert-bar' ); ?></label>
					<input type="number" name="fab_settings[padding_bottom]" id="fab_padding_bottom" class="fab-padding-input" value="<?php echo esc_attr( $bottom ); ?>" min="0" max="100" />
				</div>
				<div class="fab-padding-input-group">
					<label for="fab_padding_left"><?php esc_html_e( 'Left', 'fast-alert-bar' ); ?></label>
					<input type="number" name="fab_settings[padding_left]" id="fab_padding_left" class="fab-padding-input" value="<?php echo esc_attr( $left ); ?>" min="0" max="200" />
				</div>
				<button type="button" id="fab-padding-link" class="fab-padding-link-btn" title="<?php esc_attr_e( 'Link values', 'fast-alert-bar' ); ?>">
					<span class="dashicons dashicons-admin-links"></span>
				</button>
			</div>
			<small class="fab-field-description"><?php esc_html_e( 'Set padding in pixels. Click the link icon to sync all values.', 'fast-alert-bar' ); ?></small>
		</div>
		<?php
	}

	/**
	 * Settings Field - Close Icon Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_close_icon_callback() {
		$icon_url     = $this->fab_settings['close_icon_url'] ?? '';
		$default_icon = FAB_PLUGIN_URL . 'admin/assets/img/close-default.svg';
		$preview_url  = ! empty( $icon_url ) ? $icon_url : $default_icon;
		?>
		<div class="fab-close-icon-field" data-default="<?php echo esc_url( $default_icon ); ?>">
			<div class="fab-close-icon-preview">
				<img id="fab-close-icon-img" src="<?php echo esc_url( $preview_url ); ?>" alt="close icon" style="width:16px;height:16px;" />
			</div>
			<input type="hidden" name="fab_settings[close_icon_url]" id="fab_close_icon_url" value="<?php echo esc_attr( $icon_url ); ?>" />
			<button type="button" class="button" id="fab-upload-close-icon"><?php esc_html_e( 'Change Icon', 'fast-alert-bar' ); ?></button>
			<?php if ( ! empty( $icon_url ) ) : ?>
				<button type="button" class="button" id="fab-reset-close-icon"><?php esc_html_e( 'Reset to Default', 'fast-alert-bar' ); ?></button>
			<?php else : ?>
				<button type="button" class="button" id="fab-reset-close-icon" style="display:none;"><?php esc_html_e( 'Reset to Default', 'fast-alert-bar' ); ?></button>
			<?php endif; ?>
		</div>
		<small class="fab-field-description"><?php esc_html_e( 'Upload a custom close icon (SVG or PNG recommended, 20x20px). Leave empty for the default icon.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Alert Bar Position Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_selected_position_callback() {
		$value = $this->fab_settings['fab_position'] ?? 'after-header';
		?>
		<div class="fab-fancy-select" data-value="<?php echo esc_attr( $value ); ?>">
			<button type="button" class="fab-fancy-select-trigger" aria-haspopup="listbox">
				<span class="fab-fancy-select-icon">
					<span class="dashicons dashicons-arrow-down-alt"></span>
				</span>
				<span class="fab-fancy-select-label"><?php echo 'before-header' === $value ? esc_html__( 'Before Header', 'fast-alert-bar' ) : esc_html__( 'After Header', 'fast-alert-bar' ); ?></span>
				<span class="fab-fancy-select-arrow">
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</span>
			</button>
			<ul class="fab-fancy-select-options" role="listbox">
				<li class="fab-fancy-select-option<?php echo 'after-header' === $value ? ' selected' : ''; ?>" data-value="after-header" role="option">
					<span class="dashicons dashicons-arrow-down-alt"></span>
					<?php esc_html_e( 'After Header', 'fast-alert-bar' ); ?>
				</li>
				<li class="fab-fancy-select-option<?php echo 'before-header' === $value ? ' selected' : ''; ?>" data-value="before-header" role="option">
					<span class="dashicons dashicons-arrow-up-alt"></span>
					<?php esc_html_e( 'Before Header', 'fast-alert-bar' ); ?>
				</li>
			</ul>
			<input type="hidden" name="fab_settings[fab_position]" id="fab-position-select" value="<?php echo esc_attr( $value ); ?>" />
		</div>
		<small class="fab-field-description"><?php esc_html_e( 'Select where the alert bar appears relative to the header.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Display Mode Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_display_mode_callback() {
		$value = $this->fab_settings['display_mode'] ?? 'site_wide';

		$options = array(
			'site_wide'      => array(
				'label' => __( 'Site Wide (All Pages)', 'fast-alert-bar' ),
				'icon'  => 'dashicons-admin-site-alt3',
			),
			'specific_pages' => array(
				'label' => __( 'Specific Pages Only', 'fast-alert-bar' ),
				'icon'  => 'dashicons-admin-page',
			),
			'homepage_only'  => array(
				'label' => __( 'Homepage Only', 'fast-alert-bar' ),
				'icon'  => 'dashicons-admin-home',
			),
		);

		$current_label = $options[ $value ]['label'] ?? $options['site_wide']['label'];
		$current_icon  = $options[ $value ]['icon'] ?? $options['site_wide']['icon'];
		?>
		<div class="fab-fancy-select" data-value="<?php echo esc_attr( $value ); ?>">
			<button type="button" class="fab-fancy-select-trigger" aria-haspopup="listbox">
				<span class="fab-fancy-select-icon">
					<span class="dashicons <?php echo esc_attr( $current_icon ); ?>"></span>
				</span>
				<span class="fab-fancy-select-label"><?php echo esc_html( $current_label ); ?></span>
				<span class="fab-fancy-select-arrow">
					<span class="dashicons dashicons-arrow-down-alt2"></span>
				</span>
			</button>
			<ul class="fab-fancy-select-options" role="listbox">
				<?php foreach ( $options as $opt_value => $opt ) : ?>
				<li class="fab-fancy-select-option<?php echo $value === $opt_value ? ' selected' : ''; ?>" data-value="<?php echo esc_attr( $opt_value ); ?>" data-icon="<?php echo esc_attr( $opt['icon'] ); ?>" role="option">
					<span class="dashicons <?php echo esc_attr( $opt['icon'] ); ?>"></span>
					<?php echo esc_html( $opt['label'] ); ?>
				</li>
				<?php endforeach; ?>
			</ul>
			<input type="hidden" name="fab_settings[display_mode]" id="fab-display-mode-select" value="<?php echo esc_attr( $value ); ?>" />
		</div>
		<small class="fab-field-description"><?php esc_html_e( 'Choose where to display the alert bar.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Selected Pages Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_selected_pages_callback() {
		$selected_pages = isset( $this->fab_settings['selected_pages'] ) && is_array( $this->fab_settings['selected_pages'] )
			? $this->fab_settings['selected_pages']
			: array();
		$display_mode   = $this->fab_settings['display_mode'] ?? 'site_wide';
		$hidden_class   = ( 'specific_pages' !== $display_mode ) ? ' fab-hide' : '';

		$pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title', 'sort_order' => 'ASC' ) );
		$posts = get_posts( array( 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
		?>
		<div id="fab-pages-selector-wrap" class="<?php echo esc_attr( $hidden_class ); ?>">
			<div class="fab-pages-selector">
				<div class="fab-pages-search-wrap">
					<input type="text" id="fab-pages-search" class="fab-settings-field" placeholder="<?php esc_attr_e( 'Search pages and posts...', 'fast-alert-bar' ); ?>" />
				</div>
				<div class="fab-pages-list" id="fab-pages-list">
					<?php if ( ! empty( $pages ) ) : ?>
						<p class="fab-pages-group-title"><strong><?php esc_html_e( 'Pages', 'fast-alert-bar' ); ?></strong></p>
						<?php foreach ( $pages as $page ) :
							$checked = in_array( (string) $page->ID, $selected_pages, true ) ? 'checked' : '';
							?>
							<label class="fab-page-item" data-title="<?php echo esc_attr( strtolower( $page->post_title ) ); ?>">
								<input type="checkbox" name="fab_settings[selected_pages][]" value="<?php echo esc_attr( $page->ID ); ?>" <?php echo esc_attr( $checked ); ?> />
								<?php echo esc_html( $page->post_title ); ?>
							</label>
						<?php endforeach; ?>
					<?php endif; ?>

					<?php if ( ! empty( $posts ) ) : ?>
						<p class="fab-pages-group-title"><strong><?php esc_html_e( 'Posts', 'fast-alert-bar' ); ?></strong></p>
						<?php foreach ( $posts as $post ) :
							$checked = in_array( (string) $post->ID, $selected_pages, true ) ? 'checked' : '';
							?>
							<label class="fab-page-item" data-title="<?php echo esc_attr( strtolower( $post->post_title ) ); ?>">
								<input type="checkbox" name="fab_settings[selected_pages][]" value="<?php echo esc_attr( $post->ID ); ?>" <?php echo esc_attr( $checked ); ?> />
								<?php echo esc_html( $post->post_title ); ?>
							</label>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
				<div class="fab-pages-actions">
					<a href="#" id="fab-select-all"><?php esc_html_e( 'Select All', 'fast-alert-bar' ); ?></a>
					<span> | </span>
					<a href="#" id="fab-deselect-all"><?php esc_html_e( 'Deselect All', 'fast-alert-bar' ); ?></a>
				</div>
			</div>
			<small class="fab-field-description"><?php esc_html_e( 'Select the pages and posts where the alert bar should appear.', 'fast-alert-bar' ); ?></small>
		</div>
		<?php
	}

	/**
	 * Settings Field - Custom CSS Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_custom_css_callback() {
		$value = $this->fab_settings['custom_css'] ?? '';
		?>
		<textarea name="fab_settings[custom_css]" id="fab_custom_css" class="fab-custom-css-editor" rows="8" spellcheck="false" placeholder="<?php esc_attr_e( '/* e.g. */', 'fast-alert-bar' ); ?>
.fab-alert-bar { border-bottom: 2px solid #000; }
.fab-alert-bar a { text-decoration: underline; }"><?php echo esc_textarea( $value ); ?></textarea>
		<small class="fab-field-description"><?php esc_html_e( 'Add custom CSS to style the alert bar. The bar uses the class .fab-alert-bar and the close button uses .fab-alert-bar-close.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Settings Field - Remove Plugin Data Callback method
	 *
	 * @since 1.0.0
	 */
	public function fab_remove_data_callback() {
		?>
		<label class="fab-checkbox">
			<input name="fab_settings[remove_data]" id="remove-data" type="checkbox" <?php checked( isset( $this->fab_settings['remove_data'] ) ); ?> />
			<span class="slider round"></span>
		</label>
		<small class="fab-field-inline-description"><?php esc_html_e( 'Enable to delete plugin data on Uninstall.', 'fast-alert-bar' ); ?></small>
		<?php
	}

	/**
	 * Sanitize Settings Fields Before Saving Data
	 *
	 * @param array $options Settings options.
	 * @return array
	 * @since 1.0.0
	 */
	public function sanitize_settings_fields( array $options ): array {
		// Checkbox: when unchecked it is not in $_POST, so set explicitly.
		$options['enabled'] = isset( $options['enabled'] ) && $options['enabled'] ? '1' : '';

		foreach ( $options as $key => $value ) {
			if ( 'enabled' === $key ) {
				continue; // Already set above.
			}
			if ( 'selected_pages' === $key && is_array( $value ) ) {
				$options[ $key ] = array_map( 'sanitize_text_field', $value );
			} elseif ( 'news_title' === $key ) {
				$options[ $key ] = wp_kses_post( $value );
			} elseif ( 'close_icon_url' === $key ) {
				$options[ $key ] = esc_url_raw( $value );
			} elseif ( in_array( $key, array( 'font_size', 'padding_top', 'padding_right', 'padding_bottom', 'padding_left' ), true ) ) {
				$options[ $key ] = absint( $value );
			} elseif ( 'custom_css' === $key ) {
				$options[ $key ] = wp_strip_all_tags( $value );
			} else {
				$options[ $key ] = sanitize_text_field( $value );
			}
		}

		return $options;
	}
}
