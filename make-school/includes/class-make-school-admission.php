<?php
/**
 * Admission pipeline module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Admission.
 *
 * Frontend admission form intake + admin approve/reject -> creates WP user.
 */
class Make_School_Admission {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Admission|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Admission
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'admin_post_nopriv_make_school_submit_admission', array( $this, 'handle_submit' ) );
		add_action( 'admin_post_make_school_submit_admission', array( $this, 'handle_submit' ) );
		add_action( 'admin_post_make_school_approve_admission', array( $this, 'handle_approve' ) );
		add_action( 'admin_post_make_school_reject_admission', array( $this, 'handle_reject' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage_users' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Handle frontend admission form submission.
	 *
	 * @return void
	 */
	public function handle_submit() {
		if ( ! isset( $_POST['make_school_admission_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['make_school_admission_nonce'] ) ), 'make_school_admission' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'make-school' ) );
		}

		$full_name   = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
		$dob         = isset( $_POST['dob'] ) ? sanitize_text_field( wp_unslash( $_POST['dob'] ) ) : '';
		$gender      = isset( $_POST['gender'] ) ? sanitize_text_field( wp_unslash( $_POST['gender'] ) ) : '';
		$blood_group = isset( $_POST['blood_group'] ) ? sanitize_text_field( wp_unslash( $_POST['blood_group'] ) ) : '';
		$father      = isset( $_POST['father_name'] ) ? sanitize_text_field( wp_unslash( $_POST['father_name'] ) ) : '';
		$mother      = isset( $_POST['mother_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mother_name'] ) ) : '';
		$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$mobile      = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
		$address     = isset( $_POST['address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['address'] ) ) : '';
		$class_id    = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$branch_id   = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;

		// Required fields.
		$errors = array();
		if ( '' === $full_name )      { $errors[] = __( 'Full name is required.', 'make-school' ); }
		if ( '' === $email || ! is_email( $email ) ) { $errors[] = __( 'A valid email is required.', 'make-school' ); }
		if ( '' === $mobile )        { $errors[] = __( 'Mobile number is required.', 'make-school' ); }
		if ( $class_id <= 0 )        { $errors[] = __( 'Please select a class.', 'make-school' ); }

		$photo_url = '';
		$doc_url   = '';

		if ( empty( $errors ) ) {
			$photo_url = $this->handle_upload( 'photo' );
			$doc_url   = $this->handle_upload( 'document' );
			if ( is_wp_error( $photo_url ) ) {
				$errors[]  = $photo_url->get_error_message();
				$photo_url = '';
			}
			if ( is_wp_error( $doc_url ) ) {
				$errors[] = $doc_url->get_error_message();
				$doc_url  = '';
			}
		}

		$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		if ( ! empty( $errors ) ) {
			$redirect = add_query_arg( array( 'ms_admission' => 'error', 'msg' => rawurlencode( implode( ' ', $errors ) ) ), $redirect );
			wp_safe_redirect( $redirect );
			exit;
		}

		$session    = Make_School_Helper::get_current_session();
		$session_id = $session ? (int) $session->id : 0;

		global $wpdb;
		$table = Make_School_DB::table( 'admissions' );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'branch_id'    => $branch_id,
				'session_id'   => $session_id,
				'class_id'     => $class_id,
				'full_name'    => $full_name,
				'dob'          => $dob ? $dob : null,
				'gender'       => $gender,
				'blood_group'  => $blood_group,
				'father_name'  => $father,
				'mother_name'  => $mother,
				'email'        => $email,
				'mobile'       => $mobile,
				'address'      => $address,
				'photo_url'    => $photo_url,
				'document_url' => $doc_url,
				'status'       => 'pending',
				'notes'        => '',
				'created_at'   => current_time( 'mysql' ),
			),
			array( '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		$redirect = add_query_arg( array( 'ms_admission' => 'success' ), $redirect );
		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Wrap wp_handle_upload for a file field.
	 *
	 * @param string $field Form field name.
	 * @return string|WP_Error URL on success, '' if no file uploaded, WP_Error on failure.
	 */
	private function handle_upload( $field ) {
		if ( empty( $_FILES[ $field ] ) || empty( $_FILES[ $field ]['name'] ) ) {
			return '';
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';

		$allowed = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'gif'          => 'image/gif',
			'webp'         => 'image/webp',
			'pdf'          => 'application/pdf',
			'doc'          => 'application/msword',
			'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		);

		$file = $_FILES[ $field ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( $file['size'] > 5 * MB_IN_BYTES ) {
			return new WP_Error( 'too_large', __( 'Each file must be 5MB or smaller.', 'make-school' ) );
		}

		$result = wp_handle_upload(
			$file,
			array(
				'test_form' => false,
				'mimes'     => $allowed,
			)
		);

		if ( isset( $result['error'] ) ) {
			return new WP_Error( 'upload_error', $result['error'] );
		}
		return isset( $result['url'] ) ? esc_url_raw( $result['url'] ) : '';
	}

	/**
	 * Approve admission -> create WP user with student role + record in students table.
	 *
	 * @return void
	 */
	public function handle_approve() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_approve_admission_' . $id );

		global $wpdb;
		$adm_table = Make_School_DB::table( 'admissions' );
		$adm       = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$adm_table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $adm ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-admissions', 'message' => 'notfound' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// Default to first section of selected class if any.
		$section_id = 0;
		$sections   = Make_School_Helper::get_sections( (int) $adm->class_id );
		if ( ! empty( $sections ) ) {
			$section_id = (int) $sections[0]->id;
		}

		// Create student WP user.
		$username = $this->generate_username( $adm->full_name, $adm->email );
		$password = wp_generate_password( 12, false );
		$user_id  = email_exists( $adm->email );
		if ( ! $user_id ) {
			$user_id = wp_insert_user(
				array(
					'user_login'   => $username,
					'user_email'   => $adm->email,
					'user_pass'    => $password,
					'first_name'   => $adm->full_name,
					'display_name' => $adm->full_name,
					'role'         => Make_School_Roles::ROLE_STUDENT,
				)
			);
			if ( is_wp_error( $user_id ) ) {
				wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-admissions', 'message' => 'usererror' ), admin_url( 'admin.php' ) ) );
				exit;
			}
		} else {
			$u = new WP_User( $user_id );
			$u->set_role( Make_School_Roles::ROLE_STUDENT );
		}

		// Create parent user if mobile/email of parent provided -> we use father_name + email-based parent shadow account if not exists.
		$parent_user_id = 0;
		if ( ! empty( $adm->father_name ) ) {
			$parent_login = sanitize_user( strtolower( str_replace( ' ', '', $adm->father_name ) ) . '_p_' . $user_id, true );
			$parent_email = 'parent_' . $user_id . '_' . wp_generate_password( 4, false, false ) . '@example.invalid';
			if ( ! username_exists( $parent_login ) ) {
				$parent_user_id = wp_insert_user(
					array(
						'user_login'   => $parent_login,
						'user_email'   => $parent_email,
						'user_pass'    => wp_generate_password( 12, false ),
						'first_name'   => $adm->father_name,
						'display_name' => $adm->father_name,
						'role'         => Make_School_Roles::ROLE_PARENT,
					)
				);
				if ( is_wp_error( $parent_user_id ) ) {
					$parent_user_id = 0;
				}
			}
		}

		$enrollment = Make_School_Helper::generate_enrollment_id();
		$roll_no    = $this->next_roll_no( (int) $adm->class_id, $section_id );

		$students_table = Make_School_DB::table( 'students' );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$students_table,
			array(
				'user_id'        => (int) $user_id,
				'branch_id'      => (int) $adm->branch_id,
				'session_id'     => (int) $adm->session_id,
				'class_id'       => (int) $adm->class_id,
				'section_id'     => $section_id,
				'roll_no'        => $roll_no,
				'enrollment_id'  => $enrollment,
				'full_name'      => $adm->full_name,
				'dob'            => $adm->dob ? $adm->dob : null,
				'gender'         => $adm->gender,
				'blood_group'    => $adm->blood_group,
				'father_name'    => $adm->father_name,
				'mother_name'    => $adm->mother_name,
				'email'          => $adm->email,
				'mobile'         => $adm->mobile,
				'address'        => $adm->address,
				'photo_url'      => $adm->photo_url,
				'parent_user_id' => $parent_user_id,
				'created_at'     => current_time( 'mysql' ),
			),
			array( '%d', '%d', '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s' )
		);

		$wpdb->update( $adm_table, array( 'status' => 'approved', 'processed_at' => current_time( 'mysql' ) ), array( 'id' => $id ), array( '%s', '%s' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		// Notify student via email (best effort).
		if ( $adm->email && is_email( $adm->email ) ) {
			$subject = sprintf( /* translators: %s: school name */ __( '[%s] Admission Approved', 'make-school' ), get_option( 'make_school_school_name', get_bloginfo( 'name' ) ) );
			$body    = sprintf(
				/* translators: 1: name 2: enrollment 3: roll 4: username 5: password 6: login url */
				__( "Hello %1\$s,\n\nYour admission has been approved.\nEnrollment ID: %2\$s\nRoll No: %3\$s\nUsername: %4\$s\nTemporary Password: %5\$s\n\nLogin: %6\$s", 'make-school' ),
				$adm->full_name,
				$enrollment,
				$roll_no,
				$username,
				$password,
				Make_School_Helper::get_page_url( 'make_school_login_page_id' )
			);
			wp_mail( $adm->email, $subject, $body );
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-admissions', 'message' => 'approved' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Reject admission.
	 *
	 * @return void
	 */
	public function handle_reject() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_reject_admission_' . $id );
		global $wpdb;
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			Make_School_DB::table( 'admissions' ),
			array( 'status' => 'rejected', 'processed_at' => current_time( 'mysql' ) ),
			array( 'id' => $id ),
			array( '%s', '%s' ),
			array( '%d' )
		);
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-admissions', 'message' => 'rejected' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Ensure a unique username derived from name/email.
	 *
	 * @param string $name  Full name.
	 * @param string $email Email.
	 * @return string
	 */
	private function generate_username( $name, $email ) {
		$base = sanitize_user( strtolower( str_replace( ' ', '', $name ) ), true );
		if ( '' === $base ) {
			$base = sanitize_user( strtolower( strstr( $email, '@', true ) ), true );
		}
		if ( '' === $base ) {
			$base = 'student';
		}
		$candidate = $base;
		$i         = 1;
		while ( username_exists( $candidate ) ) {
			$candidate = $base . $i;
			$i++;
		}
		return $candidate;
	}

	/**
	 * Computes the next roll number for a class/section.
	 *
	 * @param int $class_id Class id.
	 * @param int $section_id Section id.
	 * @return string
	 */
	private function next_roll_no( $class_id, $section_id ) {
		global $wpdb;
		$table = Make_School_DB::table( 'students' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE class_id = %d AND section_id = %d", $class_id, $section_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return str_pad( (string) ( $count + 1 ), 3, '0', STR_PAD_LEFT );
	}
}
