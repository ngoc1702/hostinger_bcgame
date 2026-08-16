<?php
/**
 * ACF setup and frontend helpers for the Student landing page.
 */

if (!function_exists('student_landing_render_parts')) {
	function student_landing_render_parts()
	{
		$parts = array(
			'hero',
			'about',
			'program',
			'testimonials',
			'getting-started',
			'events',
			'journey',
			'footer',
		);

		foreach ($parts as $part) {
			get_template_part('template-parts/student-' . $part);
		}
	}
}

if (!function_exists('student_landing_is_empty')) {
	function student_landing_is_empty($value)
	{
		return '' === $value || null === $value || false === $value || array() === $value;
	}
}

if (!function_exists('student_landing_get_field')) {
	function student_landing_get_field($name, $post_id = null, $default = '')
	{
		$value = null;

		if (function_exists('get_field')) {
			$value = get_field($name, $post_id);
		}

		return student_landing_is_empty($value) ? $default : $value;
	}
}

if (!function_exists('student_landing_default_image')) {
	function student_landing_default_image($filename)
	{
		return get_stylesheet_directory_uri() . '/assets/images/' . ltrim($filename, '/');
	}
}

if (!function_exists('student_landing_image_url')) {
	function student_landing_image_url($image, $fallback = '')
	{
		if (is_array($image) && !empty($image['url'])) {
			return $image['url'];
		}

		if (is_numeric($image)) {
			$url = wp_get_attachment_image_url((int) $image, 'full');
			return $url ? $url : $fallback;
		}

		if (is_string($image) && '' !== $image) {
			return $image;
		}

		return $fallback;
	}
}

if (!function_exists('student_landing_image_alt')) {
	function student_landing_image_alt($image, $fallback = '')
	{
		if (is_array($image) && !empty($image['alt'])) {
			return $image['alt'];
		}

		return $fallback;
	}
}

if (!function_exists('student_landing_list')) {
	function student_landing_list($name, $default = array(), $post_id = null)
	{
		$value = student_landing_get_field($name, $post_id, array());
		return is_array($value) && !empty($value) ? $value : $default;
	}
}

if (!function_exists('student_landing_format_text')) {
	function student_landing_format_text($text)
	{
		return wp_kses_post(wpautop($text));
	}
}

if (!function_exists('student_landing_default_about_cards')) {
	function student_landing_default_about_cards()
	{
		return array(
			array(
				'marker' => '5M+',
				'title' => 'Trusted by users',
				'text' => 'Millions of website owners worldwide choose Hostinger to bring their ideas online.',
			),
			array(
				'marker' => '99,9%',
				'title' => 'Uptime guarantee',
				'text' => 'Reliable infrastructure keeps your website available to customers around the clock.',
			),
			array(
				'marker' => '24/7',
				'title' => 'Expert support',
				'text' => 'Get help anytime from a dedicated support team and the Kodee AI assistant.',
			),
			array(
				'marker' => '30',
				'title' => 'Money-back guarantee',
				'text' => 'Try the service risk-free with a 30-day money-back guarantee.',
			),
			array(
				'marker' => 'AI',
				'title' => 'Smarter building',
				'text' => 'Create with AI, WordPress, drag-and-drop tools, or your own code.',
			),
			array(
				'marker' => '$0',
				'title' => 'Free migration',
				'text' => 'Move your website safely and quickly with help from the Hostinger migration team.',
			),
		);
	}
}

if (!function_exists('student_landing_default_benefits')) {
	function student_landing_default_benefits()
	{
		return array(
			array('text' => 'Domain, email, and SSL are included in one simple platform.'),
			array('text' => 'Build with AI, WordPress, or an intuitive drag-and-drop editor.'),
			array('text' => 'CDN, backups, and proactive security keep your website fast and safe.'),
		);
	}
}

if (!function_exists('student_landing_default_testimonials')) {
	function student_landing_default_testimonials()
	{
		return array(
			array(
				'image' => '',
				'quote' => 'Hostinger helped me launch my store faster than expected. Everything from domains and email to website management is in one place.',
				'author' => 'Mia Tran',
				'role' => 'Fashion brand founder',
			),
			array(
				'image' => '',
				'quote' => 'The dashboard is easy to use and support responds quickly. I can focus on growing my business instead of managing technical issues.',
				'author' => 'Noah Hoang',
				'role' => 'Small business owner',
			),
			array(
				'image' => '',
				'quote' => 'The site is fast and reliable, and the migration was fully supported. It has been a dependable choice for our team.',
				'author' => 'Hannah Le',
				'role' => 'Marketing specialist',
			),
		);
	}
}

