<?php



$fields = get_fields();
$title = get_field_value($fields, 'title');
$slides = get_field_value($fields, 'slides');

$svg_arrow = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17 7L7 17M17 7H8M17 7V16" stroke="#CCDBF3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
?>
<div class="fade-slider">
	<?php echo get_template_part('src/template-parts/glow-sphere', null, ['glow_number' => 'glow-6']); ?>
	<div class="container">
		<div class="fade-slider__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="fade-slider__title">' . $title . '</h2>';
			}
			?>

			<div class="fade-slider__slider-buttons-wrapper swiper js-fade-slider-btns">
				<?php
				if (!empty($slides)) {

					echo '<div class="swiper-wrapper">';

					foreach ($slides as $index => $slide) {
						echo '<button data-slide="' . $index . '" class="fade-slider__button js-fade-slider-button swiper-slide">' . $slide['button_text'] . '</button>';
					}

					echo '</div>';
				}
				?>
			</div>

			<div class="fade-slider__slider swiper js-fade-slider">
				<div class="swiper-wrapper">
					<?php
					if (!empty($slides)) {
						foreach ($slides as $slide) {
							echo '<div class="fade-slider__slide swiper-slide">';

							$thumb = $slide['image'];
							$title = $slide['title'];
							$subtitle = $slide['subtitle'];
							$content = $slide['content'];
							$link = $slide['link'];

							if (!empty($thumb)) {
								echo '<figure class="fade-slider__slide-image">
												<img src="' . $thumb . '" alt="">
											</figure>';
							}

							echo '<div class="fade-slider__slide-content-wrapper">';

							if (!empty($title)) {
								echo '<h2 class="fade-slider__slide-title">' . $title . '</h2>';
							}
							if (!empty($subtitle)) {
								echo '<h3 class="fade-slider__slide-subtitle">' . $subtitle . '</h3>';
							}
							if (!empty($content)) {
								echo '<div class="fade-slider__slide-content">' . $content . '</div>';
							}

							if (!empty($link)) {
								$link_title = get_field_value($link, 'title');
								$link_url = get_field_value($link, 'url');

								echo '<a href="' . $link_url . '" class="fade-slider__slide-link">
											' . $link_title . '
											' . $svg_arrow . '
										</a>';
							}

							echo '</div>';

							echo '</div>';
						}
					}
					?>
				</div>
			</div>
		</div>
	</div>
</div>
