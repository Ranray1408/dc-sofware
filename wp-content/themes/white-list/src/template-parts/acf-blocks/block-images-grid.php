<?php


$fields = get_fields();
$images = get_field_value($fields, 'images');
?>
<div class="images-grid">
	<div class="container">
		<div class="images-grid__inner">
			<?php
			foreach ($images as $item) {
				echo '<figure class="images-grid__img">
							<img src="' . $item['image'] . '" alt="image">
						</figure>';
			}
			?>
		</div>
	</div>
</div>
