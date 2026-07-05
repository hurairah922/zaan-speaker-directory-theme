<?php
/**
 * Custom post types.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register speaker and booking post types.
 */
function zaan_sdt_register_post_types() {
	register_post_type(
		'speaker',
		array(
			'labels'       => array(
				'name'          => __( 'Speakers', 'zaan-speaker-directory-theme' ),
				'singular_name' => __( 'Speaker', 'zaan-speaker-directory-theme' ),
				'add_new_item'  => __( 'Add New Speaker', 'zaan-speaker-directory-theme' ),
				'edit_item'     => __( 'Edit Speaker', 'zaan-speaker-directory-theme' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-businessperson',
			'supports'     => array( 'title', 'thumbnail' ),
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'speaker' ),
		)
	);

	register_post_type(
		'zaan_sdt_booking',
		array(
			'labels'       => array(
				'name'          => __( 'Speaker Bookings', 'zaan-speaker-directory-theme' ),
				'singular_name' => __( 'Speaker Booking', 'zaan-speaker-directory-theme' ),
				'edit_item'     => __( 'View Booking', 'zaan-speaker-directory-theme' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'zaan_sdt_register_post_types' );

