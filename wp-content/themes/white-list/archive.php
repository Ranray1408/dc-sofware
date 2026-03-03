<?php

get_header();

global $global_options;

$title = get_field_value($global_options, 'blog_title');

$svg_prev = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5 12H19M5 12L11 18M5 12L11 6" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';

$svg_next = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_100861_2333)">
<path d="M5 12H19" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13 18L19 12" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13 6L19 12" stroke="#F2F2F2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_100861_2333">
<rect width="24" height="24" fill="white"/>
</clipPath>
</defs>
</svg>';
?>
<div class="archive-page">
    <div class="container">
        <div class="archive-page__inner">
            <?php
            if (!empty($title)) {
                echo '<h1 class="archive-page__title">' . $title . '</h1>';
            }

            if (have_posts()) :
                echo '<div class="archive-page__grid">';

                while (have_posts()) : the_post();

                    echo get_template_part('src/template-parts/post-card', null, [
                        'post_id' => get_the_ID()
                    ]);

                endwhile;

                echo '</div>';

                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => $svg_prev,
                    'next_text' => $svg_next,
                    'screen_reader_text' => ''
                ]);
            endif;

            ?>
        </div>
    </div>
</div>


<?php get_footer();
