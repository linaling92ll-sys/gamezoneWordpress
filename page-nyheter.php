<?php get_header(); ?>
    <main>
        <section class="news-intro">
            <h1>Senaste nytt inom gaming</h1>

            <p>
                Välkommen till GAMEZONE:s nyhetssida!
                Här kan du läsa om de senaste produkterna,
                tekniken och nyheterna från spelvärlden.
            </p>
        </section>

        <section class="news-section">

            <h2>Gamingnyheter</h2>

            <div class="news-container">

                <?php
    $args = array(
        "post_type" => "post",
        "posts_per_page" => -1,
        "orderby" => "date",
        "order" => "DESC"
    );

    $news = new WP_Query($args);

    if ($news->have_posts()) :
        while ($news->have_posts()) :
            $news->the_post();
    ?>

        <article class="news-card">

            <div class="news-images">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail("large");
                }
                ?>
            </div>

            <div class="news-content">

                <p class="news-date">
                    <?php echo get_the_date(); ?>
                </p>

                <h3><?php the_title(); ?></h3>

                    <?php the_excerpt(); ?>

                <a href="<?php the_permalink(); ?>" class="button">Läs mer</a>

            </div>

        </article>

    <?php
        endwhile;
        wp_reset_postdata();
    else :
    ?>

        <p>Det finns inga nyheter publicerade ännu.</p>

    <?php endif; ?>

            </div>

        </section>

        <section class="news-ending">

            <h2>Håll dig uppdaterad!</h2>

            <p>
                Hos GAMEZONE brinner vi för gaming och den senaste
                tekniken. Besök oss igen för fler nyheter och
                spännande uppdateringar från spelvärlden.
            </p>

            <a href="<?php echo home_url('/spel/'); ?>" class="button">Utforska våra spel</a>

        </section>

    </main>
    <?php get_footer(); ?>