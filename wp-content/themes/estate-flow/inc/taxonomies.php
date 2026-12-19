<?php

function estateflow_register_taxonomies() {
    register_taxonomy('property_type', 'property', array(
        'label' => 'Тип недвижемости',
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ));

    register_taxonomy('property_city', 'property', [
        'label'        => 'Города',
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ]);

    register_taxonomy('property_offer', 'property', [
        'label'        => 'Тип предложения',
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ]);

    register_taxonomy('property_amenity', 'property', [
        'label'        => 'Удобства',
        'hierarchical' => true,
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
    ]);
}


add_action('init', 'estateflow_register_taxonomies');
