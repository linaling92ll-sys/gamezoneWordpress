<?php
/*
Template Name: Helsida utan sidopanel
*/
?>

<?php get_header(); ?>

<main class="full-width-page">

    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
    ?>

        <section class="page-content">
            <h1><?php the_title(); ?></h1>

            <?php the_content(); ?>
        </section>

    <?php
        endwhile;
    endif;
    ?>

</main>

<?php get_footer(); ?>