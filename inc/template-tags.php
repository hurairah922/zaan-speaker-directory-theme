<?php
/**
 * Template helpers.
 *
 * @package ZAAN_Speaker_Directory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get unique speaker organizations.
 *
 * @return string[]
 */
function zaan_sdt_get_speaker_organizations() {
	$query = new WP_Query(
		array(
			'post_type'      => 'speaker',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	$organizations = array();

	foreach ( $query->posts as $post_id ) {
		$organization = trim( (string) get_post_meta( $post_id, '_zaan_sdt_organization', true ) );

		if ( '' !== $organization ) {
			$organizations[] = $organization;
		}
	}

	wp_reset_postdata();

	$organizations = array_values( array_unique( $organizations ) );
	natcasesort( $organizations );

	return array_values( $organizations );
}

/**
 * Build speaker initials for fallback portraits.
 *
 * @param int $post_id Speaker post ID.
 * @return string
 */
function zaan_sdt_get_speaker_initials( $post_id ) {
	$title = get_the_title( $post_id );
	$words = preg_split( '/\s+/', trim( wp_strip_all_tags( $title ) ) );

	if ( empty( $words ) ) {
		return 'SD';
	}

	$initials = '';
	foreach ( array_slice( $words, 0, 2 ) as $word ) {
		$initials .= strtoupper( substr( $word, 0, 1 ) );
	}

	return $initials ? $initials : 'SD';
}

/**
 * Count bookings for a speaker.
 *
 * @param int $speaker_id Speaker post ID.
 * @return int
 */
function zaan_sdt_get_speaker_booking_count( $speaker_id ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'zaan_sdt_booking',
			'post_status'    => 'private',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_zaan_sdt_speaker_id',
					'value' => absint( $speaker_id ),
				),
			),
		)
	);

	$count = (int) $query->found_posts;
	wp_reset_postdata();

	return $count;
}

/**
 * Render a speaker card.
 *
 * @param int $post_id Speaker post ID.
 * @return string
 */
function zaan_sdt_render_speaker_card( $post_id ) {
	$job_title     = get_post_meta( $post_id, '_zaan_sdt_job_title', true );
	$organization  = get_post_meta( $post_id, '_zaan_sdt_organization', true );
	$speaker_name  = get_the_title( $post_id );
	$thumbnail_id  = get_post_thumbnail_id( $post_id );
	$booking_count = current_user_can( 'edit_posts' ) ? zaan_sdt_get_speaker_booking_count( $post_id ) : null;

	ob_start();
	?>
	<article class="zaan-sdt-speaker-card">
		<div class="zaan-sdt-speaker-card__media">
			<?php if ( $thumbnail_id ) : ?>
				<?php echo wp_get_attachment_image( $thumbnail_id, 'large', false, array( 'class' => 'zaan-sdt-speaker-card__image' ) ); ?>
			<?php else : ?>
				<div class="zaan-sdt-speaker-card__fallback" aria-hidden="true"><?php echo esc_html( zaan_sdt_get_speaker_initials( $post_id ) ); ?></div>
			<?php endif; ?>
		</div>
		<div class="zaan-sdt-speaker-card__body">
			<h3 class="zaan-sdt-speaker-card__name"><?php echo esc_html( $speaker_name ); ?></h3>
			<?php if ( $job_title ) : ?>
				<p class="zaan-sdt-speaker-card__role"><?php echo esc_html( $job_title ); ?></p>
			<?php endif; ?>
			<?php if ( $organization ) : ?>
				<p class="zaan-sdt-speaker-card__org"><?php echo esc_html( $organization ); ?></p>
			<?php endif; ?>
			<?php if ( null !== $booking_count ) : ?>
				<p class="zaan-sdt-speaker-card__admin"><?php echo esc_html( sprintf( _n( 'Admin: %d booking request', 'Admin: %d booking requests', $booking_count, 'zaan-speaker-directory-theme' ), $booking_count ) ); ?></p>
			<?php endif; ?>
			<button class="zaan-sdt-button" type="button" data-zaan-sdt-book-speaker data-speaker-id="<?php echo esc_attr( $post_id ); ?>" data-speaker-name="<?php echo esc_attr( $speaker_name ); ?>">
				<?php esc_html_e( 'Book a Meeting', 'zaan-speaker-directory-theme' ); ?>
			</button>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Render speaker grid.
 *
 * @param array $query_args Optional query overrides.
 * @return string
 */
function zaan_sdt_render_speaker_grid( $query_args = array() ) {
	$defaults = array(
		'post_type'      => 'speaker',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	$query = new WP_Query( wp_parse_args( $query_args, $defaults ) );

	ob_start();

	if ( $query->have_posts() ) {
		?>
		<div class="zaan-sdt-speaker-grid">
			<?php
			while ( $query->have_posts() ) {
				$query->the_post();
				echo zaan_sdt_render_speaker_card( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
		<?php
	} else {
		?>
		<div class="zaan-sdt-empty">
			<h3><?php esc_html_e( 'No speakers found', 'zaan-speaker-directory-theme' ); ?></h3>
			<p><?php esc_html_e( 'Try a different organization filter or add speaker records in WordPress admin.', 'zaan-speaker-directory-theme' ); ?></p>
		</div>
		<?php
	}

	wp_reset_postdata();

	return ob_get_clean();
}

