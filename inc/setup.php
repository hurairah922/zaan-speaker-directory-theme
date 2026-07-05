<?php
/**
 * Theme setup and assets.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function zaan_sdt_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'zaan_sdt_theme_setup' );

/**
 * Enqueue theme assets.
 */
function zaan_sdt_enqueue_assets() {
	wp_enqueue_style(
		'zaan-sdt-main',
		ZAAN_SDT_THEME_URI . 'assets/css/main.css',
		array(),
		ZAAN_SDT_THEME_VERSION
	);

	wp_enqueue_script(
		'zaan-sdt-speakers',
		ZAAN_SDT_THEME_URI . 'assets/js/speakers.js',
		array(),
		ZAAN_SDT_THEME_VERSION,
		true
	);

	wp_localize_script(
		'zaan-sdt-speakers',
		'zaanSdtData',
		array(
			'restUrl'   => esc_url_raw( rest_url( 'zaan-sdt/v1/' ) ),
			'restNonce' => wp_create_nonce( 'zaan_sdt_rest' ),
			'strings'   => array(
				'loading'        => __( 'Loading speakers...', 'zaan-speaker-directory-theme' ),
				'filterError'    => __( 'Speakers could not be loaded. Please try again.', 'zaan-speaker-directory-theme' ),
				'bookingSending' => __( 'Submitting request...', 'zaan-speaker-directory-theme' ),
				'bookingError'   => __( 'Your request could not be submitted. Please check the form and try again.', 'zaan-speaker-directory-theme' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'zaan_sdt_enqueue_assets' );