if (!function_exists('student_landing_default_start_cards')) {
	function student_landing_default_start_cards()
	{
		return array(
			array(
				'label' => 'Easy start',
				'title' => 'Free domain',
				'text' => 'Build a professional brand with a free custom domain for the first year.',
				'style' => 'plain',
				'image' => '',
			),
			array(
				'label' => 'Global performance',
				'title' => 'Fast everywhere',
				'text' => 'Optimized servers and an integrated CDN deliver content to visitors quickly.',
				'style' => 'plain',
				'image' => '',
			),
			array(
				'label' => 'Always protected',
				'title' => 'Automatic backups',
				'text' => 'Restore your data easily with regular backups and proactive security.',
				'style' => 'plain',
				'image' => '',
			),
			array(
				'label' => 'Dedicated help',
				'title' => 'Expert support 24/7',
				'text' => 'Get reliable help whenever you need assistance with your website.',
				'style' => 'plain',
				'image' => '',
			),
		);
	}
}

if (!function_exists('student_landing_default_events')) {
	function student_landing_default_events()
	{
		return array(
			array('date' => 'From', 'time' => '38,900 VND/month', 'badge' => 'WH', 'location' => 'Web Hosting'),
			array('date' => 'AI', 'time' => 'Launch in minutes', 'badge' => 'WB', 'location' => 'Website Builder'),
			array('date' => 'NVMe', 'time' => 'High performance', 'badge' => 'CL', 'location' => 'Cloud Hosting'),
			array('date' => 'Full control', 'time' => 'Easy to scale', 'badge' => 'VPS', 'location' => 'VPS Hosting'),
		);
	}
}

if (!function_exists('student_landing_default_journey_steps')) {
	function student_landing_default_journey_steps()
	{
		return array(
			array(
				'title' => 'Choose your plan',
				'text' => 'Pick the right solution for your first website, online store, or high-performance project.',
			),
			array(
				'title' => 'Choose a domain',
				'text' => 'Find the perfect domain and create a memorable online address for your brand.',
			),
			array(
				'title' => 'Build or migrate',
				'text' => 'Start with AI, WordPress, or the drag-and-drop builder, or migrate an existing site for free.',
			),
			array(
				'title' => 'Customize and publish',
				'text' => 'Edit your content, connect professional email, and publish in just a few steps.',
			),
			array(
				'title' => 'Grow without limits',
				'text' => 'Track performance, use built-in AI tools, and scale resources as your traffic grows.',
			),
		);
	}
}

