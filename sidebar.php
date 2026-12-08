<aside class="sidebar">

    <h2>Senaste nytt</h2>

    <?php
    $args = array(
        "post_type" => "post",
        "posts_per_page" => 3
    );

    $news = new WP_Query($args);

    if ($news->have_posts()) :
        while ($news->have_posts()) :
            $news->the_post();
    ?>

        <div class="sidebar-news">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </div>

    <?php
        endwhile;
        wp_reset_postdata();
    endif;
    ?>

</aside>