<?php

/**
 * Fired during plugin activation
 *
 * @link       https://github.com/abdullahsajjad
 * @since      1.0.0
 *
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Fast_Alert_Bar
 * @subpackage Fast_Alert_Bar/includes
 * @author     Abdullah Sajjad <abdullahsajjad33@gmail.com>
 */
class FAB_Activator {

	/**
	 * Runs When Plugin is activated
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		self::set_default_options();
	}

	/**
	 * Sets Default options for the plugin
	 *
	 * @since 1.0.0
	 */
	protected static function set_default_options() {
		$fab_settings = get_option( 'fab_settings' );

		$fab_defaults = [
			'enabled'          => '1',
			'news_title'       => '',
			'background_color' => '#fb0404',
			'text_color'       => '#ffffff',
			'fab_position'     => 'after-header',
			'font_size'        => '14',
			'padding_top'      => '10',
			'padding_right'    => '40',
			'padding_bottom'   => '10',
			'padding_left'     => '40',
			'close_icon_url'   => '',
			'display_mode'     => 'site_wide',
		];

		self::fab_save_default_options( $fab_settings, $fab_defaults, 'fab_settings' );
	}

	/**
	 * Save default options in options
	 *
	 * checks for the existing options if not set then
	 * add the default value's in options table
	 *
	 * @param array  $fab_settings      db options array.
	 * @param array  $default_settings  default options array.
	 * @param string $option            option name.
	 *
	 * @since 1.0.0
	 */
	protected static function fab_save_default_options( $fab_settings, $default_settings, $option ) {
		if ( false === $fab_settings ) {
			$fab_settings = $default_settings;
		} else {
			foreach ( $default_settings as $key => $value ) {
				if ( ! isset( $fab_settings[ $key ] ) ) {
					$fab_settings[ $key ] = $value;
				}
			}
		}

		update_option( $option, $fab_settings );
	}
}
