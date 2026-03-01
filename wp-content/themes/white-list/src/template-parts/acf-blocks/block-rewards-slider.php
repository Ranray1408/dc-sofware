<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$rewards = get_field_value($fields, 'rewards');

?>
<section class="rewards-slider" id="rewards-slider">
	<div class="rewards-slider__inner">
		<?php
		if (!empty($title)) {
			echo '<h2 class="rewards-slider__title">' . $title . '</h2>';
		}
		if (!empty($rewards)) {
			echo '<div class="rewards-slider__slider js-rewards-slider swiper swiper-same-height">';

			echo '<div class="swiper-wrapper">';

			foreach ($rewards as $reward) {

				echo '<div class="swiper-slide rewards-slider__slide">';

				if (!empty($reward['reward'])) {
					echo '<figure class="rewards-slider__slide-image">
								<img src="' . $reward['reward'] . '" alt="reward">
							</figure>';
				}

				if (!empty($reward['title'])) {
					echo '<h3 class="rewards-slider__slide-title">' . $reward['title'] . '</h3>';
				}

				if (!empty($reward['text'])) {
					echo '<div class="rewards-slider__slide-text">' . $reward['text'] . '</div>';
				}

				echo '</div>';
			}

			echo '</div>';

			echo '<div class="rewards-slider__navigation-wrapper">
						<div class="rewards-swiper-button-prev slider-button-prev"></div>
						<div class="rewards-swiper-button-next slider-button-next"></div>
					</div>';

			echo '</div>';
		}



		?>
	</div>
</section>
