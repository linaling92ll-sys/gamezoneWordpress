<?php get_header(); ?>

<main>

    <section class="games-intro">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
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

            $game_images = array(
                "Cyberpunk 2077" => "Cyberpunk2077.png",
                "GTA VI" => "GTA-VI.jpg",
                "Red Dead Redemption 2" => "red-dead-redemption.webp",
                "Super Mario Odyssey" => "super-mario-odyssey.png",
                "Zelda" => "zelda.avif"
            );

            if ($games->have_posts()) :

                while ($games->have_posts()) :
                    $games->the_post();

                    $price = get_post_meta(get_the_ID(), "_game_price", true);
                    $title = get_the_title();
                    $image_folder = get_template_directory_uri() . "/images/games/";

                    $image = "";

                    foreach ($game_images as $game_name => $image_name) {
                        if (stripos($title, $game_name) !== false) {
                            $image = $image_folder . $image_name;
                            break;
                        }
                    }
                    ?>

                    <article class="game-card">

                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image); ?>"
                                 alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>

                        <div class="game-info">

                            <h3><?php the_title(); ?></h3>

                            <div class="game-description">
                                <?php the_content(); ?>
                            </div>

                            <?php if ($price !== "") : ?>
                                <p class="price">
                                    <?php echo esc_html($price); ?> kr
                                </p>
                            <?php endif; ?>

                        </div>

                    </article>

                <?php endwhile;

                wp_reset_postdata();

            else :
                echo "<p>Det finns inga spel att visa ännu.</p>";
            endif;
            ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>