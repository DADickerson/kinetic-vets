<?php
/*
 * LOCAL PREVIEW ONLY - not used by WordPress.
 * Fakes the few WordPress / ACF functions the theme calls, with SAMPLE
 * content, so the templates can be viewed without installing WordPress:
 *
 *     cd "Kineticvets-PHP-DEV"        (the theme folder)
 *     php -S localhost:8000 _preview/router.php
 *     open http://localhost:8000/      (home)   /page   /404
 *
 * Real text, photos and services come from the WordPress admin (ACF fields).
 */
error_reporting(E_ALL & ~E_DEPRECATED);
define('TEMPLATEPATH', dirname(__DIR__));
$GLOBALS['__page'] = $GLOBALS['__page'] ?? 'home';

$img = '/images/';
$GLOBALS['__fields'] = [
	'hero' => [
		'image' => ['url' => $img . 'hero.jpg'],
		'title' => 'Specialty Care That Keeps Pets Moving',
		'text' => 'Sample text: board-certified veterinary specialists who come to your hospital, bringing advanced surgery and cardiology to the patients you already care for.',
		'teaser' => 'Sample teaser: Serving hospitals across Central Florida.',
		'button' => ['url' => '#contact', 'title' => 'Schedule a Consultation'],
	],
	'intro' => ['title' => 'For Veterinarians', 'text' => 'Sample text: keep your patients in your hospital while we bring the specialty service to you. We work alongside your team from consult to recovery.'],
	'intro_2' => ['title' => 'For Pet Owners', 'text' => 'Sample text: ask your family veterinarian about Kinetic. Your pet gets specialist care in a place they already know.'],
	'services' => [
		['icon' => ['url' => $img . 'icon-surgery.png'], 'text' => 'Orthopedic Surgery'],
		['icon' => ['url' => $img . 'icon-ekg.png'], 'text' => 'Cardiology'],
		['icon' => ['url' => $img . 'icon01.png'], 'text' => 'Soft Tissue Surgery'],
		['icon' => ['url' => $img . 'icon02.png'], 'text' => 'Rehabilitation'],
		['icon' => ['url' => $img . 'icon03.png'], 'text' => 'Diagnostics'],
		['icon' => ['url' => $img . 'icon04.png'], 'text' => 'Consultations'],
	],
	'our_team' => [
		['photo' => ['url' => $img . 'photo-matt.png'], 'name' => 'Matt'],
		['photo' => ['url' => $img . 'photo-eric.png'], 'name' => 'Eric'],
		['photo' => ['url' => $img . 'photo-carolyn.jpg'], 'name' => 'Carolyn'],
		['photo' => ['url' => $img . 'photo-kelly.jpg'], 'name' => 'Kelly'],
		['photo' => ['url' => $img . 'photo-luiz.jpg'], 'name' => 'Luiz'],
	],
	'overview' => '<p>Sample text: our team overview paragraph is entered in the WordPress page editor.</p>',
	'how_it_works' => [
		['text' => 'Fill out the consultation form below.'],
		['text' => 'A scheduling consultant reaches out within 1 business day.'],
		['text' => 'We schedule the procedure at your hospital.'],
	],
	'address' => ['street' => '123 Sample Street', 'city' => 'Clermont', 'state' => 'FL', 'zip_code' => '34711'],
	'phone_number' => '(352) 553-2774',
	'map_code' => '<iframe src="https://www.google.com/maps?q=Clermont,FL&output=embed" width="600" height="450" style="border:0;" allowfullscreen loading="lazy"></iframe>',
];

