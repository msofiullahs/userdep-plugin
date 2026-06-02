<?php
/**
 * Admin settings page for managing the available departments.
 *
 * @package UserDepartment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class User_Department_Settings {

	const OPTION_KEY = 'user_department_list';
	const PAGE_SLUG = 'user-department-settings';
	const NONCE_ACTION = 'user_department_settings_save';
	const NONCE_NAME = 'user_department_settings_nonce';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_post_user_department_save_settings', array( __CLASS__, 'handle_save' ) );
	}

	public static function default_departments() {
		return array(
			'management' => 'Management',
			'designer'   => 'Designer',
			'developer'  => 'Developer',
			'seo-team'   => 'SEO Team',
			'finance'    => 'Finance',
			'operations' => 'Operations',
		);
	}

	public static function get_departments() {
		$stored = get_option( self::OPTION_KEY );
		if ( ! is_array( $stored ) || empty( $stored ) ) {
			return self::default_departments();
		}
		return $stored;
	}

	public static function register_menu() {
		add_users_page(
			__( 'User Department', 'user-department' ),
			__( 'Departments', 'user-department' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$departments = self::get_departments();
		$as_text     = '';
		foreach ( $departments as $label ) {
			$as_text .= $label . "\n";
		}

		$saved = isset( $_GET['updated'] ) && '1' === $_GET['updated'];
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Departments', 'user-department' ); ?></h1>
			<?php if ( $saved ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php esc_html_e( 'Department list updated.', 'user-department' ); ?></p>
				</div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="user_department_save_settings" />
				<?php wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="user_department_list_text">
								<?php esc_html_e( 'Departments', 'user-department' ); ?>
							</label>
						</th>
						<td>
							<textarea name="user_department_list_text" id="user_department_list_text" rows="10" class="large-text code"><?php echo esc_textarea( trim( $as_text ) ); ?></textarea>
							<p class="description">
								<?php esc_html_e( 'One department per line. Slugs are derived from the label, so renaming a department changes its slug — existing user assignments tied to the old slug will fall back to displaying the raw value.', 'user-department' ); ?>
							</p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Departments', 'user-department' ) ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle_save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'user-department' ) );
		}

		check_admin_referer( self::NONCE_ACTION, self::NONCE_NAME );

		$raw   = isset( $_POST['user_department_list_text'] ) ? wp_unslash( $_POST['user_department_list_text'] ) : '';
		$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );

		$departments = array();
		foreach ( $lines as $line ) {
			$label = trim( $line );
			if ( '' === $label ) {
				continue;
			}
			$slug = sanitize_title( $label );
			if ( '' === $slug ) {
				continue;
			}
			$departments[ $slug ] = sanitize_text_field( $label );
		}

		if ( empty( $departments ) ) {
			$departments = self::default_departments();
		}

		update_option( self::OPTION_KEY, $departments );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => self::PAGE_SLUG,
					'updated' => '1',
				),
				admin_url( 'users.php' )
			)
		);
		exit;
	}
}
