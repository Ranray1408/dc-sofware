<?php



$fields = get_fields();
$blocks = get_field_value($fields, 'blocks');


$svg_arrow = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17 7L7 17M17 7H8M17 7V16" stroke="#CCDBF3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
?>
<section class="block-mirror" id="block-mirror">
	<div class="container">
		<div class="block-mirror__inner">
			<?php
			if (!empty($blocks)) :
				foreach ($blocks as $key => $block) : ?>
					<div class="block-mirror__block <?php echo $key % 2 ? 'reverse' : ''; ?>">

						<?php
						if (!empty($block['image'])) {
							echo '<figure class="block-mirror__block-img">
										<img src="' . $block['image'] . '" alt="image">
									</figure>';
						}
						?>

						<div class="block-mirror__block-content-wrapper">
							<?php
							if (!empty($block['title'])) {
								echo '<h2 class="block-mirror__block-title">' . $block['title'] . '</h2>';
							}
							if (!empty($block['subtitle'])) {
								echo '<h3 class="block-mirror__block-subtitle">' . $block['subtitle'] . '</h3>';
							}
							if (!empty($block['content'])) {
								echo '<div class="block-mirror__block-content">' . $block['content'] . '</div>';
							}

							if (!empty($block['link'])) {
								$link_title = get_field_value($block['link'], 'title');
								$link_url = get_field_value($block['link'], 'url');

								echo '<a href="' . $link_url . '" class="block-mirror__block-link">
											' . $link_title . '
											' . $svg_arrow . '
										</a>';
							}
							?>
						</div>
					</div>
			<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>
