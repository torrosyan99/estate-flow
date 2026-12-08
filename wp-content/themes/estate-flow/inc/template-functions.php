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