function get_template_directory_uri() { return ''; }
function get_template_directory() { return TEMPLATEPATH; }
function get_header() { include TEMPLATEPATH . '/header.php'; }
function get_footer() { include TEMPLATEPATH . '/footer.php'; }
function get_sidebar($n = '') { include TEMPLATEPATH . '/sidebar.php'; }
function wp_title($sep = '', $echo = true) { $t = $GLOBALS['__page'] === 'home' ? '' : 'Sample Page'; if ($echo) echo $t; return $t; }
function bloginfo($k) { echo 'Kinetic Veterinary Specialists'; }
function get_bloginfo($k) { return 'Kinetic Veterinary Specialists'; }
function language_attributes() { echo 'lang="en-US"'; }
function body_class() { echo 'class="' . ($GLOBALS['__page'] === 'home' ? 'home page' : 'page') . '"'; }
function is_front_page() { return $GLOBALS['__page'] === 'home'; }
function wp_head() {}
function wp_footer() {}
function home_url($p = '') { return '/' . ltrim($p, '/'); }
function esc_url($u) { return htmlspecialchars($u, ENT_QUOTES); }
function esc_html($s) { return htmlspecialchars($s, ENT_QUOTES); }
function esc_attr($s) { return htmlspecialchars($s, ENT_QUOTES); }
function __($s, $d = '') { return $s; }
function _e($s, $d = '') { echo $s; }
function get_option($k) { return 0; }
function do_shortcode($s) {
	return '<div class="wpcf7"><form class="wpcf7-form">
<p><label>Your name<br><span class="wpcf7-form-control-wrap"><input type="text" class="wpcf7-form-control wpcf7-text" placeholder="Name"></span></label></p>
<p><label>Hospital name<br><span class="wpcf7-form-control-wrap"><input type="text" class="wpcf7-form-control wpcf7-text"></span></label></p>
<p><label>Email<br><span class="wpcf7-form-control-wrap"><input type="email" class="wpcf7-form-control wpcf7-email"></span></label></p>
<p><label>Phone<br><span class="wpcf7-form-control-wrap"><input type="tel" class="wpcf7-form-control wpcf7-tel"></span></label></p>
<p><label>Service needed<br><span class="wpcf7-form-control-wrap"><select class="wpcf7-form-control wpcf7-select"><option>Orthopedic Surgery</option><option>Cardiology</option></select></span></label></p>
<p><label>Message<br><span class="wpcf7-form-control-wrap"><textarea class="wpcf7-form-control wpcf7-textarea" rows="5"></textarea></span></label></p>
<p><input type="submit" value="Send" class="wpcf7-form-control wpcf7-submit"></p>
</form></div>';
}

// ACF
function get_field($k, $id = null) { return $GLOBALS['__fields'][$k] ?? null; }
function the_field($k, $id = null) { echo get_field($k, $id); }
$GLOBALS['__rows'] = [];
function have_rows($k, $id = null) {
	$s = &$GLOBALS['__rows'];
	if (!isset($s[$k])) $s[$k] = ['i' => -1, 'rows' => $GLOBALS['__fields'][$k] ?? []];
	if ($s[$k]['i'] + 1 < count($s[$k]['rows'])) { $GLOBALS['__cur'] = $k; return true; }
	unset($s[$k]); return false;
}
function the_row() { $k = $GLOBALS['__cur']; $GLOBALS['__rows'][$k]['i']++; }
function get_sub_field($f) { $k = $GLOBALS['__cur']; $r = $GLOBALS['__rows'][$k]; return $r['rows'][$r['i']][$f] ?? null; }
function the_sub_field($f) { echo get_sub_field($f); }

// The loop (page.php / 404)
$GLOBALS['__posts'] = $GLOBALS['__page'] === 'page' ? 1 : 0;
function have_posts() { return $GLOBALS['__posts'] > 0; }
function the_post() { $GLOBALS['__posts']--; }
function the_title() { echo 'Sample Page'; }
function get_the_title($id = null) { return 'Sample Page'; }
function the_content() { echo '<h2>Sample heading</h2><p>Sample page content. In WordPress this text comes from the page editor. Lorem-free sample paragraph to check the page layout, spacing and typography on every screen size.</p><ul><li>First point</li><li>Second point</li></ul><blockquote><p>A sample quote to check blockquote styling.</p><cite>Sample Name</cite></blockquote>'; }
function edit_post_link() {}
function is_home() { return false; }
function is_search() { return false; }
function is_archive() { return false; }
function get_the_archive_title() { return 'Archive'; }
