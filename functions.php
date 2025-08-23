<?php
// ...existing code...
// Carga de scripts y estilos
function cgrya_enqueue_scripts() {
    wp_enqueue_style('cgrya-style', get_stylesheet_uri());
    wp_enqueue_style('cgrya-main', get_template_directory_uri() . '/assets/css/main.css', array(), null);
    wp_enqueue_script('cgrya-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'cgrya_enqueue_scripts');
// ...existing code...
