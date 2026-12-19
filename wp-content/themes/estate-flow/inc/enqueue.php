<?php

function estateflow_enqueue_assets() {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('estateflow-main-css', get_theme_file_uri("assets/css/main.css"),
        false, $version, 'all');

    wp_enqueue_script('estateflow-main-js', get_theme_file_uri("assets/js/main.js"), false, $version, true);

    if (is_singular('property') || is_post_type_archive('property')
            || is_page_template(['inc/template-contact.php', 'inc/template-properties.php'])) {
        wp_enqueue_script('estateflow-listings', get_theme_file_uri('assets/js/listings.js'), ['estateflow-main-js'], $version, true);
    }
}


add_action('wp_enqueue_scripts', 'estateflow_enqueue_assets');

function estateflow_admin_scripts($hook) {

    if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }

    if (get_current_screen()->post_type !== 'property') {
        return;
    }
    
    wp_enqueue_media();

    wp_enqueue_script(
        'estateflow-property-gallery',
        get_theme_file_uri('/assets/js/admin/property-gallery.js'),
        ['jquery', 'jquery-ui-sortable'],
        '1.0.0',
        true
    );
}

add_action('admin_enqueue_scripts', 'estateflow_admin_scripts');
