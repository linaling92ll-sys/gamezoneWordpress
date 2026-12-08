<?php
/*
Template Name: Två kolumner med sidopanel
*/
?>

<?php get_header(); ?>

<main class="two-column-page">

    <div class="page-layout">

        <div class="page-main">
            <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
            ?>

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

            <?php
                endwhile;
            endif;
            ?>
        </div>

        <?php get_sidebar(); ?>

    </div>

</main>

<?php get_footer(); ?>