<?php 
/* Template Name: Homepage */ 

get_header();

// Content for this page is entered in WordPress (Pages > Home, custom fields).
// The "?:" fallbacks below keep the page from breaking if a field is left empty.
$hero    = get_field('hero') ?: array();
$intro   = get_field('intro') ?: array();
$intro_2 = get_field('intro_2') ?: array();
$address = get_field('address') ?: array();
$phone   = get_field('phone_number');
$hero_img = !empty($hero['image']['url']) ? $hero['image']['url'] : get_template_directory_uri() . '/images/hero-web.jpg';
?>


<!-- Hero
================================================== -->
<div class="hero" uk-slideshow="min-height: 520; max-height: 860">
    <ul class="uk-slideshow-items">
        <li>
            <img src="<?php echo esc_url($hero_img); ?>" alt="" uk-cover>
            <div class="uk-position-cover hero-overlay"></div>
            <div class="white-overlay uk-hidden@m"></div>

            <div class="uk-position-center uk-text-center uk-text-contrast hero-text">
            	<div class="uk-container">

	            	<h1 class="text-shadow"><?php echo $hero['title'] ?? ''; ?></h1>
	            	
	            	<div class="uk-width-2-3@m uk-align-center">
	            		<?php if (!empty($hero['text'])): ?><p class="uk-text-large text-shadow"><?php echo $hero['text']; ?></p><?php endif; ?>
	            		<?php if (!empty($hero['teaser'])): ?><p class="uk-text-large text-shadow"><strong><?php echo $hero['teaser']; ?></strong></p><?php endif; ?>

	            		<?php if (!empty($hero['button']['url'])): ?>
	            		<p><a href="<?php echo esc_url($hero['button']['url']); ?>" uk-scroll class="uk-button uk-button-primary"><?php echo $hero['button']['title']; ?></a></p>
	            		<?php endif; ?>
	            	</div>

	            </div>
            </div>
        </li>
    </ul>
</div>


<!-- Intro
================================================== -->
<div class="uk-section uk-section-default" id="intro">
	<div class="uk-container">
		
		<div class="uk-grid-divider uk-flex-middle uk-grid-large" uk-grid>
			<div class="uk-width-1-2@m">
				<h2 class="uk-text-center uk-text-primary text-shadow"><?php echo $intro['title'] ?? ''; ?></h2>
				
				<p class="uk-text-center uk-align-center"><?php echo $intro['text'] ?? ''; ?></p>
			</div>
			<div class="uk-width-1-2@m">
				<h2 class="uk-text-center uk-text-primary text-shadow"><?php echo $intro_2['title'] ?? ''; ?></h2>
				
				<p class="uk-text-center uk-align-center"><?php echo $intro_2['text'] ?? ''; ?></p>
			</div>
		</div>
	
	</div>
</div>

<?php if(have_rows('services')): ?>
<!-- Services
================================================== -->
<div class="uk-section uk-section-default" id="services">
	<div class="uk-container">

		<h2 class="uk-text-center uk-text-primary text-shadow">Services</h2>

		<div class="uk-width-3-4@m uk-align-center">
			<div class="uk-child-width-1-2@s uk-flex-middle uk-flex-center services-grid" uk-grid>
				
				<?php while(have_rows('services')): the_row(); ?>
				<div>
					<div class="uk-flex-middle uk-grid-small" uk-grid>
						<div class="uk-width-1-3 uk-text-right service-icon">
							<?php $icon = get_sub_field('icon'); if (!empty($icon['url'])): ?><img src="<?php echo esc_url($icon['url']); ?>" class="icon" alt="" /><?php endif; ?>
						</div>
						<div class="uk-width-expand">
							<h3 class="uk-text-secondary text-shadow"><?php echo get_sub_field('text'); ?></h3>
						</div>
					</div>
				</div>
				<?php endwhile; ?>
				
			</div>
		</div>

	</div>
</div>
<?php endif; ?>



<!-- Our Team
================================================== -->
<div class="uk-section uk-section-muted" id="our-team">
	<div class="uk-container">
		
		<?php if(have_rows('our_team')): ?>
		<h2 class="uk-text-primary uk-text-center text-shadow">Our Team</h2>

		<!-- Team photos: square photos get the grey ring on top automatically -->
		<div class="team-grid uk-flex-center uk-text-center" uk-grid>
			<?php while(have_rows('our_team')): the_row(); ?>
			<div>
				<?php $photo = get_sub_field('photo'); ?>
				<div class="team-photo">
					<?php if (!empty($photo['url'])): ?><img src="<?php echo esc_url($photo['url']); ?>" class="uk-border-circle" alt="<?php echo esc_attr(get_sub_field('name')); ?>" /><?php endif; ?>
					<img src="<?php echo get_template_directory_uri(); ?>/images/photo-overlay.png" class="team-ring" alt="" />
				</div>
				<h3 class="uk-text-secondary text-shadow"><?php echo get_sub_field('name'); ?></h3>
			</div>
			<?php endwhile; ?>
		</div>
		<?php endif; ?>

		<div class="uk-text-center uk-align-center uk-width-3-4@m">
			<?php echo get_field('overview'); ?>
		</div>

	</div>
</div>


<?php if(have_rows('how_it_works')): ?>
<!-- How to Work With Us
================================================== -->
<div class="uk-section uk-section-default" id="how">
	<div class="uk-container">

		<h2 class="uk-text-primary uk-text-center text-shadow">How to Work With Us</h2>

		<ul class="steps">
			<?php $i=1; while(have_rows('how_it_works')): the_row(); ?>
			<li><span class="w700 uk-text-secondary"><?php echo $i; ?>.</span> <?php the_sub_field('text'); ?></li>
			<?php $i++; endwhile; ?>
		</ul>

	</div>
</div>
<?php endif; ?>


<!-- Schedule a Consultation
================================================== -->
<div class="uk-section uk-section-default" id="contact">
	<div class="uk-container">

		<h2 class="uk-text-primary uk-text-center text-shadow">Schedule a Consultation</h2>
		<p class="uk-text-center">A scheduling consultant will reach out to you within 1 business day.</p>

		<div class="uk-flex-middle uk-margin-medium-top" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="photo-box">
					<div class="uk-cover-container">
						<canvas width="400" height="500"></canvas>
						<img src="<?php echo get_template_directory_uri(); ?>/images/photo.jpg" alt="A happy dog and cat held by their owner" uk-cover />
					</div>
				</div>
			</div>

			<div class="uk-width-expand@m contact-form">
				<?php echo do_shortcode('[contact-form-7 id="5" title="Contact form 1"]'); ?>
			</div>
		</div>

	</div>
</div>


<!-- Address & Map
================================================== -->
<div class="uk-section uk-section-default" id="map">
	<div class="uk-container">

		<h2 class="uk-text-primary uk-text-center">Address & Map</h2>
		
		<p class="uk-text-center"><span class="w700 uk-text-secondary">Kinetic Veterinary Specialists</span><br />
			<?php if (!empty($address['street'])): ?><?php echo esc_html($address['street']); ?>,<br /><?php echo esc_html(($address['city'] ?? '') . ', ' . ($address['state'] ?? '') . ' ' . ($address['zip_code'] ?? '')); ?><br /><?php endif; ?>
			<?php if ($phone): ?><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="uk-link-reset"><?php echo esc_html($phone); ?></a><?php endif; ?></p>

		<div class="map-embed">
			<?php echo get_field('map_code'); ?>
		</div>
		

	</div>
</div>

<?php get_footer(); ?>