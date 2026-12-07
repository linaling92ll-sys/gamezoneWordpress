<?php get_header(); ?>
    
<main>
        <section class="hero">

            <div class="hero-content">
                <p class="hero-label">VÄLKOMMEN TILL GAMEZONE</p>
                <h1>Levla upp<br>ditt spelande!</h1>
                <p>Upptäck de senaste spelen och hitta ditt nästa äventyr på GAMEZONE.</p>

                <a href="spel.html" class="button">Utforska spel</a>
            </div>

            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri() ?>/images/hero/gamingsetup.jpg" alt="Gaming setup med dator och RGB-belysning">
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

                <article class="news-card">
                    <div class="news-images">
                        <img src="<?php echo get_template_directory_uri() ?>/images/games/GTA-VI.jpg" alt="Grand Theft Auto VI">
                        <img src="<?php echo get_template_directory_uri() ?>/images/games/zelda.avif" alt="Zelda-Ocarina of time">
                    </div>
                    <h3>Spännande spelsläpp väntar!</h3>
                    <p>Upptäck kommande spel och äventyr som snart landar i butik.</p>
                </article>

                <article class="news-card">
                    <img src="<?php echo get_template_directory_uri() ?>/images/news/news2.png" alt="Spelkontroll och gaming">
                    <h3>Det senaste inom gaming</h3>
                    <p>Läs om de senaste trenderna och händelserna i spelvärlden.</p>
                </article>
                
            </div>
            <a href="nyheter.html" class="button">Alla nyheter</a>

        </section>
        <section class="about-section">
            <h2>Välkommen till GAMEZONE</h2>
            <p>
                Vi brinner för gaming och vill erbjuda spelare en plats där
                de kan hitta sina favoritspel och upptäcka nya äventyr.
                Hos oss finns något för alla typer av gamers!
            </p>

            <a href="om-oss.html" class="button">Läs mer om oss</a>
        </section>
    </main>

    <?php get_footer(); ?>