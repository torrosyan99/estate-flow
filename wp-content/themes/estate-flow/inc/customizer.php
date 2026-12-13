<?php
function estateflow_customize_register($wp_customize) {
    $wp_customize->add_section('estateflow_buttons', [
        'title' => 'Главные кнопки',
    ]);

    $wp_customize->add_setting('agent_button_text', [
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('agent_button_text', [
        'label' => 'Agent Button Text',
        'section' => 'estateflow_buttons',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('footer_logo', [
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'footer_logo',
            [
                'label' => 'Логотип подвала',
                'section' => 'title_tagline',
                'mime_type' => 'image',
            ]
        )
    );

}

add_action('customize_register', 'estateflow_customize_register');
