<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$blocks = get_field_value($fields, 'blocks');
?>

<div class="text-grid">
	<div class="container">
		<div class="text-grid__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="text-grid__title">' . $title . '</h2>';
			}

			if (!empty($blocks)) {
				echo '<div class="text-grid__wrapper">';

				foreach ($blocks as $block) {
					echo '<div class="text-grid__block">';

					echo '<p class="text-grid__big-text">' . $block['big_text'] . '</p>';
					echo '<p class="text-grid__text">' . $block['text'] . '</p>';

					echo '</div>';
				}
				echo '</div>';
			}
			?>
		</div>
	</div>
</div>
