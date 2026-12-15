<?php
/** Register-your-interest popup form. */
$interest_programme = is_singular( 'program' ) ? get_the_title() : '';
?>
<div class="interest-modal" id="interest-form" hidden>
	<div class="interest-modal-backdrop" data-close-interest-form></div>
	<main class="interest-form" role="dialog" aria-modal="true" aria-labelledby="form-title">
		<header class="form-heading"><h1 id="form-title">Register your interest</h1><button class="close-button" type="button" aria-label="Close form" data-close-interest-form>×</button></header>
		<form id="interestForm" novalidate>
			<div class="form-content">
				<div class="field full-row"><label for="enquiry">I am enquiring as <span class="required">*</span></label><select id="enquiry" name="enquiry" required><option value="" selected disabled>Select an option</option><option>Prospective student</option><option>Parent or guardian</option><option>Other</option></select></div>
				<div class="two-column">
					<div class="field"><label for="level">Level of interest <span class="required">*</span></label><select id="level" name="level" required><option value="" selected disabled>Select an option</option><option>Undergraduate</option><option>Postgraduate</option><option>Research</option></select></div>
					<div class="field"><label for="programme">Programme of interest <span class="required">*</span></label><select id="programme" name="programme" required><option value="" selected disabled>Select an option</option><?php if ( $interest_programme ) : ?><option selected><?php echo esc_html( $interest_programme ); ?></option><?php endif; ?><option>Bachelor of Computer Applications (BCA)</option><option>Bachelor of Engineering (B.E.)</option></select></div>
					<div class="field"><label for="firstName">First name <span class="required">*</span></label><input id="firstName" name="firstName" type="text" autocomplete="given-name" required></div>
					<div class="field"><label for="lastName">Last name <span class="required">*</span></label><input id="lastName" name="lastName" type="text" autocomplete="family-name" required></div>
					<div class="field"><label for="country">Country <span class="required">*</span></label><select id="country" name="country" required><option value="" selected disabled>Select an option</option><option>India</option><option>United Kingdom</option><option>United States</option><option>Other</option></select></div>
					<div class="field"><label for="city">City <span class="required">*</span></label><select id="city" name="city" required><option value="" selected disabled>Select an option</option><option>Jaipur</option><option>Mumbai</option><option>Delhi</option><option>Bengaluru</option><option>Other</option></select></div>
					<div class="field phone-field"><label for="phone">Phone number <span class="required">*</span></label><input id="phone" name="phone" type="tel" value="+91" autocomplete="tel" required></div>
					<div class="field"><label for="email">Email <span class="required">*</span></label><input id="email" name="email" type="email" autocomplete="email" required></div>
				</div>
			</div>
			<div class="consent"><p>By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers. <a href="#privacy-policy">Privacy Policy</a></p></div>
			<div class="submit-row"><button class="submit-button" type="submit">Submit</button></div><p class="form-feedback" id="formFeedback" role="status"></p>
		</form>
		<section class="thank-you-panel" id="thankYouPanel" hidden aria-labelledby="thankYouHeading">
			<div class="panel-heading"><h1 id="thankYouHeading">Register your interest</h1><button class="close-button" type="button" aria-label="Close thank you message" data-close-interest-form>×</button></div>
			<div class="message-area" aria-live="polite"><div class="success-message" role="status"><svg class="success-icon" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6.7" stroke="white" stroke-width="1.1"/><path d="M4.7 8.1 7 10.3l4.4-4.6" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg><div class="success-copy"><p class="success-title">Thank you for registering your interest</p><p class="success-description">We'll send you helpful information and updates about this programme, the application process, and more.</p></div></div></div>
		</section>
	</main>
</div>
