<?php
/**
 * Website order brief form. Submits to admin-post.php (ultra_service_order).
 *
 * @package Ultra_Service
 */

$c       = ultra_service_page_section( 'order', 'form', $args ?? array() );
$types   = ultra_service_home_lines( $c['type_options'] );
$budgets = ultra_service_home_lines( $c['budget_options'] );
$addons  = ultra_service_home_lines( $c['addons_options'] );
$status  = isset( $_GET['order'] ) ? sanitize_key( wp_unslash( $_GET['order'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

$messages = array(
	'ok'      => array( 'success', 'سفارش شما با موفقیت ثبت شد. تیم فنی وب‌لبز به‌زودی با پروپوزال و زمان‌بندی با شما تماس می‌گیرد.' ),
	'invalid' => array( 'error', 'لطفاً نام و شماره موبایل معتبر را وارد کنید.' ),
	'limit'   => array( 'error', 'تعداد درخواست‌های ثبت‌شده زیاد است. لطفاً کمی بعد دوباره تلاش کنید.' ),
	'failed'  => array( 'error', 'ثبت سفارش انجام نشد. لطفاً دوباره تلاش کنید یا با ما تماس بگیرید.' ),
);
?>
<section class="section" id="order-form">
	<div class="container narrow">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['text'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['text'] ); ?></p>
			<?php endif; ?>
		</header>

		<div class="home-form-card">
			<?php if ( isset( $messages[ $status ] ) ) : ?>
				<p class="home-form-notice is-<?php echo esc_attr( $messages[ $status ][0] ); ?>" role="status"><?php echo esc_html( $messages[ $status ][1] ); ?></p>
			<?php endif; ?>

			<form class="home-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="ultra_service_order">
				<?php wp_nonce_field( 'ultra_service_order', 'order_nonce' ); ?>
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
						<span><?php echo esc_html( $c['type_label'] ); ?></span>
						<select name="project_type">
							<?php foreach ( $types as $type ) : ?>
								<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>

				<?php if ( $budgets ) : ?>
					<label class="home-field">
						<span><?php esc_html_e( 'بازه بودجه تقریبی', 'ultra-service' ); ?></span>
						<select name="budget">
							<?php foreach ( $budgets as $budget ) : ?>
								<option value="<?php echo esc_attr( $budget ); ?>"><?php echo esc_html( $budget ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				<?php endif; ?>

				<?php if ( $addons ) : ?>
					<fieldset class="home-field">
						<legend><?php esc_html_e( 'امکانات و ماژول‌های موردنیاز', 'ultra-service' ); ?></legend>
						<div class="us-checkbox-grid">
							<?php foreach ( $addons as $addon ) : ?>
								<label class="us-checkbox-pill">
									<input type="checkbox" name="addons[]" value="<?php echo esc_attr( $addon ); ?>">
									<span><?php echo esc_html( $addon ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				<?php endif; ?>

				<label class="home-field">
					<span><?php echo esc_html( $c['message_label'] ); ?></span>
					<textarea name="message" rows="4" maxlength="2500" placeholder="<?php echo esc_attr( $c['message_placeholder'] ); ?>"></textarea>
				</label>

				<button class="btn home-btn-primary home-form-submit" type="submit"><?php echo esc_html( $c['submit_text'] ); ?></button>
			</form>
		</div>
	</div>
</section>
