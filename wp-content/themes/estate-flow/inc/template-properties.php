<?php
/*
Template Name: Properties
*/

get_header();

global $wp_query;
$properties = is_post_type_archive('property') ? $wp_query : new WP_Query(estateflow_property_query_args() + [
        'paged' => max(1, get_query_var('paged')),
]);
$count = $properties->found_posts;
$total = (int) $properties->max_num_pages;
$current = max(1, (int) get_query_var('paged'));
$offer = sanitize_title(estateflow_query_value('offer_type'));
?>

<main class="bg-surface">
    <?php get_template_part('template-parts/components/page-intro', null, [
            'title' => 'Properties',
            'description' => 'Browse homes for sale and rent in Seattle and across the Eastside.',
    ]); ?>

    <form class="page-container grid items-start gap-7 pt-9 pb-18 lg:grid-cols-[248px_1fr]
    max-md:gap-5 max-md:pt-5 max-md:pb-12" method="get" action="<?= esc_url(get_post_type_archive_link('property')); ?>">
        <aside class="property-filters rounded-2xl border border-line p-4.5 max-md:p-3.5">
            <div class="flex items-center justify-between border-b border-line pb-4 max-md:pb-3">
                <h2 class="flex items-center gap-2 text-base">
                    <?= estateflow_icon('sliders-horizontal', 'size-5 text-accent'); ?>
                    Filters
                </h2>
                <a class="text-xs font-bold text-accent hover:underline"
                   href="<?= esc_url(get_post_type_archive_link('property')); ?>">Reset</a>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 text-sm font-bold min-[375px]:max-lg:grid-cols-2
            max-md:mt-3 max-md:gap-3 max-md:text-xs">
                <?php get_template_part('template-parts/components/filter-select', null, [
                        'name' => 'location',
                        'title' => 'City',
                        'class' => 'grid grid-cols-1 gap-1.5',
                        'icon' => 'map-pin',
                ]); ?>

                <fieldset>
                    <legend class="mb-1.5">Transaction type</legend>
                    <div class="grid h-10.5 grid-cols-3 rounded-button border border-line bg-page p-0.5 max-md:h-9.5">
                        <?php foreach (['' => 'Any', 'for-sale' => 'Buy', 'for-rent' => 'Rent'] as $slug => $label): ?>
                            <label class="relative grid cursor-pointer place-items-center rounded-md text-xs text-muted
                            has-checked:bg-accent/10 has-checked:text-accent has-focus-visible:outline-2">
                                <input class="sr-only" name="offer_type" value="<?= esc_attr($slug); ?>" type="radio"
                                       <?php checked($offer, $slug); ?>>
                                <?= esc_html($label); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <?php get_template_part('template-parts/components/filter-select', null, [
                        'name' => 'rooms',
                        'title' => 'Rooms',
                        'class' => 'grid grid-cols-1 gap-1.5',
                        'icon' => 'bed-double',
                ]); ?>

                <fieldset>
                    <legend class="mb-1.5">Price range</legend>
                    <div class="grid grid-cols-2 gap-2">
                        <?php foreach (['min_price' => 'Min', 'max_price' => 'Max'] as $key => $label): ?>
                            <input class="form-control" name="<?= esc_attr($key); ?>" type="number" min="0" inputmode="numeric"
                                   value="<?= esc_attr(estateflow_query_value($key)); ?>"
                                   placeholder="$ <?= esc_attr($label); ?>" aria-label="<?= esc_attr($label); ?> price">
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <?php get_template_part('template-parts/components/filter-select', null, [
                        'name' => 'kind',
                        'title' => 'Property type',
                        'icon' => 'house',
                        'class' => 'col-span-full grid grid-cols-1 gap-1.5',
                ]); ?>

                <button class="btn col-span-full mt-1 h-10.5 text-sm font-bold max-md:mt-0" type="submit">Apply filters</button>
            </div>
        </aside>

        <div>
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-sm text-muted max-md:mb-3 max-md:text-xs">
                <p>
                    <strong class="text-primary"><?= esc_html(number_format_i18n($count)); ?></strong>
                    <?= $count === 1 ? 'property found' : 'properties found'; ?>
                </p>
                <?php get_template_part('template-parts/components/filter-select', null, [
                        'name' => 'sort',
                        'title' => 'Sort by',
                        'class' => 'property-sort flex items-center gap-2',
                ]); ?>
            </div>

            <?php if ($count): ?>
                <?php get_template_part('template-parts/components/property-grid', null, [
                        'query' => $properties,
                        'class' => 'grid-cols-3 max-xl:grid-cols-2 max-sm:grid-cols-1',
                ]); ?>
                <?php if ($total > 1): ?>
                    <nav aria-label="Properties" class="pagination mt-8 flex flex-wrap justify-center gap-2 max-md:mt-6">
                        <?php if ($current === 1): ?>
                            <span class="page-numbers text-muted/50" aria-hidden="true"><?= estateflow_icon('chevron-left', 'size-4'); ?></span>
                        <?php endif; ?>

                        <?= paginate_links([
                                'total' => $total,
                                'current' => $current,
                                'mid_size' => 1,
                                'prev_text' => estateflow_icon('chevron-left', 'size-4') . '<span class="sr-only">Previous page</span>',
                                'next_text' => estateflow_icon('chevron-right', 'size-4') . '<span class="sr-only">Next page</span>',
                        ]); ?>

                        <?php if ($current === $total): ?>
                            <span class="page-numbers text-muted/50" aria-hidden="true"><?= estateflow_icon('chevron-right', 'size-4'); ?></span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <p class="rounded-2xl bg-page p-6 text-muted">No homes match these filters. Try a different city or price range.</p>
            <?php endif; ?>
        </div>
    </form>
</main>

<?php get_footer(); ?>
