<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Moving Pets & Owners Forward' ),
				dd_f( 'textarea', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
				dd_f( 'textarea', 'text_2', 'Text 2', 'Lorem ipsum dolor' ),
				dd_f( 'link', 'link', 'Link', 'Schedule a Consultation' ),
			) ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'Intro Title' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			) ),
		) ),
		'services' => array( 'label' => 'Services', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Services' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Surgery' ),
			) ),
		) ),
		'our_team' => array( 'label' => 'Our Team', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Our Team' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'repeater', 'sub_images', 'Sub Images', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'attr', 'css_class', 'Css Class', 'uk-border-circle' ),
				) ),
				dd_f( 'text', 'heading', 'Heading', 'Matt' ),
			) ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'how_to_work_with_us' => array( 'label' => 'How To Work With Us', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'How to Work With Us' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'item', 'Item', '1. Fill out the consultation form below.' ),
			) ),
		) ),
		'schedule_a_consultation' => array( 'label' => 'Schedule A Consultation', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Schedule a Consultation' ),
			dd_f( 'text', 'text', 'Text', 'A scheduling consultant will reach out to you wit…' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'address_map' => array( 'label' => 'Address Map', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Address & Map' ),
			dd_f( 'textarea', 'text', 'Text', 'Kinetic Veterinary Specialists Street address,[Ci…' ),
			dd_f( 'text', 'embed_url', 'Embed Url' ),
		) ),
		'page_title' => array( 'label' => 'Page Title', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Not Found' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Sorry!' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'The page you were trying to reach does not exist.' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'page_title_2' => array( 'label' => 'Page Title 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Title' ),
		) ),
		'content_2' => array( 'label' => 'Content 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Section heading' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Services' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'textarea', 'text', 'Text', 'Schedule a Consultation' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'text', 'heading', 'Heading', 'Quick Links' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Services' ),
		) ),
		dd_f( 'text', 'heading_2', 'Heading 2', 'Contact' ),
		dd_f( 'textarea', 'text', 'Text', 'Kinetic Veterinary Specialists Street address [Ci…' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text', 'Text', 'SMS Marketing Policy' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'textarea', 'item', 'Item', 'Texting STOP to opt out' ),
			) ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
		) ),
		dd_f( 'text', 'text_2', 'Text 2', '© 2026 Kinetic Veterinary Specialists. All rights…' ),
		dd_f( 'image', 'image_2', 'Image 2' ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'link', 'link', 'Link', 'Services' ),
		) ),
		dd_f( 'link', 'link', 'Link', 'Schedule a Consultation' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'text', 'text_3', 'Text 3', '(352) 553-2774' ),
	);
}
