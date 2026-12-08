<?php get_header(); ?>
    <main>
        <section class="games-intro">
            <h2>Hitta ditt nästa äventyr</h2>
            <p>
                Utforska vårt stora utbud av spel. Oavsett om du gillar äventyr, sport, action eller strategi
                så finns det något för alla.
            </p>
        </section>

       <section class="games-section">
    <h2>Våra spel</h2>

    <div class="game-container">

         <?php
    $args = array(
        "post_type" => "game",
        "posts_per_page" => -1,
        "orderby" => "title",
        "order" => "ASC"
    );

    $games = new WP_Query($args);

    if ($games->have_posts()) {
        while ($games->have_posts()) {
            $games->the_post();

            $price = get_post_meta(get_the_ID(), "_game_price", true);
            ?>

            <article class="game-card">

                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail("large"); ?>
                <?php endif; ?>

                <div class="game-info">

                    <h3><?php the_title(); ?></h3>

                    <p><?php the_content(); ?></p>

                    <?php if ($price !== "") : ?>
                        <p class="price">
                            <?php echo esc_html($price); ?> kr
                        </p>
                    <?php endif; ?>

                </div>

            </article>

            <?php
        }

        wp_reset_postdata();

    } else {
        echo "<p>Det finns inga spel att visa ännu.</p>";
    }
    ?>
    </div>
</section>
    </main>
    <?php get_footer(); ?>