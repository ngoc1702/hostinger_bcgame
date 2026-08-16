<?php
$pid        = get_the_ID();
$logo       = student_landing_get_field('student_header_logo', $pid, null);
$logo_url   = student_landing_image_url($logo);
$logo_alt   = student_landing_image_alt($logo, 'Hostinger');
$logo_text  = student_landing_get_field('student_header_logo_text', $pid, 'HOSTINGER');
$title      = student_landing_get_field('student_hero_title', $pid, 'Your website, ready from day one');
$intro      = student_landing_get_field('student_hero_intro', $pid, 'Free domain, email, and SSL included. Build with AI, WordPress, or an easy drag-and-drop builder — fast, secure, and supported 24/7.');
$button     = student_landing_get_field('student_hero_button_label', $pid, 'View plans');
$button_url = student_landing_get_field('student_hero_button_url', $pid, '#student-solutions');
$image      = student_landing_get_field('student_hero_image', $pid, null);
$image_url  = student_landing_image_url($image, student_landing_default_image('hostinger-hero.png'));
$image_alt  = student_landing_image_alt($image, $title);
?>

<section class="student-hero" id="student-top">
	<div class="student-container student-hero__header">
		<a class="student-brand" href="#student-top" aria-label="<?php echo esc_attr($logo_text); ?>">
			<?php if ($logo_url) : ?>
				<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>">
			<?php else : ?>
				<span><?php echo esc_html($logo_text); ?></span>
			<?php endif; ?>
		</a>
	</div>

	<div class="student-container student-hero__grid">
		<div class="student-hero__copy">
			<span class="student-hero__eyebrow">WEB HOSTING TRUSTED BY MORE THAN 5 MILLION USERS</span>
			<h1><?php echo esc_html($title); ?></h1>
			<p><?php echo esc_html($intro); ?></p>
			<div class="student-hero__price"><small>From only</small><strong>38,900 VND</strong><span>/month</span></div>
			<?php if ($button) : ?>
				<a class="student-button" href="<?php echo esc_url($button_url); ?>">
					<?php echo esc_html($button); ?>
				</a>
			<?php endif; ?>
		</div>

		<div class="student-hero__media">
			<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="eager">
		</div>
	</div>
</section>
