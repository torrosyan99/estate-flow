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


}

add_action('customize_register', 'estateflow_customize_register');
