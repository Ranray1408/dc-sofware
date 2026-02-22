<?php



$fields = get_fields();

$title = get_field_value($fields, 'title');
$slider = get_field_value($fields, 'slider');

?>
<section class="client-slider" id="client-slider">
	<div class="container client-slider__container">
		<div class="client-slider__inner">
			<div class="client-slider__slider-wrapper">
				<?php
				if (!empty($title)) {
					echo '<p class="client-slider__title">' . $title . '</p>';
				}

				echo '<div class="client-slider__client-slider swiper js-client-slider breakout-right">';

				echo '<div class="swiper-wrapper">';

				if (!empty($slider)) {
					foreach ($slider as $slide) {
						if (!empty($slide['logo'])) {

							echo '<div class="swiper-slide">';
							echo '<img src="' . $slide['logo'] . '" alt="client logo">';
							echo '</div>';
						}
					}
				}
				echo '</div>';

				echo '<div class="swiper-pagination"></div>';

				echo '</div>'
				?>
			</div>
			<?php
			if (!empty($image)) {
				echo '<figure class="client-slider__image">
						<img src="' . $image . '" alt="block image">
					</figure>';
			}
			?>
		</div>


	</div>
</section>
