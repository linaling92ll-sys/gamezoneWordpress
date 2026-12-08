<?php get_header(); ?>
    
<main>
        <section class="hero">

            <div class="hero-content">
                <p class="hero-label">VÄLKOMMEN TILL GAMEZONE</p>
                <h1>Levla upp<br>ditt spelande!</h1>
                <p>Upptäck de senaste spelen och hitta ditt nästa äventyr på GAMEZONE.</p>

                <a href="<?php echo home_url('/spel/'); ?>" class="button">Utforska spel</a>
            </div>

            <div class="hero-image">
                <?php  
                    if(get_header_image()) {
                        ?>
                        <img src="<?php echo get_header_image(); ?>" alt="<?php echo get_bloginfo("name"); ?>">
                        <?php 
                    };
                ?>
            </div>
        </section>
        <section class="news-section">
            <?php
             if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>
                    <h2>
                        <?php the_title(); ?>
                    </h2>
                    <p> 
                        <?php the_content(); ?> 
                    </p>
                    <?php 

                }
             }


            ?>

<div class="news-container">

    <?php
    $args = array(
        "post_type" => "post",
        "posts_per_page" => 2
    );

    $news = new WP_Query($args);

    if ($news->have_posts()) {
        while ($news->have_posts()) {
            $news->the_post();
            ?>

            <article class="news-card">

                <h3><?php the_title(); ?></h3>

                <div class="news-images">
                    <?php the_content(); ?>
                </div>

                <p><?php the_excerpt(); ?></p>

            </article>

            <?php
        }
        wp_reset_postdata();
    }
    ?>

</div>

<a href="<?php echo home_url('/nyheter/'); ?>" class="button">Alla nyheter</a>
                

        </section>
        <section class="about-section">
            <h2>Välkommen till GAMEZONE</h2>
            <p>
                Vi brinner för gaming och vill erbjuda spelare en plats där
                de kan hitta sina favoritspel och upptäcka nya äventyr.
                Hos oss finns något för alla typer av gamers!
            </p>

            <a href="<?php echo home_url('/om-foretaget/') ?>" class="button">Läs mer om oss</a>
        </section>
    </main>

    <?php get_footer(); ?>