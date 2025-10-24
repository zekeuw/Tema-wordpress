<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Pagina Principal</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' href='<?php echo get_template_directory_uri(); ?>/style.css'>
    <?php wp_head()?>
</head>
<body>
    <header>
        <div class="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.jpg" alt="Logo"/>
        </div>
        <nav class="main-nav">
            <?php
            $args = array('theme_location' => 'main-menu');
             wp_nav_menu($args); ?>
        </nav>
    </header>