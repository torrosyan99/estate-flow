<div class="border-y border-line bg-page">
    <div class="page-container pt-7 pb-12 max-md:pt-5 max-md:pb-8">
        <?php get_template_part('template-parts/components/breadcrumbs', null, [
                'title' => $args['title'],
        ]); ?>

        <h1 class="mt-7 text-[64px] max-md:mt-5 max-md:text-[42px]">
            <?= esc_html($args['heading'] ?? $args['title']); ?>
        </h1>
        <p class="mt-4 text-lg text-muted max-md:mt-3 max-md:text-sm">
            <?= esc_html($args['description']); ?>
        </p>
    </div>
</div>
