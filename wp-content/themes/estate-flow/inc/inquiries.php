<?php

function estateflow_inquiry_topics() {
    return [
        'buy' => 'Buy a home',
        'sell' => 'Sell a property',
        'rent' => 'Find a rental',
        'other' => 'Other',
    ];
}

function estateflow_send_inquiry() {
    $fields = [];
    foreach (['page_id', 'inquiry_nonce', 'name', 'last_name', 'email', 'topic', 'message'] as $field) {
        $fields[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? wp_unslash($_POST[$field]) : '';
    }

    $id = absint($fields['page_id']);
    $page = $id ? get_post($id) : null;
    $viewing = $page && $page->post_type === 'property';
    if (!$page || $page->post_status !== 'publish' || post_password_required($page)
            || (!$viewing && get_page_template_slug($page) !== 'inc/template-contact.php')) {
        wp_die('This page is unavailable.', '', ['response' => 404]);
    }

    $name = sanitize_text_field($fields['name']);
    $last_name = sanitize_text_field($fields['last_name']);
    $email = trim($fields['email']);
    $message = sanitize_textarea_field($fields['message']);
    $topic = estateflow_inquiry_topics()[$fields['topic']] ?? '';
    $valid = wp_verify_nonce($fields['inquiry_nonce'], 'estateflow_inquiry_' . $id)
            && $name && is_email($email) && $message && ($viewing || ($last_name && $topic))
            && strlen($name) <= 400 && strlen($last_name) <= 400 && strlen($message) <= 12000;
    $status = 'invalid';

    if ($valid) {
        $recipient = get_field('mail', 'option');
        if (!is_email($recipient)) {
            $recipient = get_option('admin_email');
        }

        $subject = $viewing ? 'Viewing request: ' . sanitize_text_field(get_the_title($page)) : 'Contact: ' . $topic;
        $full_name = $viewing ? $name : $name . ' ' . $last_name;
        $body = $subject . "\n" . get_permalink($page) . "\n\nName: {$full_name}\nEmail: {$email}\n\n{$message}";
        $sent = wp_mail($recipient, $subject, $body, ['Reply-To: ' . $email]);
        $status = $sent ? 'sent' : 'error';
    }

    wp_safe_redirect(add_query_arg('inquiry', $status, get_permalink($page)) . '#inquiry', 303);
    exit;
}

add_action('admin_post_estateflow_inquiry', 'estateflow_send_inquiry');
add_action('admin_post_nopriv_estateflow_inquiry', 'estateflow_send_inquiry');
