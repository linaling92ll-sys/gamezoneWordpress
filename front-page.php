<?php get_header(); ?>
    
<main>
        <section class="hero">

            <div class="hero-content">
                <p class="hero-label">VÄLKOMMEN TILL GAMEZONE</p>
                <h1>Levla upp<br>ditt spelande!</h1>
                <p>Upptäck de senaste spelen och hitta ditt nästa äventyr på GAMEZONE.</p>

                <a href="<?php echo home_url('/index.php/spel/'); ?>" class="button">Utforska spel</a>
            </div>

            <div class="hero-image">
            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/images/hero/gamingsetup.jpg'); ?>"
                alt="Gamingutrustning hos GAMEZONE">
        </div>
        </section>
        <section class="news-section">
            <h2>Senaste Nytt</h2>

<div class="news-container">

    <?php
    $args = array(
        "post_type" => "post",
        "posts_per_page" => 2,
        "orderby" => "date",
        "order" => "DESC"
    );

    $news = new WP_Query($args);

    $news_images = array(
                "Nintendo Switch" => "news1.avif",
                "PCI" => "news2.png",
                "gamingutrustning" => "25515185-tecknad-serie-gaming-tillbehor-professionell-gamer-redskap-och-utrustning-overvaka-horlurar-tangentbord-vr-headset-gaming-kringutrustning-vektor-uppsattning-vector.jpg"
            );

            $image_folder = get_template_directory_uri() . "/images/news/";

            if ($news->have_posts()) :

                while ($news->have_posts()) :
                    $news->the_post();

                    $title = get_the_title();
                    $image = "";

                    foreach ($news_images as $news_name => $image_name) {
                        if (stripos($title, $news_name) !== false) {
                            $image = $image_folder . $image_name;
                            break;
                        }
                    }
            ?>

                <article class="news-card">

                    <div class="news-images">
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image); ?>"
                                 alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>
                    </div>


    <div class="news-content">

        <h3><?php the_title(); ?></h3>

        <?php the_excerpt(); ?>

        <a href="<?php the_permalink(); ?>" class="button">Läs mer</a>

            </div>

            </article>

                    <?php
                        endwhile;
                        wp_reset_postdata();

                    endif;
                    ?>

                </div>

                <?php $news_page = get_page_by_path("nyheter"); ?>

                <a href="<?php echo esc_url($news_page ? get_permalink($news_page->ID) : home_url('/')); ?>" class="button">
                    Alla nyheter
                </a>

            </section>

            <section class="about-section">

                <h2>Välkommen till GAMEZONE</h2>

                <p>
                    Vi brinner för gaming och vill erbjuda spelare en plats där
                    de kan hitta sina favoritspel och upptäcka nya äventyr.
                    Hos oss finns något för alla typer av gamers!
                </p>

                <?php $about_page = get_page_by_path("om-foretaget"); ?>

                <a href="<?php echo esc_url($about_page ? get_permalink($about_page->ID) : home_url('/')); ?>" class="button">
                    Läs mer om oss
                </a>
        </section>
    </main>

    <?php get_footer(); ?>