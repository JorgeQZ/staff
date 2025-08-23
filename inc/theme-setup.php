<?php
// Configuración básica del tema
function cgrya_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    register_nav_menus(array(
        'menu-1' => __('Menú Principal', 'cgrya'),
    ));
}
add_action('after_setup_theme', 'cgrya_theme_setup');
