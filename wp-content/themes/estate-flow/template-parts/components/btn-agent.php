<?php
$classes = $args['class'] ?? '';
?>


<button class="<?= esc_attr('btn-outline ' . $classes); ?>">
    <?= esc_html(get_theme_mod('agent_button_text', 'Read More')); ?>
    <?= estateflow_icon('arrow-up-right', 'text-accent size-5'); ?>
</button>