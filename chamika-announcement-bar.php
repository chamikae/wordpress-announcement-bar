<?php
/**
 * Plugin Name: Chamika Announcement Bar
 * Description: A lightweight announcement bar with editable text and colors.
 * Version: 1.0.0
 * Author: Chamika Fernando
 * License: GPL-2.0-or-later
 * Text Domain: chamika-announcement-bar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHAMIKA_AB_VERSION', '1.0.0' );

/**
 * Default plugin settings.
 *
 * @return array
 */
function chamika_ab_defaults() {
	return array(
		'enabled'       => 1,
		'message'       => 'Welcome to our website! Contact us for more details.',
		'background'    => '#222222',
		'text_color'    => '#ffffff',
	);
}

/**
 * Add the settings page.
 */
function chamika_ab_add_settings_page() {
	add_options_page(
		__( 'Announcement Bar', 'chamika-announcement-bar' ),
		__( 'Announcement Bar', 'chamika-announcement-bar' ),
		'manage_options',
		'chamika-announcement-bar',
		'chamika_ab_render_settings_page'
	);
}
add_action( 'admin_menu', 'chamika_ab_add_settings_page' );

/**
 * Register plugin settings.
 */
function chamika_ab_register_settings() {
	register_setting(
		'chamika_ab_settings_group',
		'chamika_ab_settings',
		'chamika_ab_sanitize_settings'
	);
}
add_action( 'admin_init', 'chamika_ab_register_settings' );

/**
 * Sanitize settings before saving.
 *
 * @param array $input Submitted settings.
 * @return array
 */
function chamika_ab_sanitize_settings( $input ) {
	$defaults = chamika_ab_defaults();
	$input    = is_array( $input ) ? $input : array();

	return array(
		'enabled'    => isset( $input['enabled'] ) ? 1 : 0,
		'message'    => isset( $input['message'] ) ? sanitize_text_field( $input['message'] ) : $defaults['message'],
		'background' => isset( $input['background'] ) ? sanitize_hex_color( $input['background'] ) : $defaults['background'],
		'text_color' => isset( $input['text_color'] ) ? sanitize_hex_color( $input['text_color'] ) : $defaults['text_color'],
	);
}

/**
 * Get current settings merged with defaults.
 *
 * @return array
 */
function chamika_ab_get_settings() {
	$saved = get_option( 'chamika_ab_settings', array() );

	return wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		chamika_ab_defaults()
	);
}

/**
 * Render the settings page.
 */
function chamika_ab_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = chamika_ab_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Chamika Announcement Bar', 'chamika-announcement-bar' ); ?></h1>
		<p><?php esc_html_e( 'Configure the message and appearance of your website announcement bar.', 'chamika-announcement-bar' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'chamika_ab_settings_group' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable announcement bar', 'chamika-announcement-bar' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="chamika_ab_settings[enabled]" value="1" <?php checked( 1, (int) $settings['enabled'] ); ?>>
							<?php esc_html_e( 'Display the announcement bar on the website', 'chamika-announcement-bar' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="chamika-ab-message"><?php esc_html_e( 'Announcement text', 'chamika-announcement-bar' ); ?></label></th>
					<td>
						<input id="chamika-ab-message" class="regular-text" type="text" maxlength="200" name="chamika_ab_settings[message]" value="<?php echo esc_attr( $settings['message'] ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="chamika-ab-background"><?php esc_html_e( 'Background color', 'chamika-announcement-bar' ); ?></label></th>
					<td>
						<input id="chamika-ab-background" type="color" name="chamika_ab_settings[background]" value="<?php echo esc_attr( $settings['background'] ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="chamika-ab-text-color"><?php esc_html_e( 'Text color', 'chamika-announcement-bar' ); ?></label></th>
					<td>
						<input id="chamika-ab-text-color" type="color" name="chamika_ab_settings[text_color]" value="<?php echo esc_attr( $settings['text_color'] ); ?>">
					</td>
				</tr>
			</table>

			<?php submit_button( __( 'Save Changes', 'chamika-announcement-bar' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Display the announcement bar near the top of the site.
 */
function chamika_ab_display_bar() {
	if ( is_admin() ) {
		return;
	}

	$settings = chamika_ab_get_settings();

	if ( empty( $settings['enabled'] ) || '' === trim( $settings['message'] ) ) {
		return;
	}

	$background = sanitize_hex_color( $settings['background'] );
	$text_color = sanitize_hex_color( $settings['text_color'] );

	if ( ! $background ) {
		$background = '#222222';
	}

	if ( ! $text_color ) {
		$text_color = '#ffffff';
	}
	?>
	<div class="chamika-ab-bar" role="status">
		<?php echo esc_html( $settings['message'] ); ?>
	</div>
	<style>
		.chamika-ab-bar {
			box-sizing: border-box;
			width: 100%;
			padding: 12px 16px;
			background-color: <?php echo esc_attr( $background ); ?>;
			color: <?php echo esc_attr( $text_color ); ?>;
			text-align: center;
			font-size: 14px;
			line-height: 1.5;
		}
	</style>
	<?php
}
add_action( 'wp_body_open', 'chamika_ab_display_bar' );
