<?php
$classes = $args['class'] ?? '';
?>


<a class="<?= esc_attr('btn-surface ' . $classes); ?>" href="<?= esc_url(home_url('/contact/#inquiry')); ?>">
    <?= esc_html(get_theme_mod('agent_button_text', 'Read More')); ?>
    <?= estateflow_icon('arrow-up-right', 'text-accent size-5'); ?>
</a>
