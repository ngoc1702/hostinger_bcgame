<?php
$pid   = get_the_ID();
$title = student_landing_get_field('student_start_title', $pid, 'Hosting designed for worry-free growth');
$cards = student_landing_list('student_start_cards', student_landing_default_start_cards(), $pid);
?>

<section class="student-section student-start" id="student-start">
	<div class="student-container">
		<header class="student-section-heading">
			<h2><?php echo esc_html($title); ?></h2>
		</header>

		<div class="student-start__grid">
			<?php foreach ($cards as $index => $card) : ?>
				<article class="student-start-card">
					<div class="student-start-card__content">
						<div class="student-start-card__icon" aria-hidden="true"><?php echo esc_html($index + 1); ?></div>
						<?php if (!empty($card['label'])) : ?>
							<span><?php echo esc_html($card['label']); ?></span>
						<?php endif; ?>
						<h3><?php echo nl2br(esc_html($card['title'] ?? '')); ?></h3>
						<p><?php echo esc_html($card['text'] ?? ''); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
