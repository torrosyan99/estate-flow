<div class="rounded-2xl overflow-hidden border border-line relative">
    <?php
    the_post_thumbnail('property-card', array(
            'class' => 'w-full aspect-[12/6] object-cover',
            'loading' => 'lazy',
    ));

    $offers = get_the_terms(get_the_ID(), 'property_offer');
    $offer = !empty($offers) && !is_wp_error($offers) ? $offers[0]->name : 'asd';
    ?>

    <p class="absolute top-4 left-4 p-1 bg-surface text-accent rounded-md font-bold z-2">
        <?=$offer?>
    </p>
    <div class="p-4 space-y-2">
        <p class="text-3xl font-bold  max-md:text-2xl">
            $<?= number_format((float)get_field('property-price')); ?><?= $offer === 'For rent' ?
                    '<span class="text-muted text-base">/mo</span>' : '' ?>
        </p>
        <h5><?php the_title() ?></h5>
        <p class="flex items-center text-muted gap-2">
            <?= estateflow_icon('map-pin', 'size-5 shrink-0') ?>
            <?php the_field('property-address') ?>
        </p>
        <div class="flex gap-6 items-center font-semibold flex-wrap">
            <p class="flex items-center text-muted gap-2">
                <?= estateflow_icon('bed-double', 'size-5 shrink-0') ?>
                <span>
                <?php the_field('property-bedrooms') ?>
                    beds
                </span>
            </p>
            <p class="flex items-center text-muted gap-2">
                <?= estateflow_icon('scan', 'size-5 shrink-0') ?>
                <span>
                <?php the_field('property-area') ?>
                    m<sup>2</sup>
                </span>
            </p>
        </div>
        <div class="h-px mt-4 bg-line"></div>
        <?php get_template_part('template-parts/components/btn-arrow', false, array(
                'class' => 'w-full justify-between mt-4',
                'value' => 'View details',
            'href' => get_permalink(),
        )) ?>
    </div>
</div>