<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$demos = get_field_value($fields, 'demos');
$is_slider = get_field_value($fields, 'is_slider');

$count = !empty($demos) ? count($demos) : 0;

$is_slider_class = $is_slider ? 'js-demo-slider' : 'demo-grid';
$buttons_class = $is_slider ? '' : 'no-slider';
?>
<section class="block-demo" id="block-demo">
	<?php echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-5']); ?>
	<div class="container">
		<div class="block-demo__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="block-demo__title">' . $title . '</h2>';
			}
			if (!empty($demos)) {
				echo '<div class="block-demo__slider ' . $is_slider_class . ' swiper swiper-same-height">';

				echo '<div class="swiper-wrapper ' . dinamyc_grid_class(min($count, 4), $is_slider) . '">';

				foreach ($demos as $demo) {

					echo '<div class="swiper-slide block-demo__slide ' . $demo['style'] . '">';

					if (!empty($demo['title'])) {
						echo '<h3 class="block-demo__slide-title">' . $demo['title'] . '</h3>';
					}

					if (!empty($demo['content'])) {
						echo '<div class="block-demo__slide-content">' . $demo['content'] . '</div>';
					}

					if (!empty($demo['link'])) {
						$link_url = get_field_value($demo['link'], 'url');
						$link_title = get_field_value($demo['link'], 'title');

						echo '<a href="' . $link_url . '" class="block-demo__slide-link transparent-btn with-icon">
									' . $link_title . '
								</a>';
					}

					echo '</div>';
				}

				echo '</div>';

				echo '<div class="block-demo__navigation-wrapper ' . $buttons_class . '">
						<div class="demo-swiper-button-prev slider-button-prev"></div>
						<div class="demo-swiper-button-next slider-button-next"></div>
					</div>';

				echo '</div>';
			}



			?>
		</div>
	</div>
</section>
