<nav aria-label="Breadcrumb" class="text-sm text-muted max-md:text-xs">
    <ol class="flex flex-wrap items-center gap-2">
        <li><a class="hover:text-accent" href="<?= esc_url(home_url('/')); ?>">Home</a></li>
        <?php if (is_singular('property')): ?>
            <li class="flex items-center gap-2">
                <?= estateflow_icon('chevron-right', 'size-3'); ?>
                <a class="hover:text-accent" href="<?= esc_url(get_post_type_archive_link('property')); ?>">Properties</a>
            </li>
        <?php endif; ?>
        <li class="flex items-center gap-2 font-bold text-primary" aria-current="page">
            <?= estateflow_icon('chevron-right', 'size-3 text-muted'); ?>
            <?= esc_html($args['title'] ?? get_the_title()); ?>
        </li>
    </ol>
</nav>
