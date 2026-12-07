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