<?php

function estateflow_property_options($taxonomy) {
    $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);

    return is_wp_error($terms) ? [] : wp_list_pluck($terms, 'name', 'slug');
}

function estateflow_filter_options($name) {
    if ($name === 'sort') {
        return ['featured' => 'Featured', 'newest' => 'Newest', 'lowest' => 'Price ↑', 'highest' => 'Price ↓'];
    }

    if ($name === 'kind') {
        return ['' => 'All types'] + estateflow_property_options('property_type');
    }

    if ($name === 'rooms') {
        return ['' => 'Any room count', 1 => '1 bedroom', 2 => '2 bedrooms',
                3 => '3 bedrooms', 4 => '4 bedrooms', 5 => '5+ bedrooms'];
    }

    return ['' => 'All cities'] + estateflow_property_options('property_city');
}

function estateflow_selected_filter($name) {
    $options = estateflow_filter_options($name);
    $value = estateflow_query_value($name);
    if ($name === 'kind' && !$value) {
        $value = estateflow_query_value('property_type');
    }
    $key = array_search($value, $options, true);

    if ($key !== false) {
        return (string) $key;
    }

    return isset($options[$value]) ? $value : array_key_first($options);
}

function estateflow_property_query_args() {
    $tax_query = [];
    $meta_query = [];
    $taxonomies = [
        'property_city' => estateflow_selected_filter('location'),
        'property_offer' => sanitize_title(estateflow_query_value('offer_type')),
        'property_type' => estateflow_selected_filter('kind'),
    ];

    foreach ($taxonomies as $taxonomy => $term) {
        if ($term !== '') {
            $tax_query[] = ['taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => $term];
        }
    }

    $rooms = estateflow_selected_filter('rooms');
    if ($rooms !== '') {
        $meta_query[] = [
            'key' => 'property-bedrooms',
            'value' => $rooms,
            'type' => 'NUMERIC',
            'compare' => $rooms === '5' ? '>=' : '=',
        ];
    }

    foreach (['min_price' => '>=', 'max_price' => '<='] as $key => $comparison) {
        $price = estateflow_query_value($key);
        if (ctype_digit($price)) {
            $meta_query[] = [
                'key' => 'property-price',
                'value' => $price,
                'type' => 'NUMERIC',
                'compare' => $comparison,
            ];
        }
    }

    $sort = estateflow_selected_filter('sort');
    $order = ['date' => 'DESC', 'ID' => 'DESC'];
    if ($sort === 'lowest' || $sort === 'highest') {
        $meta_query['price'] = ['key' => 'property-price', 'type' => 'NUMERIC'];
        $order = ['price' => $sort === 'lowest' ? 'ASC' : 'DESC'] + $order;
    } elseif ($sort !== 'newest') {
        $meta_query[] = [
            'relation' => 'OR',
            'featured' => ['key' => 'featured', 'compare' => 'EXISTS', 'type' => 'NUMERIC'],
            ['key' => 'featured', 'compare' => 'NOT EXISTS'],
        ];
        $order = ['featured' => 'DESC', 'menu_order' => 'ASC', 'ID' => 'ASC'];
    }

    return [
        'post_type' => 'property',
        'posts_per_page' => 6,
        'post_status' => 'publish',
        'tax_query' => $tax_query,
        'meta_query' => $meta_query,
        'orderby' => $order,
    ];
}

function estateflow_filter_properties($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('property') || $query->is_feed()) {
        return;
    }

    foreach (estateflow_property_query_args() as $key => $value) {
        $query->set($key, $value);
    }
}

add_action('pre_get_posts', 'estateflow_filter_properties');

function estateflow_property_menu_classes($classes, $item) {
    if ((is_singular('property') || is_post_type_archive('property'))
            && untrailingslashit($item->url) === untrailingslashit(get_post_type_archive_link('property'))) {
        $classes[] = 'current-menu-item';
    }

    return $classes;
}

add_filter('nav_menu_css_class', 'estateflow_property_menu_classes', 10, 2);
