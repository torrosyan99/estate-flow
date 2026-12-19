<?php
$name = $args['name'];
$options = estateflow_filter_options($name);
$selected = estateflow_selected_filter($name);
$list = [$selected => $options[$selected]] + $options;
?>

<div class="filter-select <?= esc_attr($args['class'] ?? ''); ?>" role="group" aria-label="<?= esc_attr($args['title']); ?>">
    <span><?= esc_html($args['title']); ?></span>
    <?php get_template_part('template-parts/components/select', null, [
            'name' => $name,
            'icon' => $args['icon'] ?? '',
            'list' => array_map('esc_attr', array_values($list)),
    ]); ?>
</div>
