<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_get_document_title(); ?></title>

    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/css/style.css">
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri() ?>/images/favicon.png">
    <?php wp_head(); ?>
</head>

<body>
    <header>
        <a href=""><img src="<?php echo get_template_directory_uri() ?>/images/Logo.png" alt="GAMEZONE" class="logo"></a>
        <nav class="main-nav">
          <?php wp_nav_menu(["theme_locations" => "main-menu"]); ?>
        </nav>
    </header>