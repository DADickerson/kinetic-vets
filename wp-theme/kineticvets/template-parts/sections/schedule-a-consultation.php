<?php
/**
 * Section: Schedule A Consultation
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default" id="contact">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-text-center text-shadow"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<div class="uk-flex-middle uk-margin-medium-top" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="photo-box">
					<div class="uk-cover-container">
						<canvas width="400" height="500"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
				</div>
			</div>

			<div class="uk-width-expand@m contact-form">
<div class="wpcf7">
<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="wpcf7-form">
<?php dd_form_fields(); ?>
<p><label>Your name<span class="wpcf7-form-control-wrap"><input type="text" name="name" class="wpcf7-form-control wpcf7-text" autocomplete="name" required></span></label></p>
<p><label>Hospital / practice name<span class="wpcf7-form-control-wrap"><input type="text" name="hospital" class="wpcf7-form-control wpcf7-text" autocomplete="organization"></span></label></p>
<p><label>Email<span class="wpcf7-form-control-wrap"><input type="email" name="email" class="wpcf7-form-control wpcf7-email" autocomplete="email" required></span></label></p>
<p><label>Phone<span class="wpcf7-form-control-wrap"><input type="tel" name="phone" class="wpcf7-form-control wpcf7-tel" autocomplete="tel"></span></label></p>
<p><label>Service needed<span class="wpcf7-form-control-wrap"><select name="service" class="wpcf7-form-control wpcf7-select"><option value="">Choose one</option><option>Surgery</option><option>Cardiology</option><option>Other / not sure</option></select></span></label></p>
<p><label>Message<span class="wpcf7-form-control-wrap"><textarea name="message" class="wpcf7-form-control wpcf7-textarea" rows="5"></textarea></span></label></p>
<p><input type="submit" value="Send" class="wpcf7-form-control wpcf7-submit"></p>
<p class="form-note" hidden role="status"></p>
</form>
</div>			</div>
		</div>

	</div>
</div>
