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

        <article class="game-card">
            <img src="<?php echo get_template_directory_uri() ?>/images/games/Cyberpunk2077.png" alt="Cyberpunk 2077">

            <div class="game-info">
                <h3>Cyberpunk 2077</h3>
                <p>
                    Kliv in i Night City – en enorm framtidsstad fylld av teknik,
                    faror och möjligheter. Skapa din egen karaktär, utforska den
                    öppna världen och kämpa för att bli någon.
                </p>
                <p class="price">299 kr</p>
            </div>
        </article>

        <article class="game-card">
            <img src="<?php echo get_template_directory_uri() ?>/images/games/GTA-VI.jpg" alt="GTA VI">

            <div class="game-info">
                <h3>GTA VI</h3>
                <p>
                    Följ med till soliga Vice City i ett actionfyllt äventyr fyllt
                    av kriminalitet, spänning och oväntade händelser.
                    Spela som Jason och Lucia och utforska den enorma världen
                    Leonida, där varje beslut kan få konsekvenser.
                </p>
                <p class="price">899 kr</p>
            </div>
        </article>

        <article class="game-card">
            <img src="<?php echo get_template_directory_uri() ?>/images/games/red-dead-redemption.webp" alt="Red Dead Redemption 2">

            <div class="game-info">
                <h3>Red Dead Redemption 2</h3>
                <p>
                    Res tillbaka till vilda västern och följ Arthur Morgan och
                    Van der Linde-gänget. Upplev en storslagen berättelse om
                    lojalitet, överlevnad och frihet i en levande och detaljrik värld.
                </p>
                <p class="price">499 kr</p>
            </div>
        </article>

        <article class="game-card">
            <img src="<?php echo get_template_directory_uri() ?>/images/games/super-mario-odyssey.png" alt="Super Mario Odyssey">

            <div class="game-info">
                <h3>Super Mario Odyssey</h3>
                <p>
                    Följ med Mario på ett färgstarkt äventyr genom fantastiska
                    världar. Med hjälp av sin vän Cappy kan Mario ta kontroll
                    över olika föremål och fiender för att lösa problem,
                    besegra motståndare och rädda prinsessan Peach.
                </p>
                <p class="price">599 kr</p>
            </div>
        </article>

    </div>
</section>
    </main>
    <?php get_footer(); ?>