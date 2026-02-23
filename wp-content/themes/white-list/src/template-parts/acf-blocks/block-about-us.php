<?php



$fields = get_fields();
$image = get_field_value($fields, 'image');

$title = get_field_value($fields, 'title');
$content = get_field_value($fields, 'content');
$link = get_field_value($fields, 'link');

$link_url = get_field_value($link, 'url');
$link_title = get_field_value($link, 'title');

?>
<section class="about-us" id="about-us">
	<div class="container">
		<div class="about-us__inner">
			<?php
			if (!empty($image)) {
				echo '<figure class="about-us__image">
							<img src="' . $image . '" alt="block image">
						</figure>';
			}
			?>
			<div class="about-us__info-block">
				<?php
				if (!empty($title)) {
					echo '<h2 class="about-us__title">'.$title.'</h2>';
				}

				if (!empty($content)) {
					echo '<div class="about-us__content">' . do_shortcode($content) . '</div>';
				}

				if (!empty($link_url) && !empty($link_title)) {
					echo '<a href="' . $link_url . '" class="about-us__link transparent-btn with-icon">
									' . $link_title . '
							</a>';
				}
				?>
			</div>
		</div>
	</div>
</section>
