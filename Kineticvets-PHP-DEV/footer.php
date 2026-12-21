

<?php
	// Contact details are the ones entered on the home page (ACF fields "address" and "phone_number").
	$kv_front = get_option('page_on_front');
	$kv_addr  = function_exists('get_field') ? (get_field('address', $kv_front) ?: array()) : array();
	$kv_phone = function_exists('get_field') ? get_field('phone_number', $kv_front) : '';
	if (!$kv_phone) { $kv_phone = '(352) 553-2774'; }
	$kv_home  = is_front_page() ? '' : home_url('/');
?>
<!-- Footer
================================================== -->
<footer class="uk-section uk-section-primary uk-section-small footer">
    <div class="uk-container">

        <div class="uk-grid-medium uk-child-width-1-3@m uk-text-center uk-text-left@m" uk-grid>
            <div>
                <a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/logo-white.png" width="200" height="69" class="logo" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" /></a>
            </div>
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="uk-list footer-links">
                    <li><a href="<?php echo $kv_home; ?>#services">Services</a></li>
                    <li><a href="<?php echo $kv_home; ?>#our-team">Our Team</a></li>
                    <li><a href="<?php echo $kv_home; ?>#how">How to Work With Us</a></li>
                    <li><a href="<?php echo $kv_home; ?>#contact">Schedule a Consultation</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Contact</h4>
                <p class="footer-contact">
                    Kinetic Veterinary Specialists<br />
                    <?php if (!empty($kv_addr['street'])): ?>
                    <?php echo esc_html($kv_addr['street']); ?><br />
                    <?php echo esc_html(($kv_addr['city'] ?? '') . ', ' . ($kv_addr['state'] ?? '') . ' ' . ($kv_addr['zip_code'] ?? '')); ?><br />
                    <?php endif; ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $kv_phone)); ?>"><?php echo esc_html($kv_phone); ?></a>
                </p>
            </div>
        </div>

        <!-- SMS Marketing Policy Accordion -->
        <ul uk-accordion class="uk-margin-medium-top uk-text-small">
            <li>
                <a class="uk-accordion-title uk-text-bold" href="#">
                    SMS Marketing Policy
                    <span class="uk-align-right" uk-accordion-icon></span>
                </a>
                <div class="uk-accordion-content">
                    <p>We will collect your phone numbers when you voluntarily provide them to us, for example, when filling out the "New Client Registration Form" or during new client inquiries. You can opt in to receive text messaging by initialing the text messaging consent clause on the "New Client Registration Form".</p>

                    <p>Your phone numbers are primarily used to provide you with personalized services and updates on your pets. These text messages may relate to appointment times, discharges times, patient updates, medication pick-ups, or answering client questions. SMS messaging charges may be applied by your carrier. We will only share your phone number with our SMS provider, subject to their privacy policy. Customer information is never shared with third parties/affiliates for marketing/promotional purposes. We use Grasshopper to send all SMS communication to users who have opted in. Please view Grasshopper's privacy policy <a href="https://www.goto.com/company/legal/privacy/us" target="_blank">here</a> with information on how they use user information.</p>

                    <p>If at any time you wish to stop receiving marketing SMS from us, you can opt out by:</p>
                    <ul class="uk-list uk-list-bullet">
                        <li>Texting <strong>STOP</strong> to opt out</li>
                        <li>Texting <strong>CANCEL</strong> to opt out</li>
                    </ul>

                    <p>Once you have opted out, we will not send you any more SMS messages, nor will we sell or transfer your phone number to another party.</p>

                    <p>We may periodically update this policy. We will notify you about significant changes in the way we treat your information by placing a prominent notice on our site.</p>

                    <p>We thank you for your understanding and cooperation. If you have any questions or concerns about this policy or would like to make changes to your account information, please feel free to contact us at <a href="tel:+13525532774">(352) 553-2774</a>.</p>
                </div>
            </li>
        </ul>

        <p class="footer-copy">&copy; <?php echo date('Y'); ?> Kinetic Veterinary Specialists. All rights reserved.</p>

    </div>
</footer>




<div id="offcanvas-push" uk-offcanvas="mode: push; overlay: true">
    <div class="uk-offcanvas-bar uk-background-primary">

        <button class="uk-offcanvas-close" type="button" uk-close></button>

        <img src="<?php echo get_template_directory_uri(); ?>/images/logo-white.png" width="200" class="uk-margin-large-bottom" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />

        <ul class="uk-nav uk-nav-primary">
            <li><a href="<?php echo $kv_home; ?>#services">Services</a></li>
            <li><a href="<?php echo $kv_home; ?>#our-team">Our Team</a></li>
            <li><a href="<?php echo $kv_home; ?>#how">How to Work With Us</a></li>
            <li><a href="<?php echo $kv_home; ?>#contact">Contact</a></li>
            <li><a href="<?php echo $kv_home; ?>#map">Location</a></li>
        </ul>
        <a href="<?php echo $kv_home; ?>#contact" class="uk-button uk-button-contrast uk-margin-medium-top">Schedule a Consultation</a>
        <p class="uk-margin-medium-top"><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $kv_phone)); ?>" class="uk-link-reset"><span uk-icon="receiver"></span> <?php echo esc_html($kv_phone); ?></a></p>

    </div>
</div>

<?php wp_footer(); ?>


<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/scripts.js"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/site.js?v=1"></script>


</body>
</html>