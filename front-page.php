<?php
/**
 * Front page speaker directory.
 *
 * @package ZAAN_Speaker_Directory
 */

get_header();

$organizations = zaan_sdt_get_speaker_organizations();
?>

<main class="zaan-sdt-page">
	<section class="zaan-sdt-hero">
		<div class="zaan-sdt-container zaan-sdt-hero__inner">
			<p class="zaan-sdt-kicker"><?php esc_html_e( 'Meet Our Voices of Change', 'zaan-speaker-directory-theme' ); ?></p>
			<p class="zaan-sdt-hero__label"><?php esc_html_e( 'Our Speakers', 'zaan-speaker-directory-theme' ); ?></p>
			<p class="zaan-sdt-eyebrow"><?php esc_html_e( 'Discover Global Contributors', 'zaan-speaker-directory-theme' ); ?></p>
			<h1 class="zaan-sdt-hero__title"><?php esc_html_e( 'AI Leadership for Economic Sovereignty', 'zaan-speaker-directory-theme' ); ?></h1>
			<p class="zaan-sdt-hero__copy"><?php esc_html_e( 'Featuring researchers, innovators, and civic leaders working across digital infrastructure, public policy, and localized technology ecosystems.', 'zaan-speaker-directory-theme' ); ?></p>
		</div>
	</section>

	<section class="zaan-sdt-section" aria-labelledby="zaan-sdt-directory-title">
		<div class="zaan-sdt-container">
			<div class="zaan-sdt-toolbar">
				<div>
					<p class="zaan-sdt-eyebrow"><?php esc_html_e( 'Directory', 'zaan-speaker-directory-theme' ); ?></p>
					<h2 id="zaan-sdt-directory-title" class="zaan-sdt-section-title"><?php esc_html_e( 'Featured Speakers', 'zaan-speaker-directory-theme' ); ?></h2>
				</div>

				<div class="zaan-sdt-controls">
					<label class="zaan-sdt-filter">
						<span class="zaan-sdt-filter__label"><?php esc_html_e( 'Filter by Organization', 'zaan-speaker-directory-theme' ); ?></span>
						<select class="zaan-sdt-filter__select" data-zaan-sdt-organization-filter>
							<option value=""><?php esc_html_e( 'All organizations', 'zaan-speaker-directory-theme' ); ?></option>
							<?php foreach ( $organizations as $organization ) : ?>
								<option value="<?php echo esc_attr( $organization ); ?>"><?php echo esc_html( $organization ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>

					<label class="zaan-sdt-filter">
						<span class="zaan-sdt-filter__label"><?php esc_html_e( 'Sort Speakers', 'zaan-speaker-directory-theme' ); ?></span>
						<select class="zaan-sdt-filter__select" data-zaan-sdt-speaker-sort>
							<option value="name_asc"><?php esc_html_e( 'Name A-Z', 'zaan-speaker-directory-theme' ); ?></option>
							<option value="name_desc"><?php esc_html_e( 'Name Z-A', 'zaan-speaker-directory-theme' ); ?></option>
							<option value="organization_asc"><?php esc_html_e( 'Organization A-Z', 'zaan-speaker-directory-theme' ); ?></option>
							<option value="organization_desc"><?php esc_html_e( 'Organization Z-A', 'zaan-speaker-directory-theme' ); ?></option>
							<option value="role_asc"><?php esc_html_e( 'Role A-Z', 'zaan-speaker-directory-theme' ); ?></option>
							<option value="role_desc"><?php esc_html_e( 'Role Z-A', 'zaan-speaker-directory-theme' ); ?></option>
						</select>
					</label>
				</div>
			</div>

			<div class="zaan-sdt-status" data-zaan-sdt-status role="status" aria-live="polite"></div>

			<div data-zaan-sdt-grid>
				<?php echo zaan_sdt_render_speaker_grid(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>

<div class="zaan-sdt-modal" data-zaan-sdt-modal hidden>
	<div class="zaan-sdt-modal__backdrop" data-zaan-sdt-modal-close></div>
	<div class="zaan-sdt-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="zaan-sdt-booking-title">
		<button class="zaan-sdt-modal__close" type="button" data-zaan-sdt-modal-close aria-label="<?php esc_attr_e( 'Close booking form', 'zaan-speaker-directory-theme' ); ?>">&times;</button>
		<p class="zaan-sdt-eyebrow"><?php esc_html_e( 'Request a meeting', 'zaan-speaker-directory-theme' ); ?></p>
		<h2 id="zaan-sdt-booking-title" class="zaan-sdt-modal__title" data-zaan-sdt-modal-title><?php esc_html_e( 'Book a Meeting', 'zaan-speaker-directory-theme' ); ?></h2>
		<form class="zaan-sdt-booking-form" data-zaan-sdt-booking-form>
			<input type="hidden" name="speaker_id" data-zaan-sdt-speaker-id>
			<label>
				<span><?php esc_html_e( 'Name', 'zaan-speaker-directory-theme' ); ?></span>
				<input type="text" name="visitor_name" autocomplete="name" required>
			</label>
			<label>
				<span><?php esc_html_e( 'Email', 'zaan-speaker-directory-theme' ); ?></span>
				<input type="email" name="visitor_email" autocomplete="email" required>
			</label>
			<div class="zaan-sdt-form-message" data-zaan-sdt-booking-message role="status" aria-live="polite"></div>
			<button class="zaan-sdt-button zaan-sdt-button--wide" type="submit"><?php esc_html_e( 'Submit Request', 'zaan-speaker-directory-theme' ); ?></button>
		</form>
	</div>
</div>

<?php
get_footer();