if (!function_exists('student_landing_default_socials')) {
	function student_landing_default_socials()
	{
		return array(
			array('label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in', 'url' => 'https://www.linkedin.com/company/hostinger-international/'),
			array('label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'url' => 'https://www.instagram.com/hostinger_global/'),
			array('label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'url' => 'https://www.facebook.com/Hostinger/'),
			array('label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'url' => 'https://www.youtube.com/@Hostinger'),
		);
	}
}

if (!function_exists('student_landing_page_location')) {
	function student_landing_page_location()
	{
		return array(
			array(
				array(
					'param' => 'page_template',
					'operator' => '==',
					'value' => 'page-landing.php',
				),
			),
		);
	}
}

if (!function_exists('student_landing_field')) {
	function student_landing_field($key, $label, $name, $type = 'text', $extra = array())
	{
		return array_merge(
			array(
				'key' => $key,
				'label' => $label,
				'name' => $name,
				'type' => $type,
			),
			$extra
		);
	}
}

add_action('acf/init', 'caia_register_student_landing_fields');
function caia_register_student_landing_fields()
{
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key' => 'group_student_landing',
			'title' => 'Hostinger Landing Page',
			'fields' => array(
				student_landing_field('field_student_tab_hero', 'Hero', '', 'tab'),
				student_landing_field('field_student_header_logo', 'Header logo image', 'student_header_logo', 'image', array('return_format' => 'array', 'preview_size' => 'medium', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_header_logo_text', 'Header logo text', 'student_header_logo_text', 'text', array('default_value' => 'HOSTINGER', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_hero_title', 'Hero title', 'student_hero_title', 'textarea', array('rows' => 2, 'default_value' => 'Your website, ready from day one')),
				student_landing_field('field_student_hero_intro', 'Hero intro', 'student_hero_intro', 'textarea', array('rows' => 3, 'default_value' => 'Free domain, email, and SSL included. Build with AI, WordPress, or an easy drag-and-drop builder — fast, secure, and supported 24/7.')),
				student_landing_field('field_student_hero_button_label', 'Hero button label', 'student_hero_button_label', 'text', array('default_value' => 'View plans', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_hero_button_url', 'Hero button URL', 'student_hero_button_url', 'text', array('default_value' => '#student-solutions', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_hero_image', 'Hero image', 'student_hero_image', 'image', array('return_format' => 'array', 'preview_size' => 'medium')),

				student_landing_field('field_student_tab_about', 'About', '', 'tab'),
				student_landing_field('field_student_about_title', 'About title', 'student_about_title', 'text', array('default_value' => 'Everything you need to succeed online')),
				student_landing_field('field_student_about_intro', 'About intro', 'student_about_intro', 'textarea', array('rows' => 2, 'default_value' => 'From your first idea to a growing website, Hostinger makes every step simple.')),
				student_landing_field('field_student_about_cards', 'About cards', 'student_about_cards', 'repeater', array(
					'layout' => 'block',
					'button_label' => 'Add card',
					'sub_fields' => array(
						student_landing_field('field_student_about_card_marker', 'Marker', 'marker', 'text', array('wrapper' => array('width' => '20'))),
						student_landing_field('field_student_about_card_title', 'Title', 'title', 'text', array('wrapper' => array('width' => '40'))),
						student_landing_field('field_student_about_card_text', 'Text', 'text', 'textarea', array('rows' => 2, 'wrapper' => array('width' => '40'))),
					),
				)),

				student_landing_field('field_student_tab_program', 'Program', '', 'tab'),
				student_landing_field('field_student_program_title', 'Program title', 'student_program_title', 'text', array('default_value' => 'Build faster with the power of AI')),
				student_landing_field('field_student_program_intro', 'Program intro', 'student_program_intro', 'textarea', array('rows' => 3, 'default_value' => 'Describe your idea, let AI create the first version, then customize every detail with an intuitive drag-and-drop editor. Hosting, domains, and growth tools are included.')),
				student_landing_field('field_student_program_image', 'Program image', 'student_program_image', 'image', array('return_format' => 'array', 'preview_size' => 'medium')),
				student_landing_field('field_student_benefits_title', 'Benefits panel title', 'student_benefits_title', 'text', array('default_value' => 'One platform. Every tool you need.')),
				student_landing_field('field_student_program_benefits', 'Benefits', 'student_program_benefits', 'repeater', array(
					'layout' => 'table',
					'button_label' => 'Add benefit',
					'sub_fields' => array(
						student_landing_field('field_student_program_benefit_text', 'Text', 'text', 'textarea', array('rows' => 2)),
					),
				)),

				student_landing_field('field_student_tab_testimonials', 'Testimonials', '', 'tab'),
				student_landing_field('field_student_testimonials_title', 'Testimonials title', 'student_testimonials_title', 'textarea', array('rows' => 2, 'default_value' => 'Trusted by millions of users worldwide')),
				student_landing_field('field_student_testimonials', 'Testimonials', 'student_testimonials', 'repeater', array(
					'layout' => 'block',
					'button_label' => 'Add testimonial',
					'sub_fields' => array(
						student_landing_field('field_student_testimonial_image', 'Image', 'image', 'image', array('return_format' => 'array', 'preview_size' => 'medium')),
						student_landing_field('field_student_testimonial_quote', 'Quote', 'quote', 'textarea', array('rows' => 3)),
						student_landing_field('field_student_testimonial_author', 'Author', 'author', 'text', array('wrapper' => array('width' => '50'))),
						student_landing_field('field_student_testimonial_role', 'Role', 'role', 'text', array('wrapper' => array('width' => '50'))),
					),
				)),

				student_landing_field('field_student_tab_start', 'Getting started', '', 'tab'),
				student_landing_field('field_student_start_title', 'Section title', 'student_start_title', 'text', array('default_value' => 'Hosting designed for worry-free growth')),
				student_landing_field('field_student_start_cards', 'Getting started cards', 'student_start_cards', 'repeater', array(
					'layout' => 'block',
					'button_label' => 'Add card',
					'sub_fields' => array(
						student_landing_field('field_student_start_label', 'Label', 'label', 'text', array('wrapper' => array('width' => '25'))),
						student_landing_field('field_student_start_style', 'Style', 'style', 'select', array(
							'choices' => array('calendar' => 'Calendar', 'sky' => 'Sky', 'clock' => 'Clock', 'photo' => 'Photo', 'plain' => 'Plain'),
							'default_value' => 'plain',
							'wrapper' => array('width' => '25'),
						)),
						student_landing_field('field_student_start_title_item', 'Title', 'title', 'textarea', array('rows' => 2, 'wrapper' => array('width' => '50'))),
						student_landing_field('field_student_start_text', 'Text', 'text', 'textarea', array('rows' => 2, 'wrapper' => array('width' => '50'))),
						student_landing_field('field_student_start_image', 'Image', 'image', 'image', array('return_format' => 'array', 'preview_size' => 'medium', 'wrapper' => array('width' => '50'))),
					),
				)),

				student_landing_field('field_student_tab_events', 'Events', '', 'tab'),
				student_landing_field('field_student_events_title', 'Events title', 'student_events_title', 'textarea', array('rows' => 2, 'default_value' => 'A solution for every idea')),
				student_landing_field('field_student_events_intro', 'Events intro', 'student_events_intro', 'textarea', array('rows' => 2, 'default_value' => 'Start small, scale easily, and pay only for what your project needs.')),
				student_landing_field('field_student_events', 'Events', 'student_events', 'repeater', array(
					'layout' => 'table',
					'button_label' => 'Add event',
					'sub_fields' => array(
						student_landing_field('field_student_event_date', 'Date', 'date', 'text'),
						student_landing_field('field_student_event_time', 'Time', 'time', 'text'),
						student_landing_field('field_student_event_badge', 'Badge', 'badge', 'text'),
						student_landing_field('field_student_event_location', 'Location', 'location', 'text'),
					),
				)),

				student_landing_field('field_student_tab_journey', 'Journey', '', 'tab'),
				student_landing_field('field_student_journey_title', 'Journey title', 'student_journey_title', 'text', array('default_value' => 'Launch your website in 5 simple steps')),
				student_landing_field('field_student_journey_intro', 'Journey intro', 'student_journey_intro', 'textarea', array('rows' => 2, 'default_value' => 'No technical experience required. Hostinger guides you from choosing a plan to welcoming your first visitors.')),
				student_landing_field('field_student_journey_steps', 'Journey steps', 'student_journey_steps', 'repeater', array(
					'layout' => 'block',
					'button_label' => 'Add step',
					'sub_fields' => array(
						student_landing_field('field_student_journey_step_title', 'Title', 'title', 'text', array('wrapper' => array('width' => '35'))),
						student_landing_field('field_student_journey_step_text', 'Text', 'text', 'textarea', array('rows' => 4, 'wrapper' => array('width' => '65'))),
					),
				)),

				student_landing_field('field_student_tab_footer', 'Footer', '', 'tab'),
				student_landing_field('field_student_footer_logo', 'Footer logo image', 'student_footer_logo', 'image', array('return_format' => 'array', 'preview_size' => 'medium', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_footer_logo_text', 'Footer logo text', 'student_footer_logo_text', 'text', array('default_value' => 'HOSTINGER', 'wrapper' => array('width' => '50'))),
				student_landing_field('field_student_social_links', 'Social links', 'student_social_links', 'repeater', array(
					'layout' => 'table',
					'button_label' => 'Add social link',
					'sub_fields' => array(
						student_landing_field('field_student_social_label', 'Label', 'label', 'text'),
						student_landing_field('field_student_social_icon', 'Font Awesome class', 'icon', 'text'),
						student_landing_field('field_student_social_url', 'URL', 'url', 'text'),
					),
				)),
				student_landing_field('field_student_footer_legal', 'Footer legal text', 'student_footer_legal', 'textarea', array('rows' => 4, 'default_value' => 'Hostinger provides fast, secure, and easy-to-use web hosting for everyone. Prices and promotions may change. © 2004–2026 Hostinger.')),
			),
			'location' => student_landing_page_location(),
			'menu_order' => 0,
			'position' => 'normal',
			'style' => 'default',
			'label_placement' => 'top',
			'instruction_placement' => 'label',
			'active' => true,
		)
	);
}
