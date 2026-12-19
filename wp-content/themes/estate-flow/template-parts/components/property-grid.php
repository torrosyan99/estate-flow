<?php
$properties = $args['query'];
if (!$properties->have_posts()) {
    return;
}
?>

<div class="grid gap-5 max-md:gap-4 <?= esc_attr($args['class']); ?>">
    <?php while ($properties->have_posts()): $properties->the_post();
        get_template_part('template-parts/components/listing-card');
    endwhile;
    wp_reset_postdata(); ?>
</div>
