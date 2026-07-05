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

/**
 * Add booking detail metabox.
 */
function zaan_sdt_add_booking_meta_boxes() {
	add_meta_box(
		'zaan-sdt-booking-details',
		__( 'Booking Request Details', 'zaan-speaker-directory-theme' ),
		'zaan_sdt_render_booking_meta_box',
		'zaan_sdt_booking',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_zaan_sdt_booking', 'zaan_sdt_add_booking_meta_boxes' );

/**
 * Render read-only booking details on the edit screen.
 *
 * @param WP_Post $post Current booking post.
 */
function zaan_sdt_render_booking_meta_box( $post ) {
	$speaker_id    = absint( get_post_meta( $post->ID, '_zaan_sdt_speaker_id', true ) );
	$visitor_name  = get_post_meta( $post->ID, '_zaan_sdt_visitor_name', true );
	$visitor_email = get_post_meta( $post->ID, '_zaan_sdt_visitor_email', true );
	$speaker_title = $speaker_id ? get_the_title( $speaker_id ) : '';
	$speaker_link  = $speaker_id ? get_edit_post_link( $speaker_id ) : '';
	?>
	<table class="widefat striped">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Speaker', 'zaan-speaker-directory-theme' ); ?></th>
				<td>
					<?php if ( $speaker_id && $speaker_title ) : ?>
						<?php if ( $speaker_link ) : ?>
							<a href="<?php echo esc_url( $speaker_link ); ?>">
								<?php echo esc_html( $speaker_title ); ?>
							</a>
						<?php else : ?>
							<?php echo esc_html( $speaker_title ); ?>
						<?php endif; ?>
						<span class="description">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %d: speaker post ID. */
									__( 'ID: %d', 'zaan-speaker-directory-theme' ),
									$speaker_id
								)
							);
							?>
						</span>
					<?php else : ?>
						<?php esc_html_e( 'Unknown speaker', 'zaan-speaker-directory-theme' ); ?>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Visitor Name', 'zaan-speaker-directory-theme' ); ?></th>
				<td><?php echo esc_html( $visitor_name ? $visitor_name : __( 'Not provided', 'zaan-speaker-directory-theme' ) ); ?></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Visitor Email', 'zaan-speaker-directory-theme' ); ?></th>
				<td>
					<?php if ( $visitor_email ) : ?>
						<a href="<?php echo esc_url( 'mailto:' . $visitor_email ); ?>"><?php echo esc_html( $visitor_email ); ?></a>
					<?php else : ?>
						<?php esc_html_e( 'Not provided', 'zaan-speaker-directory-theme' ); ?>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Submitted', 'zaan-speaker-directory-theme' ); ?></th>
				<td><?php echo esc_html( get_the_date( '', $post ) . ' ' . get_the_time( '', $post ) ); ?></td>
			</tr>
		</tbody>
	</table>
	<p class="description">
		<?php esc_html_e( 'Booking fields are stored as private post meta and shown here for admin review only.', 'zaan-speaker-directory-theme' ); ?>
	</p>
	<?php
}
