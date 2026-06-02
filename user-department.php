<?php
/**
 * Plugin Name:       User Department
 * Description:       Adds a Department field to WordPress user profiles and exposes it in the Users list table.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            sofi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       user-department
 *
 * @package UserDepartment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'USER_DEPARTMENT_VERSION', '0.1.0' );
define( 'USER_DEPARTMENT_FILE', __FILE__ );
define( 'USER_DEPARTMENT_PATH', plugin_dir_path( __FILE__ ) );

require_once USER_DEPARTMENT_PATH . 'includes/class-settings.php';
require_once USER_DEPARTMENT_PATH . 'includes/class-profile-field.php';
require_once USER_DEPARTMENT_PATH . 'includes/class-users-list.php';

function user_department_bootstrap() {
	User_Department_Settings::init();
	User_Department_Profile_Field::init();
	User_Department_Users_List::init();
}
add_action( 'plugins_loaded', 'user_department_bootstrap' );
