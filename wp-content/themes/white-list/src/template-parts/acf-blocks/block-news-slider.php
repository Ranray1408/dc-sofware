<?php



$fields = get_fields();

$title = get_field_value($fields, 'title');
$news = get_field_value($fields, 'news');

$link = get_field_value($fields, 'link');

$link_url = get_field_value($link, 'url');
$link_title = get_field_value($link, 'title');
if (empty($news)) {

    $query = new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
        'fields'         => 'ids',
    ]);

    if ($query->have_posts()) {
        $news = $query->posts;
    }

    wp_reset_postdata();
}

?>
<div class="news-slider">
	<div class="container">
		<div class="news-slider__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="news-slider__title">' . $title . '</h2>';
			}

			if (!empty($news)) {
				echo '<div class="news-slider__slider js-news-slider swiper swiper-same-height breakout-right">';

				echo '<div class="swiper-wrapper">';

				foreach ($news as $post_id) {

					echo '<div class="swiper-slide">';
					echo get_template_part('src/template-parts/post-card', null, [
						'post_id' => $post_id
					]);
					echo '</div>';
				}

				echo '</div>';

				echo '</div>';
			}


			echo '<div class="news-slider__bottom-wrapper">';


			echo '<div class="news-slider__navigation-wrapper">
					<div class="news-swiper-button-prev slider-button-prev"></div>
					<div class="news-swiper-button-next slider-button-next"></div>
				</div>';

			if (!empty($link_url) && !empty($link_title)) {
				echo '<a href="' . $link_url . '" class="news-slider__link transparent-btn with-icon">
				' . $link_title . '
				</a>';
			}
			echo '</div>';
			?>
		</div>
	</div>
</div>
