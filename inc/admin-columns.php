<?php
/**
 * Booking admin columns.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add booking columns.
 *
 * @param array $columns Current columns.
 * @return array
 */
function zaan_sdt_booking_columns( $columns ) {
	return array(
		'cb'                 => $columns['cb'],
		'title'              => __( 'Booking', 'zaan-speaker-directory-theme' ),
		'zaan_sdt_speaker'   => __( 'Speaker', 'zaan-speaker-directory-theme' ),
		'zaan_sdt_name'      => __( 'Visitor Name', 'zaan-speaker-directory-theme' ),
		'zaan_sdt_email'     => __( 'Email', 'zaan-speaker-directory-theme' ),
		'date'               => __( 'Date', 'zaan-speaker-directory-theme' ),
	);
}
add_filter( 'manage_zaan_sdt_booking_posts_columns', 'zaan_sdt_booking_columns' );

/**
 * Render booking column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Booking post ID.
 */
function zaan_sdt_render_booking_column( $column, $post_id ) {
	if ( 'zaan_sdt_speaker' === $column ) {
		$speaker_id = absint( get_post_meta( $post_id, '_zaan_sdt_speaker_id', true ) );
		echo $speaker_id ? esc_html( get_the_title( $speaker_id ) ) : esc_html__( 'Unknown speaker', 'zaan-speaker-directory-theme' );
	}

	if ( 'zaan_sdt_name' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_zaan_sdt_visitor_name', true ) );
	}

	if ( 'zaan_sdt_email' === $column ) {
		$email = get_post_meta( $post_id, '_zaan_sdt_visitor_email', true );
		echo esc_html( $email );
	}
}
add_action( 'manage_zaan_sdt_booking_posts_custom_column', 'zaan_sdt_render_booking_column', 10, 2 );

