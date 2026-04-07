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
<div class="news-slider-v2">
	<div class="container">
		<div class="news-slider-v2__inner">
			<?php
			if (!empty($title)) {
				echo '<h2 class="news-slider-v2__title">' . $title . '</h2>';
			}

			if (!empty($news)) {
				echo '<div class="news-slider-v2__slider js-news-slider-v2 swiper swiper-same-height">';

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


			echo '<div class="news-slider-v2__bottom-wrapper">';


			echo '<div class="news-slider-v2__navigation-wrapper">
					<div class="news-v2-swiper-button-prev slider-button-prev"></div>
					<div class="news-v2-swiper-button-next slider-button-next"></div>
				</div>';

			if (!empty($link_url) && !empty($link_title)) {
				echo '<a href="' . $link_url . '" class="news-slider-v2__link transparent-btn with-icon">
				' . $link_title . '
				</a>';
			}
			echo '</div>';
			?>
		</div>
	</div>
</div>
