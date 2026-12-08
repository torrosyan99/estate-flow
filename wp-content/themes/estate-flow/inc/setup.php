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
        'header-menu' => esc_html('Header Menu'),
    ));
}

add_action('after_setup_theme', 'estateflow_after_setup_theme');


function estateflow_menu_links($atts, $item, $args) {
    if ($args->theme_location === 'header-menu') {
        $atts['class'] = 'h-20 flex items-center font-semibold text-muted border-y border-y-2 
        border-transparent hover:text-accent hover:border-b-accent  max-md:h-auto max-md:border-none';
    }

    if (in_array('current-menu-item', $item->classes)) {
        $atts['class'] .= ' !text-accent !border-b-accent';
    }

    return $atts;
}
add_filter('nav_menu_link_attributes', 'estateflow_menu_links', 10, 3);

