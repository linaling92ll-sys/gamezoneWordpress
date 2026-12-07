<?php get_header(); ?>

<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            ?>

            <section class="page-content">
                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>
            </section>

            <?php
        }
    }
    ?>
</main>

<?php get_footer(); ?>