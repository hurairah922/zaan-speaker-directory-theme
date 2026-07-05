<?php
/**
 * Fallback template.
 *
 * @package ZAAN_Speaker_Directory
 */

get_header();
?>

<main class="zaan-sdt-page">
	<section class="zaan-sdt-section">
		<div class="zaan-sdt-container">
			<h1 class="zaan-sdt-page-title"><?php esc_html_e( 'Speaker Directory', 'zaan-speaker-directory-theme' ); ?></h1>
			<p class="zaan-sdt-empty"><?php esc_html_e( 'Assign a static front page to view the speaker directory experience.', 'zaan-speaker-directory-theme' ); ?></p>
		</div>
	</section>
</main>

<?php
get_footer();

