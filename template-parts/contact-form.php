<?php
/** Contact form markup. @package Mebs_Construction */
?>
<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-contact-form>
	<input type="hidden" name="action" value="mebs_contact">
	<?php wp_nonce_field( 'mebs_contact_submit', 'mebs_contact_nonce' ); ?>
	<div class="honeypot" aria-hidden="true"><label for="company_website"><?php esc_html_e( 'Company website', 'mebs-construction' ); ?></label><input id="company_website" type="text" name="company_website" tabindex="-1" autocomplete="off"></div>
	<div class="form-grid">
		<div class="field"><label for="name"><?php esc_html_e( 'Your name', 'mebs-construction' ); ?> <span aria-hidden="true">*</span></label><input id="name" name="name" type="text" minlength="2" autocomplete="name" required aria-required="true"></div>
		<div class="field"><label for="email"><?php esc_html_e( 'Email address', 'mebs-construction' ); ?> <span aria-hidden="true">*</span></label><input id="email" name="email" type="email" autocomplete="email" required aria-required="true"></div>
		<div class="field"><label for="phone"><?php esc_html_e( 'Phone number', 'mebs-construction' ); ?></label><input id="phone" name="phone" type="tel" autocomplete="tel"></div>
		<div class="field"><label for="project_type"><?php esc_html_e( 'Project type', 'mebs-construction' ); ?></label><select id="project_type" name="project_type"><option value=""><?php esc_html_e( 'Select one', 'mebs-construction' ); ?></option><option><?php esc_html_e( 'New home', 'mebs-construction' ); ?></option><option><?php esc_html_e( 'Apartment / investment property', 'mebs-construction' ); ?></option><option><?php esc_html_e( 'Design and planning', 'mebs-construction' ); ?></option><option><?php esc_html_e( 'Structural / site work', 'mebs-construction' ); ?></option><option><?php esc_html_e( 'Other', 'mebs-construction' ); ?></option></select></div>
		<div class="field field--wide"><label for="location"><?php esc_html_e( 'Project location', 'mebs-construction' ); ?></label><input id="location" name="location" type="text" autocomplete="street-address"></div>
		<div class="field field--wide"><label for="message"><?php esc_html_e( 'Tell us about the project', 'mebs-construction' ); ?> <span aria-hidden="true">*</span></label><textarea id="message" name="message" rows="6" minlength="20" required aria-required="true" placeholder="<?php esc_attr_e( 'What do you want to build, what stage are you at, and what timeline are you considering?', 'mebs-construction' ); ?>"></textarea></div>
		<div class="field field--wide checkbox-field"><input id="consent" name="consent" type="checkbox" value="1" required aria-required="true"><label for="consent"><?php esc_html_e( 'I agree that MEBS may use these details to respond to my inquiry.', 'mebs-construction' ); ?> <span aria-hidden="true">*</span></label></div>
	</div>
	<button class="button magnetic" type="submit"><?php esc_html_e( 'Send project inquiry', 'mebs-construction' ); ?><?php echo mebs_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<p class="form-note"><?php esc_html_e( 'This form uses server-side validation, nonce protection, a honeypot, and rate limiting.', 'mebs-construction' ); ?></p>
</form>
