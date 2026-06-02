<?php
/**
 * Fires when the plugin is deleted from the Plugins screen.
 *
 * Removes the department-list option so the plugin leaves no admin
 * settings behind. User meta is intentionally preserved — if the
 * plugin is reinstalled later, existing assignments should still
 * line up with the rebuilt department list.
 *
 * @package UserDepartment
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'user_department_list' );
