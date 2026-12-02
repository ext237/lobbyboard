<?php
/**
 * LobbyBoard settings screen.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows and saves the settings with the Settings API.
 *
 * @since 0.1.0
 */
final class Settings_Page {

	/**
	 * Admin page slug.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const SLUG = 'lobbyboard-settings';

	/**
	 * Settings API option group.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const GROUP = 'lobbyboard_settings_group';

	/**
	 * Registers the setting, the section, and the fields.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			self::GROUP,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::get_defaults(),
				'show_in_rest'      => false,
			)
		);

		add_settings_section( 'lobbyboard_main', '', '__return_false', self::SLUG );

		$fields = array(
			'manager_roles'            => __( 'Who can manage the directory', 'lobbyboard' ),
			'phone_display'            => __( 'Phone display', 'lobbyboard' ),
			'country_code'             => __( 'Default country calling code', 'lobbyboard' ),
			'show_search'              => __( 'Search box', 'lobbyboard' ),
			'delete_data_on_uninstall' => __( 'Uninstall', 'lobbyboard' ),
		);

		foreach ( $fields as $field => $title ) {
			$args = 'country_code' === $field ? array( 'label_for' => 'lobbyboard-country-code' ) : array();
			add_settings_field( 'lobbyboard_' . $field, $title, array( self::class, 'render_' . $field ), self::SLUG, 'lobbyboard_main', $args );
		}
	}

	/**
	 * Renders the settings screen.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Renders the role checkboxes.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_manager_roles() {
		$name = Settings::OPTION . '[manager_roles][]';
		?>
		<fieldset>
			<legend class="screen-reader-text"><?php esc_html_e( 'Who can manage the directory', 'lobbyboard' ); ?></legend>
			<input type="hidden" name="<?php echo esc_attr( Settings::OPTION . '[manager_roles_submitted]' ); ?>" value="1">
			<?php foreach ( wp_roles()->get_names() as $role_name => $role_label ) : ?>
				<?php $is_locked = Capabilities::LOCKED_ROLE === $role_name; ?>
				<label style="display:block;margin-bottom:4px">
					<input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $role_name ); ?>" <?php checked( $is_locked || Capabilities::role_can_manage( $role_name ) ); ?> <?php disabled( $is_locked ); ?>>
					<?php echo esc_html( translate_user_role( $role_label ) ); ?>
				</label>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'Checked roles can add, edit, and delete companies and sections. They get no other new permissions. Administrators always have access.', 'lobbyboard' ); ?></p>
		</fieldset>
		<?php
	}

	/**
	 * Renders the phone display options.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_phone_display() {
		$current = Settings::get_all()['phone_display'];
		$options = array(
			'as_entered'     => __( 'As entered', 'lobbyboard' ),
			'north_american' => __( 'North American format, such as (361) 555-1234', 'lobbyboard' ),
		);
		?>
		<fieldset>
			<legend class="screen-reader-text"><?php esc_html_e( 'Phone display', 'lobbyboard' ); ?></legend>
			<?php foreach ( $options as $value => $label ) : ?>
				<label style="display:block;margin-bottom:4px">
					<input type="radio" name="<?php echo esc_attr( Settings::OPTION . '[phone_display]' ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php checked( $current, $value ); ?>>
					<?php echo esc_html( $label ); ?>
				</label>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'Numbers that do not have 10 digits always show as entered.', 'lobbyboard' ); ?></p>
		</fieldset>
		<?php
	}

	/**
	 * Renders the country code field.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_country_code() {
		?>
		<input type="text" id="lobbyboard-country-code" class="small-text" inputmode="numeric" pattern="[0-9]{0,4}" maxlength="4" aria-describedby="lobbyboard-country-code-description" name="<?php echo esc_attr( Settings::OPTION . '[country_code]' ); ?>" value="<?php echo esc_attr( Settings::get_all()['country_code'] ); ?>">
		<p class="description" id="lobbyboard-country-code-description"><?php esc_html_e( 'Phone links add this code to numbers that do not start with +. Use 1 for the United States and Canada. Leave empty to add no code.', 'lobbyboard' ); ?></p>
		<?php
	}

	/**
	 * Renders the search box default.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_show_search() {
		?>
		<label>
			<input type="checkbox" name="<?php echo esc_attr( Settings::OPTION . '[show_search]' ); ?>" value="1" <?php checked( Settings::get_all()['show_search'] ); ?>>
			<?php esc_html_e( 'Show the search box above the directory', 'lobbyboard' ); ?>
		</label>
		<p class="description"><?php esc_html_e( 'The shortcode attribute filter="yes" or filter="no" overrides this setting on one page.', 'lobbyboard' ); ?></p>
		<?php
	}

	/**
	 * Renders the data deletion option.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_delete_data_on_uninstall() {
		?>
		<label>
			<input type="checkbox" name="<?php echo esc_attr( Settings::OPTION . '[delete_data_on_uninstall]' ); ?>" value="1" <?php checked( Settings::get_all()['delete_data_on_uninstall'] ); ?>>
			<?php esc_html_e( 'Delete all LobbyBoard data when the plugin is deleted', 'lobbyboard' ); ?>
		</label>
		<p class="description"><?php esc_html_e( 'This deletes all companies, sections, contacts, and settings. You cannot undo it. If this box is clear, deactivating or deleting the plugin keeps all data.', 'lobbyboard' ); ?></p>
		<?php
	}
}
