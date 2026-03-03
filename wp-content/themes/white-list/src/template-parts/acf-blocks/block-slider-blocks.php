<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$blocks = get_field_value($fields, 'blocks');

$is_slider = get_field_value($fields, 'is_slider');

$is_slider_class = $is_slider ? 'js-blocks-slider' : 'blocks-grid';
$buttons_class = $is_slider ? '' : 'no-slider';

$svg_arrow = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17 7L7 17M17 7H8M17 7V16" stroke="#CCDBF3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
?>
<section class="slider-blocks" id="slider-blocks">
	<div class="container">
		<div class="slider-blocks__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="slider-blocks__title">' . $title . '</h2>';
			}
			if (!empty($blocks)) {
				echo '<div class="slider-blocks__slider ' . $is_slider_class . ' swiper swiper-same-height">';

				echo '<div class="swiper-wrapper">';

				foreach ($blocks as $block) {

					echo '<div class="swiper-slide slider-blocks__slide">';

					if (!empty($block['title'])) {
						echo '<h3 class="slider-blocks__slide-title">' . $block['title'] . '</h3>';
					}

					if (!empty($block['content'])) {
						echo '<div class="slider-blocks__slide-content">' . $block['content'] . '</div>';
					}

					if (!empty($block['link'])) {
						$link_url = get_field_value($block['link'], 'url');
						$link_title = get_field_value($block['link'], 'title');

						echo '<a href="' . $link_url . '" class="slider-blocks__slide-link">
									' . $link_title . '
									' . $svg_arrow . '
								</a>';
					}

					echo '</div>';
				}

				echo '</div>';

				echo '<div class="slider-blocks__navigation-wrapper ' . $buttons_class . '">
						<div class="blocks-swiper-button-prev slider-button-prev"></div>
						<div class="blocks-swiper-button-next slider-button-next"></div>
					</div>';

				echo '</div>';
			}



			?>
		</div>
	</div>
</section>
