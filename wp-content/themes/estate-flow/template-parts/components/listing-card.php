<?php
$offer = estateflow_property_offer();
$is_rental = $offer && $offer->slug === 'for-rent';
$price = get_field('property-price');
$address = get_field('property-address');
$bedrooms = get_field('property-bedrooms');
$area = get_field('property-area');
?>

<article class="relative flex flex-col overflow-hidden rounded-2xl border border-line bg-surface">
    <?php the_post_thumbnail('property-card', [
            'class' => 'aspect-12/7 w-full object-cover max-md:aspect-11/6',
    ]); ?>
    <?php if ($offer): ?>
        <p class="absolute top-3 left-3 rounded-md px-2.5 py-1.5 text-xs font-bold
        <?= $is_rental ? 'bg-blue-50 text-accent' : 'bg-surface'; ?>">
            <?= esc_html($offer->name); ?>
        </p>
    <?php endif; ?>

    <div class="flex flex-1 flex-col p-4 text-sm">
        <?php if (is_numeric($price)): ?>
            <p class="text-2xl font-extrabold">
                $<?= esc_html(number_format((float) $price)); ?><?php if ($is_rental): ?><span class="text-xs font-semibold text-muted"> / mo</span><?php endif; ?>
            </p>
        <?php endif; ?>
        <h3 class="mt-1 text-xl"><?php the_title(); ?></h3>
        <?php if ($address): ?>
            <p class="mt-1 flex items-center gap-1.5 text-muted">
                <?= estateflow_icon('map-pin', 'size-4 shrink-0'); ?>
                <?= esc_html($address); ?>
            </p>
        <?php endif; ?>

        <div class="my-3.5 flex flex-wrap items-center gap-5 font-semibold text-muted">
            <?php if (is_numeric($bedrooms)): ?>
                <p class="flex items-center gap-1.5">
                    <?= estateflow_icon('bed-double', 'size-4'); ?>
                    <?= esc_html($bedrooms); ?> <?= (int) $bedrooms === 1 ? 'bed' : 'beds'; ?>
                </p>
            <?php endif; ?>
            <?php if (is_numeric($area)): ?>
                <p class="flex items-center gap-1.5">
                    <?= estateflow_icon('scan', 'size-4'); ?>
                    <?= esc_html($area); ?> m²
                </p>
            <?php endif; ?>
        </div>

        <?php get_template_part('template-parts/components/btn-arrow', null, [
                'class' => 'mt-auto w-full justify-between border-t border-line pt-3 after:absolute after:inset-0',
                'value' => 'View details',
                'href' => get_permalink(),
        ]); ?>
    </div>
</article>
