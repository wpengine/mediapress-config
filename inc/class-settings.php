<?php

declare( strict_types = 1 );

namespace MediaPress_Config;

/**
 * Registers the plugin's settings page under the Settings menu.
 */
class Settings {

	public const PAGE_SLUG       = 'mediapress-config';
	public const OPTION_GROUP    = 'mediapress_config';
	public const HOMEPAGE_OPTION = 'mediapress_config_homepage_slug';

	/**
	 * Settings constructor.
	 */
	public function __construct() {
		add_filter( 'block_editor_settings_all', [ $this, 'disable_content_only_mode_user_roles' ] );
	}

	/**
	 * Adds the settings submenu under the Settings menu.
	 *
	 * @return void
	 */
	public function register_menu(): void {}

	/**
	 * Registers the settings and fields.
	 *
	 * @return void
	 */
	public function register_settings(): void {}

	/**
	 * Renders the settings page.
	 *
	 * @return void
	 */
	public function render_page(): void {}

	/**
	 * Disabled Content Only editing mode for certain user roles.
	 *
	 * @param array<mixed> $settings The block editor settings.
	 *
	 * @return array<mixed> The updated settings.
	 */
	public function disable_content_only_mode_user_roles( array $settings ): array {
		/**
		 * The user roles to disable contentOnly mode.
		 *
		 * @param array $roles Array of user roles to disable contentOnly mode for.
		 */
		$user_roles_to_disable = apply_filters( 'mediapress_config_content_only_user_roles', [ 'administrator' ] );

		if ( ! empty( $user_roles_to_disable ) ) {

			$should_disable_content_only = $this->is_user_role_included( $user_roles_to_disable );

			/**
			 * Filter whether to disable contentOnly mode for users.
			 *
			 * @param bool $disabled Whether to disable contentOnly mode.
			 */
			$disabled = apply_filters( 'mediapress_config_disable_content_only_mode', $should_disable_content_only );

			$settings['disableContentOnlyForUnsyncedPatterns'] = $disabled;

		}

		return $settings;
	}

	/**
	 * Check if a user role is present in an array.
	 *
	 * @param array<string> $roles Defined roles to check against.
	 *
	 * @return bool
	 */
	public function is_user_role_included( array $roles ): bool {
		$current_user = wp_get_current_user();

		if ( 0 === $current_user || empty( $current_user->roles ) ) {
			return false;
		}

		foreach ( $current_user->roles as $user_role ) {
			return in_array( $user_role, $roles, true );
		}

		return false;
	}
}
