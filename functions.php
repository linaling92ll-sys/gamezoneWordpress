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
        "labels" => array(
            "name" => "Spel",
            "singular_name" => "Spel",
            "add_new" => "Lägg till nytt spel",
            "add_new_item" => "Lägg till nytt spel",
            "edit_item" => "Redigera spel",
            "all_items" => "Alla spel"
        ),

        "public" => true,
        "menu_icon" => "dashicons-games",
        "supports" => array("title", "editor", "thumbnail", "excerpt"),
        "has_archive" => true,
        "rewrite" => array("slug" => "spel")
    );

    register_post_type("game", $args);
}

add_action("init", "register_games_post_type");