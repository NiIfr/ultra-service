<?php
/**
 * Contact form + SLA/office sidebar. Reuses `ultra_service_consult` admin-post handler.
 *
 * @package Ultra_Service
 */

$c        = ultra_service_page_section( 'contact', 'main', $args ?? array() );
$subjects = ultra_service_home_lines( $c['subject_options'] );
$methods  = ultra_service_home_lines( $c['method_options'] );
$status   = isset( $_GET['consult'] ) ? sanitize_key( wp_unslash( $_GET['consult'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

$messages = array(
	'ok'      => array( 'success', 'پیام شما ثبت شد. تیم فنی وب‌لبز به‌زودی با شما تماس می‌گیرد.' ),
	'invalid' => array( 'error', 'نام و شماره موبایل معتبر را وارد کنید.' ),
	'limit'   => array( 'error', 'درخواست‌های زیادی ثبت شده است. کمی بعد دوباره تلاش کنید.' ),
	'failed'  => array( 'error', 'ارسال انجام نشد. لطفاً دوباره تلاش کنید یا با ما تماس بگیرید.' ),
);
?>
<section class="section" id="consult">
	<div class="container us-contact-split">
		<div class="home-form-card">
			<h2><?php echo esc_html( $c['form_title'] ); ?></h2>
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
						<span><?php echo esc_html( $c['email_label'] ); ?></span>
						<input type="email" name="email" maxlength="120" autocomplete="email" dir="ltr" placeholder="name@example.com">
					</label>
					<label class="home-field">
						<span><?php echo esc_html( $c['subject_label'] ); ?></span>
						<select name="subject">
							<?php foreach ( $subjects as $subj ) : ?>
								<option value="<?php echo esc_attr( $subj ); ?>"><?php echo esc_html( $subj ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>

				<?php if ( $methods ) : ?>
					<fieldset class="home-field home-radio-group">
						<legend><?php echo esc_html( $c['method_label'] ); ?></legend>
						<?php foreach ( $methods as $index => $method ) : ?>
							<label><input type="radio" name="contact_method" value="<?php echo esc_attr( $method ); ?>"<?php checked( 0, $index ); ?>> <?php echo esc_html( $method ); ?></label>
						<?php endforeach; ?>
					</fieldset>
				<?php endif; ?>

				<label class="home-field">
					<span><?php echo esc_html( $c['message_label'] ); ?></span>
					<textarea name="message" rows="5" maxlength="2000" placeholder="<?php echo esc_attr( $c['message_placeholder'] ); ?>"></textarea>
				</label>

				<button class="btn home-btn-primary home-form-submit" type="submit"><?php echo esc_html( $c['submit_text'] ); ?></button>
			</form>
		</div>

		<aside>
			<div class="us-sla-card">
				<span class="home-stat-icon"><?php echo ultra_service_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				<h3><?php echo esc_html( $c['sla_title'] ); ?></h3>
				<p><?php echo esc_html( $c['sla_text'] ); ?></p>
			</div>

			<div class="us-card">
				<span class="home-service-icon"><?php echo ultra_service_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				<h3><?php echo esc_html( $c['office_title'] ); ?></h3>
				<p><?php echo esc_html( $c['office_text'] ); ?></p>
				<?php if ( $c['button_text'] ) : ?>
					<a class="btn home-btn-outline" href="<?php echo esc_url( $c['button_url'] ); ?>"><?php echo esc_html( $c['button_text'] ); ?> <span aria-hidden="true">←</span></a>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</section>
