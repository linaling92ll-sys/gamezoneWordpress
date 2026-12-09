<?php get_header(); ?>

<main>
    <section class="single-news">

        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();

                $title = get_the_title();

                $news_images = array(
                    "Nintendo Switch 2" => "news1.avif",
                    "PCIe 5.0" => "news2.png",
                    "gamingutrustning" => "25515185-tecknad-serie-gaming-tillbehor-professionell-gamer-redskap-och-utrustning-overvaka-horlurar-tangentbord-vr-headset-gaming-kringutrustning-vektor-uppsattning-vector.jpg"
                );

                $image_folder = get_template_directory_uri() . "/images/news/";
                $image = "";

                foreach ($news_images as $news_name => $image_name) {
                    if (stripos($title, $news_name) !== false) {
                        $image = $image_folder . $image_name;
                        break;
                    }
                }

                $news_page = get_page_by_path("nyheter");
                ?>

                <article class="news-article">

                    <h1><?php the_title(); ?></h1>

                    <p class="news-date">
                        Publicerad: <?php echo get_the_date(); ?>
                    </p>

                    <?php if ($image) : ?>
                        <div class="news-images">
                            <img src="<?php echo esc_url($image); ?>"
                                 alt="<?php echo esc_attr($title); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="news-content">
                        <?php the_content(); ?>
                    </div>

                    <a href="<?php echo esc_url($news_page ? get_permalink($news_page->ID) : home_url('/')); ?>" class="button">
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