<?php
function hola_mundo() {
    echo "Hola Mundo";
}

function noticias_gael_menus_register() {
    register_nav_menus(array(
        "main-menu" => "Menú Principal",
        "footer-menu" => "Menú de Pie de Pagina",
        "latera-menu" => "Menú lateral",
        "legal" => "legal y eso"
        )
    );
}
add_action("after_setup_theme", "noticias_gael_menus_register");
function noticias_gael_scripts_styles() {
    wp_enqueue_style("noticias-gael-style", get_stylesheet_uri(), array(), "1.0", "all");
}

add_action("wp_enqueue_scripts", "noticias_gael_scripts_styles");

?>