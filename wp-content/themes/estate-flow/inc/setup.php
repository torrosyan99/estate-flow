<?php

function estateflow_after_setup_theme() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo', array(
        'flex-width'  => true,
        'flex-height' => true,
    ));
    add_theme_support('post-thumbnails');

    add_image_size('property-card', 480, 280, true);

    register_nav_menus(array(
        'menu' => esc_html('Menu'),
    ));
}

add_action('after_setup_theme', 'estateflow_after_setup_theme');




