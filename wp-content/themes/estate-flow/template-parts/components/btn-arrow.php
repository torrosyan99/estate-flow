<?php
$href = $args['href'] ?? '';
$class = $args['class'] ?? '';
$value = $args['value'] ?? '';
?>

<a class="<?= esc_attr('btn-arrow ' . $class) ?>" href="<?= esc_url($href); ?>">
    <?= esc_html($value) ?>
    <?= estateflow_icon('arrow-right', 'size-4 shrink-0') ?>
</a>
