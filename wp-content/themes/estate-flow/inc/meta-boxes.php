<?php


function estateflow_register_meta_boxes() {
    add_meta_box(
        'property-gallery',
        'Галерея недвижемости',
        'estateflow_property_gallery',
        'property',
        'normal',
        'high'
    );
};

add_action('add_meta_boxes', 'estateflow_register_meta_boxes');
function estateflow_property_gallery($post) {
    $images = get_post_meta($post->ID, 'property-gallery', true);
    $images = is_array($images) ? $images : [];

    wp_nonce_field(
        'estateflow_save_gallery',
        'estateflow_gallery_nonce'
    );
    ?>

    <input
        type="hidden"
        id="property-gallery-ids"
        name="property-gallery-ids"
        value="<?= esc_attr(implode(',', $images)) ?>"
    >

    <div id="property-gallery-preview"
         style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:15px;">

        <?php foreach ($images as $id) : ?>

            <div data-id="<?= esc_attr($id) ?>">
                <?= wp_get_attachment_image($id, 'thumbnail') ?>

                <button type="button" class="button gallery-remove">
                    Удалить
                </button>
            </div>

        <?php endforeach; ?>

    </div>

    <button type="button" id="property-gallery-add" class="button">
        Select Images
    </button>

    <?php
}

function estateflow_save_gallery($post_id) {
    if (
            !isset($_POST['estateflow_gallery_nonce']) ||
            !is_string($_POST['estateflow_gallery_nonce']) ||
            !wp_verify_nonce(
                    sanitize_text_field(wp_unslash($_POST['estateflow_gallery_nonce'])),
                    'estateflow_save_gallery'
            )
    ) {
        return;
    }

    if (
            wp_is_post_autosave($post_id) ||
            wp_is_post_revision($post_id)
    ) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
            isset($_POST['property-gallery-ids']) &&
            is_string($_POST['property-gallery-ids'])
    ) {
        $ids = explode(',', wp_unslash($_POST['property-gallery-ids']));

        $ids = array_map('absint', $ids);
        $ids = array_filter($ids, 'wp_attachment_is_image');
        $ids = array_values(array_unique($ids));

        update_post_meta($post_id, 'property-gallery', $ids);
    }
}

add_action('save_post_property', 'estateflow_save_gallery');