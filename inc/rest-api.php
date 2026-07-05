<?php
/**
 * REST API routes.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register REST routes.
 */
function zaan_sdt_register_rest_routes() {
	register_rest_route(
		'zaan-sdt/v1',
		'/nonce',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'zaan_sdt_rest_get_nonce',
			'permission_callback' => 'zaan_sdt_rest_public_permission_check',
		)
	);

	register_rest_route(
		'zaan-sdt/v1',
		'/speakers',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'zaan_sdt_rest_get_speakers',
			'permission_callback' => 'zaan_sdt_rest_permission_check',
		)
	);

	register_rest_route(
		'zaan-sdt/v1',
		'/bookings',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'zaan_sdt_rest_create_booking',
			'permission_callback' => 'zaan_sdt_rest_permission_check',
		)
	);
}
add_action( 'rest_api_init', 'zaan_sdt_register_rest_routes' );

/**
 * Allow public access to bootstrap endpoints.
 *
 * @return true
 */
function zaan_sdt_rest_public_permission_check() {
	return true;
}

/**
 * Return a fresh theme REST nonce for the current visitor/session.
 *
 * @return WP_REST_Response
 */
function zaan_sdt_rest_get_nonce() {
	return rest_ensure_response(
		array(
			'restNonce' => wp_create_nonce( 'zaan_sdt_rest' ),
		)
	);
}

/**
 * Verify REST nonce.
 *
 * @param WP_REST_Request $request Current request.
 * @return true|WP_Error
 */
function zaan_sdt_rest_permission_check( $request ) {
	$nonce = $request->get_header( 'X-Zaan-SDT-Nonce' );

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'zaan_sdt_rest' ) ) {
		return new WP_Error( 'zaan_sdt_bad_nonce', __( 'Security check failed.', 'zaan-speaker-directory-theme' ), array( 'status' => 403 ) );
	}

	return true;
}

/**
 * Return filtered speaker grid HTML.
 *
 * @param WP_REST_Request $request Current request.
 * @return WP_REST_Response
 */
function zaan_sdt_rest_get_speakers( $request ) {
	$organization = sanitize_text_field( (string) $request->get_param( 'organization' ) );
	$sort         = sanitize_key( (string) $request->get_param( 'sort' ) );
	$query_args   = zaan_sdt_get_speaker_sort_query_args( $sort );

	if ( '' !== $organization ) {
		$query_args['meta_query'] = array(
			array(
				'key'     => '_zaan_sdt_organization',
				'value'   => $organization,
				'compare' => '=',
			),
		);
	}

	$count_args = wp_parse_args(
		$query_args,
		array(
			'post_type'      => 'speaker',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$count_query = new WP_Query( $count_args );
	$count       = (int) $count_query->post_count;
	$html        = zaan_sdt_render_speaker_grid( $query_args );

	wp_reset_postdata();

	return rest_ensure_response(
		array(
			'html'  => $html,
			'count' => $count,
		)
	);
}

/**
 * Build safe speaker sort query args.
 *
 * @param string $sort Sort key.
 * @return array
 */
function zaan_sdt_get_speaker_sort_query_args( $sort ) {
	if ( 'name_desc' === $sort ) {
		return array(
			'orderby' => 'title',
			'order'   => 'DESC',
		);
	}

	if ( 'organization_asc' === $sort ) {
		return array(
			'meta_key' => '_zaan_sdt_organization',
			'orderby'  => array(
				'meta_value' => 'ASC',
				'title'      => 'ASC',
			),
		);
	}

	if ( 'organization_desc' === $sort ) {
		return array(
			'meta_key' => '_zaan_sdt_organization',
			'orderby'  => array(
				'meta_value' => 'DESC',
				'title'      => 'ASC',
			),
		);
	}

	if ( 'role_asc' === $sort ) {
		return array(
			'meta_key' => '_zaan_sdt_job_title',
			'orderby'  => array(
				'meta_value' => 'ASC',
				'title'      => 'ASC',
			),
		);
	}

	if ( 'role_desc' === $sort ) {
		return array(
			'meta_key' => '_zaan_sdt_job_title',
			'orderby'  => array(
				'meta_value' => 'DESC',
				'title'      => 'ASC',
			),
		);
	}

	return array(
		'orderby' => 'title',
		'order'   => 'ASC',
	);
}

/**
 * Create a speaker booking.
 *
 * @param WP_REST_Request $request Current request.
 * @return WP_REST_Response|WP_Error
 */
function zaan_sdt_rest_create_booking( $request ) {
	$speaker_id    = absint( $request->get_param( 'speaker_id' ) );
	$visitor_name  = sanitize_text_field( (string) $request->get_param( 'visitor_name' ) );
	$visitor_email = sanitize_email( (string) $request->get_param( 'visitor_email' ) );

	if ( ! $speaker_id || 'speaker' !== get_post_type( $speaker_id ) || 'publish' !== get_post_status( $speaker_id ) ) {
		return new WP_Error( 'zaan_sdt_invalid_speaker', __( 'Please select a valid speaker.', 'zaan-speaker-directory-theme' ), array( 'status' => 400 ) );
	}

	if ( '' === $visitor_name ) {
		return new WP_Error( 'zaan_sdt_missing_name', __( 'Please enter your name.', 'zaan-speaker-directory-theme' ), array( 'status' => 400 ) );
	}

	if ( ! is_email( $visitor_email ) ) {
		return new WP_Error( 'zaan_sdt_invalid_email', __( 'Please enter a valid email address.', 'zaan-speaker-directory-theme' ), array( 'status' => 400 ) );
	}

	$speaker_title = get_the_title( $speaker_id );
	$booking_id    = wp_insert_post(
		array(
			'post_type'   => 'zaan_sdt_booking',
			'post_status' => 'private',
			'post_title'  => sprintf(
				/* translators: %s: speaker name. */
				__( 'Meeting request for %s', 'zaan-speaker-directory-theme' ),
				$speaker_title
			),
		),
		true
	);

	if ( is_wp_error( $booking_id ) ) {
		return new WP_Error( 'zaan_sdt_booking_failed', __( 'Booking could not be saved.', 'zaan-speaker-directory-theme' ), array( 'status' => 500 ) );
	}

	update_post_meta( $booking_id, '_zaan_sdt_speaker_id', $speaker_id );
	update_post_meta( $booking_id, '_zaan_sdt_visitor_name', $visitor_name );
	update_post_meta( $booking_id, '_zaan_sdt_visitor_email', $visitor_email );

	return rest_ensure_response(
		array(
			'success' => true,
			'message' => __( 'Your meeting request has been received.', 'zaan-speaker-directory-theme' ),
		)
	);
}
