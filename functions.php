<?php

// Aktivera menyer
add_action("init", "register_my_menus");

function register_my_menus() {
    register_nav_menus(
        array(
            "main-menu" => __("Huvudmeny")
        )
    );
}

// Aktivera dynamisk header bild
add_theme_support("custom-header", [
    "width" => 460,
    "height" => 480,
    "flex-width" => true,
    "flex-height" => true
]);

// Registrera innehållstypen spel.
function register_games_post_type() {

    $args = array(
        "labels"=> array(
            "name" => "Games",
            "singular_name" => "Game",
            "add_new" => "Add New",
            "add_new_item" => "Add New Game",
            "edit_item" => "Edit Game",
            "new_item" => "New Game",
            "view_item" => "View Game",
            "search_items" => "Search Games",
            "not_found" => "No games found",
            "not_found_in_trash" => "No games found in Trash",
            "all_items" => "All Games"
        ),

        "public" => true,
        "menu_icon" => "dashicons-games",
        "supports" => array("title", "editor", "thumbnail", "excerpt"),
        "has_archive" => false,
        "rewrite" => array("slug" => "game")
    );

    register_post_type("game", $args);
}

add_action("init", "register_games_post_type");

// Lägg till prisfält för spel
function add_game_price_meta_box() {
    add_meta_box(
        "game_price",
        "Spelpris",
        "display_game_price",
        "game",
        "normal",
        "high"
    );
}

add_action("add_meta_boxes", "add_game_price_meta_box");

// Visa prisfältet
function display_game_price($post) {
    $price = get_post_meta($post->ID, "_game_price", true);
    ?>

    <label for="game_price">Pris (kr):</label>
    <input type="number" id="game_price" name="game_price"
        value="<?php echo esc_attr($price); ?>">

    <?php
}

// Spara priset
function save_game_price($post_id) {
    if (isset($_POST["game_price"])) {
        update_post_meta(
            $post_id,
            "_game_price",
            sanitize_text_field($_POST["game_price"])
        );
    }
}

add_action("save_post_game", "save_game_price");

// Aktivera stöd för utvalda bilder
add_theme_support("post-thumbnails");

// Registrera widgetområde
function gamezone_widgets_init() {

    register_sidebar(array(
        "name" => "Sidopanel",
        "id" => "sidebar-1",
        "description" => "Widgetområde för GAMEZONE.",
        "before_widget" => '<div class="widget">',
        "after_widget" => '</div>',
        "before_title" => '<h3>',
        "after_title" => '</h3>'
    ));

}

add_action("widgets_init", "gamezone_widgets_init");