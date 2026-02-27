<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$demos = get_field_value($fields, 'demos');

?>
<section class="block-demo" id="block-demo">
	<div class="container">
		<div class="block-demo__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="block-demo__title">' . $title . '</h2>';
			}
			if (!empty($demos)) {
				echo '<div class="block-demo__slider js-demo-slider swiper swiper-same-height">';

				echo '<div class="swiper-wrapper">';

				foreach ($demos as $demo) {

					echo '<div class="swiper-slide block-demo__slide '.$demo['style'].'">';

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

				echo '<div class="block-demo__navigation-wrapper">
						<div class="demo-swiper-button-prev slider-button-prev"></div>
						<div class="demo-swiper-button-next slider-button-next"></div>
					</div>';

				echo '</div>';
			}



			?>
		</div>
	</div>
</section>
