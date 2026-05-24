<?php
/**
 * Roles & capabilities manager.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Roles.
 *
 * Adds and removes the four custom roles required by MAKE SCHOOL.
 */
class Make_School_Roles {

	/**
	 * Role slugs as constants.
	 */
	const ROLE_ADMIN   = 'make_school_admin';
	const ROLE_TEACHER = 'make_school_teacher';
	const ROLE_STUDENT = 'make_school_student';
	const ROLE_PARENT  = 'make_school_parent';

	/**
	 * All custom MAKE SCHOOL role slugs.
	 *
	 * @return array
	 */
	public static function all_roles() {
		return array( self::ROLE_ADMIN, self::ROLE_TEACHER, self::ROLE_STUDENT, self::ROLE_PARENT );
	}

	/**
	 * Roles that must be redirected to a frontend dashboard
	 * and blocked from /wp-admin/.
	 *
	 * @return array
	 */
	public static function frontend_only_roles() {
		return array( self::ROLE_TEACHER, self::ROLE_STUDENT, self::ROLE_PARENT );
	}

	/**
	 * Register custom roles + capabilities.
	 *
	 * @return void
	 */
	public static function add_roles() {
		add_role(
			self::ROLE_ADMIN,
			__( 'School Admin', 'make-school' ),
			array(
				'read'                       => true,
				'edit_posts'                 => false,
				'upload_files'               => true,
				'make_school_manage'         => true,
				'make_school_manage_users'   => true,
				'make_school_manage_fees'    => true,
				'make_school_manage_exams'   => true,
				'make_school_manage_lms'     => true,
				'make_school_manage_branch'  => true,
				'make_school_view_dashboard' => true,
			)
		);

		add_role(
			self::ROLE_TEACHER,
			__( 'School Teacher', 'make-school' ),
			array(
				'read'                       => true,
				'upload_files'               => true,
				'make_school_view_dashboard' => true,
				'make_school_take_attendance' => true,
				'make_school_enter_marks'    => true,
				'make_school_manage_lms'     => true,
			)
		);

		add_role(
			self::ROLE_STUDENT,
			__( 'School Student', 'make-school' ),
			array(
				'read'                       => true,
				'make_school_view_dashboard' => true,
			)
		);

		add_role(
			self::ROLE_PARENT,
			__( 'School Parent', 'make-school' ),
			array(
				'read'                       => true,
				'make_school_view_dashboard' => true,
			)
		);

		// Grant administrators full plugin access.
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( 'make_school_manage' );
			$admin->add_cap( 'make_school_manage_users' );
			$admin->add_cap( 'make_school_manage_fees' );
			$admin->add_cap( 'make_school_manage_exams' );
			$admin->add_cap( 'make_school_manage_lms' );
			$admin->add_cap( 'make_school_manage_branch' );
			$admin->add_cap( 'make_school_view_dashboard' );
			$admin->add_cap( 'make_school_take_attendance' );
			$admin->add_cap( 'make_school_enter_marks' );
		}
	}

	/**
	 * Remove plugin roles on uninstall.
	 *
	 * @return void
	 */
	public static function remove_roles() {
		foreach ( self::all_roles() as $role ) {
			remove_role( $role );
		}
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->remove_cap( 'make_school_manage' );
			$admin->remove_cap( 'make_school_manage_users' );
			$admin->remove_cap( 'make_school_manage_fees' );
			$admin->remove_cap( 'make_school_manage_exams' );
			$admin->remove_cap( 'make_school_manage_lms' );
			$admin->remove_cap( 'make_school_manage_branch' );
			$admin->remove_cap( 'make_school_view_dashboard' );
			$admin->remove_cap( 'make_school_take_attendance' );
			$admin->remove_cap( 'make_school_enter_marks' );
		}
	}
}
