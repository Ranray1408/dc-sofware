<?php


$fields = get_fields();

$content = get_field_value($fields, 'content');
$documentation_links = get_field_value($fields, 'documentation_links');

$centered_text = get_field_value($fields, 'centered_text');
$small_container = get_field_value($fields, 'small_container');

$small_container_class = $small_container ? 'small-container' : '';
$centered_text_class = $centered_text ? 'text-center' : '';


$arrow_svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17 7L7 17M17 7H8M17 7V16" stroke="#CCDBF3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>'
?>

<div class="block-content">
	<div class="container">
		<div class="block-content__inner <?php echo $small_container_class; ?>">
			<?php
			if (!empty($content)) {
				echo '<div class="block-content__content '.$centered_text_class.'">' . do_shortcode($content) . '</div>';
			}

			if (!empty($documentation_links)) {
				echo '<div class="block-content__doc-container">';
				foreach ($documentation_links as $block) {
					echo '<div class="block-content__doc-block">';

					foreach ($block['documentation_block'] as $link) {
						$link_title = get_field_value($link['link'], 'title');
						$link_url = get_field_value($link['link'], 'url');

						if (empty($link_url) || empty($link_title)) continue;

						echo '<a href="' . $link_url . '" class="block-content__doc-link">
									' . $link_title . '
									' . $arrow_svg . '
								</a>';
					}

					echo '</div>';
				}
				echo '</div>';
			}
			?>
		</div>
	</div>
</div>
