<?php
/**
 * Speaker meta boxes.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add speaker details meta box.
 */
function zaan_sdt_add_speaker_meta_boxes() {
	add_meta_box(
		'zaan-sdt-speaker-details',
		__( 'Speaker Details', 'zaan-speaker-directory-theme' ),
		'zaan_sdt_render_speaker_meta_box',
		'speaker',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'zaan_sdt_add_speaker_meta_boxes' );

/**
 * Render speaker details meta box.
 *
 * @param WP_Post $post Current post.
 */
function zaan_sdt_render_speaker_meta_box( $post ) {
	$job_title    = get_post_meta( $post->ID, '_zaan_sdt_job_title', true );
	$organization = get_post_meta( $post->ID, '_zaan_sdt_organization', true );

	wp_nonce_field( 'zaan_sdt_save_speaker_meta', 'zaan_sdt_speaker_meta_nonce' );
	?>
	<p>
		<label for="zaan-sdt-job-title"><strong><?php esc_html_e( 'Job Title', 'zaan-speaker-directory-theme' ); ?></strong></label>
		<input class="widefat" id="zaan-sdt-job-title" name="zaan_sdt_job_title" type="text" value="<?php echo esc_attr( $job_title ); ?>">
	</p>
	<p>
		<label for="zaan-sdt-organization"><strong><?php esc_html_e( 'Organization', 'zaan-speaker-directory-theme' ); ?></strong></label>
		<input class="widefat" id="zaan-sdt-organization" name="zaan_sdt_organization" type="text" value="<?php echo esc_attr( $organization ); ?>">
	</p>
	<?php
}

/**
 * Save speaker details.
 *
 * @param int $post_id Current post ID.
 */
function zaan_sdt_save_speaker_meta( $post_id ) {
	if ( ! isset( $_POST['zaan_sdt_speaker_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zaan_sdt_speaker_meta_nonce'] ) ), 'zaan_sdt_save_speaker_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'speaker' !== get_post_type( $post_id ) ) {
		return;
	}

	$job_title    = isset( $_POST['zaan_sdt_job_title'] ) ? sanitize_text_field( wp_unslash( $_POST['zaan_sdt_job_title'] ) ) : '';
	$organization = isset( $_POST['zaan_sdt_organization'] ) ? sanitize_text_field( wp_unslash( $_POST['zaan_sdt_organization'] ) ) : '';

	update_post_meta( $post_id, '_zaan_sdt_job_title', $job_title );
	update_post_meta( $post_id, '_zaan_sdt_organization', $organization );
}
add_action( 'save_post_speaker', 'zaan_sdt_save_speaker_meta' );

