<?php
function estateflow_icon($name, $class = 'size-5') {
    $url = get_theme_file_uri('/assets/icons/icons.svg');

    return sprintf(
        '<svg class="%s" aria-hidden="true">
            <use href="%s#%s"></use>
        </svg>',
        esc_attr($class),
        esc_url($url),
        esc_attr($name)
    );
}

function estateflow_property_offer() {
    $offers = get_the_terms(get_the_ID(), 'property_offer');

    return $offers && !is_wp_error($offers) ? $offers[0] : null;
}

function estateflow_query_value($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
}
