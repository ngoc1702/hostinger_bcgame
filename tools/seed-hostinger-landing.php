<?php
/**
 * One-time content migration for the Hostinger landing page.
 *
 * Run from the project root with:
 * php tools/seed-hostinger-landing.php
 */

require dirname(__DIR__) . '/wp-load.php';

if (!function_exists('update_field')) {
	fwrite(STDERR, "Advanced Custom Fields is required.\n");
	exit(1);
}

$page_id = 5;

update_option('WPLANG', '');
update_option('blogname', 'Hostinger Web Hosting');
update_option('blogdescription', 'Fast, secure, and easy-to-use web hosting');

wp_update_post(array(
	'ID' => $page_id,
	'post_title' => 'Hostinger',
	'post_name' => 'hostinger',
));

$fields = array(
	'field_student_header_logo' => '',
	'field_student_header_logo_text' => 'HOSTINGER',
	'field_student_hero_title' => 'Your website, ready from day one',
	'field_student_hero_intro' => 'Free domain, email, and SSL included. Build with AI, WordPress, or an easy drag-and-drop builder — fast, secure, and supported 24/7.',
	'field_student_hero_button_label' => 'View plans',
	'field_student_hero_button_url' => '#student-solutions',
	'field_student_hero_image' => '',
	'field_student_about_title' => 'Everything you need to succeed online',
	'field_student_about_intro' => 'From your first idea to a growing website, Hostinger makes every step simple.',
	'field_student_about_cards' => student_landing_default_about_cards(),
	'field_student_program_title' => 'Build faster with the power of AI',
	'field_student_program_intro' => 'Describe your idea, let AI create the first version, then customize every detail with an intuitive drag-and-drop editor. Hosting, domains, and growth tools are included.',
	'field_student_program_image' => '',
	'field_student_benefits_title' => 'One platform. Every tool you need.',
	'field_student_program_benefits' => student_landing_default_benefits(),
	'field_student_testimonials_title' => 'Trusted by millions of users worldwide',
	'field_student_testimonials' => student_landing_default_testimonials(),
	'field_student_start_title' => 'Hosting designed for worry-free growth',
	'field_student_start_cards' => student_landing_default_start_cards(),
	'field_student_events_title' => 'A solution for every idea',
	'field_student_events_intro' => 'Start small, scale easily, and pay only for what your project needs.',
	'field_student_events' => student_landing_default_events(),
	'field_student_journey_title' => 'Launch your website in 5 simple steps',
	'field_student_journey_intro' => 'No technical experience required. Hostinger guides you from choosing a plan to welcoming your first visitors.',
	'field_student_journey_steps' => student_landing_default_journey_steps(),
	'field_student_footer_logo' => '',
	'field_student_footer_logo_text' => 'HOSTINGER',
	'field_student_social_links' => array(
		array('label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in', 'url' => 'https://www.linkedin.com/company/hostinger-international/'),
		array('label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com/hostinger_global/'),
		array('label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com/Hostinger/'),
		array('label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'url' => 'https://www.youtube.com/@Hostinger'),
	),
	'field_student_footer_legal' => 'Hostinger provides fast, secure, and easy-to-use web hosting for everyone. Prices and promotions may change. © 2004–2026 Hostinger.',
);

foreach ($fields as $field_key => $value) {
	update_field($field_key, $value, $page_id);
}

echo "Hostinger landing content updated for page {$page_id}.\n";
