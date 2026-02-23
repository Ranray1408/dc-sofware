<?php

$post_id = !empty($args['post_id']) ? $args['post_id'] : null;

if (!$post_id) return '';

$title = get_the_title($post_id);
$thumb = get_the_post_thumbnail_url($post_id);
$exerpt = get_the_excerpt($post_id);
$date = get_the_date('M j, Y', $post_id);

?>

<div class="post-card">
	<?php
	if (!empty($thumb)) {
		echo '<figure class="post-card__img">
				<img src="' . $thumb . '" alt="post thumbnail">
			</figure>';
	}

	echo '<h3 class="post-card__title">' . $title . '</h3>';

	echo '<p class="post-card__excerpt">' . ($exerpt ?? '') . '</p>';

	echo '<p class="post-card__date">'.$date.'</p>';
	?>

</div>
