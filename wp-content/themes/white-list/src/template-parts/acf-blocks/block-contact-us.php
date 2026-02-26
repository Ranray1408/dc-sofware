<?php



$fields = get_fields();

$title = get_field_value($fields, 'title');
$content = get_field_value($fields, 'content');
$bottom_note = get_field_value($fields, 'bottom_note');
$form_title = get_field_value($fields, 'form_title');
$form_shortcode = get_field_value($fields, 'form_shortcode');
$socials = get_field_value($fields, 'socials');
?>
<section class="contact-us">
	<?php
	echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-2-mob']);
	echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-2']);
	echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-3']);
	?>
	<div class="container">
		<div class="contact-us__inner">
			<div class="contact-us__info-block">
				<?php
				if (!empty($title)) {
					echo '<h2 class="contact-us__title">' . $title . '</h2>';
				}
				if (!empty($content)) {
					echo '<div class="contact-us__content">' . $content . '</div>';
				}
				if (!empty($bottom_note)) {
					echo '<h3 class="contact-us__bottom-note">' . $bottom_note . '</h3>';
				}

				echo '<div class="contact-us__socials-wrapper">';

				if(!empty($socials)) {
					foreach($socials as $item) {
						if(empty($item['icon']) || empty($item['link'])) continue;

						echo '<a href="'.$item['link'].'" target="_blanck" class="contact-us__social-item">
									<img src="'.$item['icon'].'" alt="icon">
								</a>';
					}
				}

				echo '</div>';
				?>
			</div>
			<div class="contact-us__form-wrapper">
				<?php
				if (!empty($form_title)) {
					echo '<h3 class="contact-us__form-title">' . $form_title . '</h3>';
				}
				if (!empty($form_shortcode)) {
					echo do_shortcode($form_shortcode);
				}
				?>
			</div>
		</div>
	</div>
</section>
