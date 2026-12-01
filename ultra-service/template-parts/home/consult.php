<?php
/**
 * Consultation contact block and form. Submits to admin-post.php.
 *
 * @package Ultra_Service
 */

$c        = ultra_service_home_section( 'consult', $args ?? array() );
$contacts = is_array( $c['contacts'] ) ? $c['contacts'] : array();
$types    = ultra_service_home_lines( $c['type_options'] );
$methods  = ultra_service_home_lines( $c['method_options'] );
$status   = isset( $_GET['consult'] ) ? sanitize_key( wp_unslash( $_GET['consult'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

$messages = array(
	'ok'      => array( 'success', 'درخواست شما ثبت شد. کارشناسان ما به‌زودی با شما تماس می‌گیرند.' ),
	'invalid' => array( 'error', 'نام و شماره موبایل معتبر را وارد کنید.' ),
	'limit'   => array( 'error', 'درخواست‌های زیادی ثبت شده است. کمی بعد دوباره تلاش کنید.' ),
	'failed'  => array( 'error', 'ارسال انجام نشد. لطفاً دوباره تلاش کنید یا با ما تماس بگیرید.' ),
);
?>
<section class="section home-consult" id="consult">
	<div class="container home-consult-grid">
		<div class="home-consult-copy">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['text'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['text'] ); ?></p>
			<?php endif; ?>

			<?php if ( $contacts ) : ?>
				<ul class="home-contacts">
					<?php foreach ( $contacts as $contact ) : ?>
						<li>
							<span class="home-contact-icon"><?php echo ultra_service_icon( $contact['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<div>
								<span class="home-contact-label"><?php echo esc_html( $contact['label'] ); ?></span>
								<strong class="home-contact-value"><?php echo esc_html( $contact['value'] ); ?></strong>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="home-form-card">
			<h3><?php echo esc_html( $c['form_title'] ); ?></h3>
			<?php if ( $c['form_text'] ) : ?>
				<p class="home-form-intro"><?php echo esc_html( $c['form_text'] ); ?></p>
			<?php endif; ?>

			<?php if ( isset( $messages[ $status ] ) ) : ?>
				<p class="home-form-notice is-<?php echo esc_attr( $messages[ $status ][0] ); ?>" role="status"><?php echo esc_html( $messages[ $status ][1] ); ?></p>
			<?php endif; ?>

			<form class="home-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="ultra_service_consult">
				<?php wp_nonce_field( 'ultra_service_consult', 'consult_nonce' ); ?>
				<p class="home-hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></p>

				<div class="home-form-row">
					<label class="home-field">
						<span><?php echo esc_html( $c['name_label'] ); ?></span>
						<input type="text" name="name" required maxlength="100" autocomplete="name" placeholder="<?php echo esc_attr( $c['name_placeholder'] ); ?>">
					</label>
					<label class="home-field">
						<span><?php echo esc_html( $c['mobile_label'] ); ?></span>
						<input type="tel" name="mobile" required maxlength="20" autocomplete="tel" dir="ltr" placeholder="<?php echo esc_attr( $c['mobile_placeholder'] ); ?>">
					</label>
				</div>

				<div class="home-form-row">
					<label class="home-field">
						<span><?php echo esc_html( $c['type_label'] ); ?></span>
						<select name="project_type">
							<?php foreach ( $types as $type ) : ?>
								<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<fieldset class="home-field home-radio-group">
						<legend><?php echo esc_html( $c['method_label'] ); ?></legend>
						<?php foreach ( $methods as $index => $method ) : ?>
							<label><input type="radio" name="contact_method" value="<?php echo esc_attr( $method ); ?>"<?php checked( 0, $index ); ?>> <?php echo esc_html( $method ); ?></label>
						<?php endforeach; ?>
					</fieldset>
				</div>

				<label class="home-field">
					<span><?php echo esc_html( $c['message_label'] ); ?></span>
					<textarea name="message" rows="4" maxlength="2000" placeholder="<?php echo esc_attr( $c['message_placeholder'] ); ?>"></textarea>
				</label>

				<button class="btn home-btn-primary home-form-submit" type="submit"><?php echo esc_html( $c['submit_text'] ); ?></button>
			</form>
		</div>
	</div>
</section>
