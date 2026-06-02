<?php
/**
 * Renders the Department field on user profile edit screens.
 *
 * @package UserDepartment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class User_Department_Profile_Field {

	const META_KEY = 'user_department';
	const NONCE_ACTION = 'user_department_save';
	const NONCE_NAME = 'user_department_nonce';

	public static function init() {
		add_action( 'show_user_profile', array( __CLASS__, 'render' ) );
		add_action( 'edit_user_profile', array( __CLASS__, 'render' ) );
		add_action( 'personal_options_update', array( __CLASS__, 'save' ) );
		add_action( 'edit_user_profile_update', array( __CLASS__, 'save' ) );
	}

	public static function save( $user_id ) {
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}

		if ( ! isset( $_POST[ self::NONCE_NAME ] )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION )
		) {
			return;
		}

		if ( ! isset( $_POST[ self::META_KEY ] ) ) {
			return;
		}

		$submitted = sanitize_key( wp_unslash( $_POST[ self::META_KEY ] ) );
		$allowed   = array_keys( self::get_departments() );

		if ( '' === $submitted ) {
			delete_user_meta( $user_id, self::META_KEY );
			return;
		}

		if ( in_array( $submitted, $allowed, true ) ) {
			update_user_meta( $user_id, self::META_KEY, $submitted );
		}
	}

	public static function get_departments() {
		return array(
			'management' => __( 'Management', 'user-department' ),
			'designer'   => __( 'Designer', 'user-department' ),
			'developer'  => __( 'Developer', 'user-department' ),
			'seo-team'   => __( 'SEO Team', 'user-department' ),
			'finance'    => __( 'Finance', 'user-department' ),
			'operations' => __( 'Operations', 'user-department' ),
		);
	}

	public static function render( $user ) {
		$current      = get_user_meta( $user->ID, self::META_KEY, true );
		$departments  = self::get_departments();
		?>
		<h2><?php esc_html_e( 'Department', 'user-department' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th>
					<label for="<?php echo esc_attr( self::META_KEY ); ?>">
						<?php esc_html_e( 'Department', 'user-department' ); ?>
					</label>
				</th>
				<td>
					<?php wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME ); ?>
					<select id="<?php echo esc_attr( self::META_KEY ); ?>" name="<?php echo esc_attr( self::META_KEY ); ?>">
						<option value=""><?php esc_html_e( '— Select —', 'user-department' ); ?></option>
						<?php foreach ( $departments as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current, $key ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="description">
						<?php esc_html_e( 'The department this user belongs to.', 'user-department' ); ?>
					</p>
				</td>
			</tr>
		</table>
		<?php
	}
}
