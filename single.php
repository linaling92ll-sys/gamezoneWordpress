<?php get_header(); ?>

<main>
    <section class="single-news">

        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
        ?>

            <article class="news-article">

                <h1><?php the_title(); ?></h1>

                <p class="news-date">
                    Publicerad: <?php echo get_the_date(); ?>
                </p>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="news-images">
                        <?php the_post_thumbnail("large"); ?>
                    </div>
                <?php endif; ?>

                <div class="news-content">
                    <?php the_content(); ?>
                </div>

                <a href="<?php echo home_url('/nyheter/'); ?>" class="button">
                    Tillbaka till nyheter
                </a>

            </article>

        <?php
            endwhile;
        endif;
        ?>

    </section>
</main>

<?php get_footer(); ?>