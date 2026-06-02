<?php
/**
 * Adds the Department column to the Users admin list table.
 *
 * @package UserDepartment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class User_Department_Users_List {

	const COLUMN_KEY = 'user_department';

	public static function init() {
		add_filter( 'manage_users_columns', array( __CLASS__, 'add_column' ) );
		add_filter( 'manage_users_custom_column', array( __CLASS__, 'render_cell' ), 10, 3 );
	}

	public static function add_column( $columns ) {
		$columns[ self::COLUMN_KEY ] = __( 'Department', 'user-department' );
		return $columns;
	}

	public static function render_cell( $output, $column_name, $user_id ) {
		if ( self::COLUMN_KEY !== $column_name ) {
			return $output;
		}

		$value = get_user_meta( $user_id, User_Department_Profile_Field::META_KEY, true );
		if ( ! $value ) {
			return '—';
		}

		$departments = User_Department_Profile_Field::get_departments();
		return isset( $departments[ $value ] ) ? esc_html( $departments[ $value ] ) : esc_html( $value );
	}
}
