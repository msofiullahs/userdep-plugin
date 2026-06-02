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

	const FILTER_PARAM = 'filter_user_department';

	public static function init() {
		add_filter( 'manage_users_columns', array( __CLASS__, 'add_column' ) );
		add_filter( 'manage_users_custom_column', array( __CLASS__, 'render_cell' ), 10, 3 );
		add_action( 'restrict_manage_users', array( __CLASS__, 'render_filter' ) );
		add_action( 'pre_get_users', array( __CLASS__, 'apply_filter' ) );
	}

	public static function render_filter() {
		if ( ! current_user_can( 'list_users' ) ) {
			return;
		}

		$selected    = isset( $_GET[ self::FILTER_PARAM ] ) ? sanitize_key( wp_unslash( $_GET[ self::FILTER_PARAM ] ) ) : '';
		$departments = User_Department_Profile_Field::get_departments();
		?>
		<label class="screen-reader-text" for="<?php echo esc_attr( self::FILTER_PARAM ); ?>">
			<?php esc_html_e( 'Filter by department', 'user-department' ); ?>
		</label>
		<select name="<?php echo esc_attr( self::FILTER_PARAM ); ?>" id="<?php echo esc_attr( self::FILTER_PARAM ); ?>" style="float:none;margin:0 6px;">
			<option value=""><?php esc_html_e( 'All departments', 'user-department' ); ?></option>
			<?php foreach ( $departments as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $selected, $key ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php submit_button( __( 'Filter', 'user-department' ), '', 'user-department-filter', false ); ?>
		<?php
	}

	public static function apply_filter( $query ) {
		if ( ! is_admin() ) {
			return;
		}

		if ( empty( $_GET[ self::FILTER_PARAM ] ) ) {
			return;
		}

		$value   = sanitize_key( wp_unslash( $_GET[ self::FILTER_PARAM ] ) );
		$allowed = array_keys( User_Department_Profile_Field::get_departments() );

		if ( ! in_array( $value, $allowed, true ) ) {
			return;
		}

		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => User_Department_Profile_Field::META_KEY,
			'value' => $value,
		);
		$query->set( 'meta_query', $meta_query );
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
