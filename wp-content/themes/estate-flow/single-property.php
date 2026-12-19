<?php
get_header();
?>

<main class="border-t border-line bg-surface">
    <?php while (have_posts()): the_post();
        $property_id = get_the_ID();
        $offer = estateflow_property_offer();
        $is_rental = $offer && $offer->slug === 'for-rent';
        $address = get_field('property-address');
        $price = get_field('property-price');
        $description = get_field('property_text');
        $amenities = wp_get_post_terms($property_id, 'property_amenity', [
                'orderby' => 'term_id',
        ]);
        $amenity_icons = [
                'landscaped-garden' => 'trees',
                'stone-fireplace' => 'flame',
                'two-car-garage' => 'car-front',
                'covered-terrace' => 'sun',
                'central-air' => 'wind',
                'chefs-kitchen' => 'cooking-pot',
        ];
        $facts = [
                ['label' => 'Bedrooms', 'value' => get_field('property-bedrooms'), 'icon' => 'bed-double'],
                ['label' => 'Bathrooms', 'value' => get_field('property-bathroom'), 'icon' => 'bath'],
                ['label' => 'Interior area', 'value' => get_field('property-area'), 'icon' => 'scan', 'unit' => ' m²'],
                ['label' => 'Year built', 'value' => get_field('property-year-built'), 'icon' => 'house'],
        ];
        $facts = array_filter($facts, static fn($fact) => is_numeric($fact['value']));
        ?>

        <div class="page-container pt-6 pb-17 max-md:pt-4 max-md:pb-12">
            <?php get_template_part('template-parts/components/breadcrumbs'); ?>

            <div class="mt-6 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 max-md:mt-5 max-md:flex-col max-md:items-start">
                <div>
                    <?php if ($offer): ?>
                        <p class="inline-block rounded-sm bg-accent/10 px-2.5 py-1.5 text-xs font-bold text-accent">
                            <?= esc_html($offer->name); ?>
                        </p>
                    <?php endif; ?>
                    <h1 class="mt-4 text-[54px] max-md:mt-2.5 max-md:text-4xl"><?php the_title(); ?></h1>
                    <?php if ($address): ?>
                        <p class="mt-3 flex items-center gap-2 text-muted max-md:mt-2 max-md:text-sm">
                            <?= estateflow_icon('map-pin', 'size-5 shrink-0 text-accent'); ?>
                            <?= esc_html($address); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if (is_numeric($price)): ?>
                    <div class="text-right max-md:flex max-md:items-center max-md:gap-2.5">
                        <p class="text-sm text-muted max-md:text-xs"><?= $is_rental ? 'Monthly rent' : 'Asking price'; ?></p>
                        <p class="text-4xl font-extrabold max-md:text-[26px]">
                            $<?= esc_html(number_format((float) $price)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (post_password_required()): ?>
                <div class="mt-8"><?php the_content(); ?></div>
            <?php else: ?>
                <?php
                $cover_id = get_post_thumbnail_id();
                $gallery_ids = (array) get_post_meta(get_the_ID(), 'property-gallery', true);
                $photo_ids = array_unique(array_map('absint', array_merge([$cover_id], $gallery_ids)));
                $photos = [];

                foreach ($photo_ids as $photo_id) {
                    $url = wp_get_attachment_image_url($photo_id, 'full');

                    if ($url) {
                        $photos[] = [
                                'id' => $photo_id,
                                'url' => $url,
                                'alt' => get_post_meta($photo_id, '_wp_attachment_image_alt', true),
                        ];
                    }
                }

                $thumbnails = array_slice($photos, 1, 4);
                $gallery_columns = [
                        1 => 'grid-cols-1',
                        2 => 'grid-cols-2',
                        3 => 'grid-cols-3 md:grid-cols-2',
                        4 => 'grid-cols-4 md:grid-cols-2',
                ];
                $photo_count = count($photos);

                if ($photos): ?>
                    <div class="mt-6 overflow-hidden rounded-2xl max-md:mt-4 max-md:rounded-xl"
                         data-property-gallery="<?= esc_attr(wp_json_encode($photos)); ?>">
                        <div class="relative grid gap-1.5 <?= $thumbnails ? 'md:aspect-[1264/454] md:grid-cols-[54%_1fr]' : ''; ?>">
                            <div class="relative max-md:col-start-1 max-md:row-start-1">
                                <a class="relative block aspect-5/3 <?= $thumbnails ? 'md:absolute md:inset-0 md:aspect-auto' : 'md:aspect-[1264/454]'; ?>"
                                   href="<?= esc_url($photos[0]['url']); ?>" data-photo-index="0" aria-label="View main property photo">
                                    <?= wp_get_attachment_image($photos[0]['id'], 'large', false, [
                                            'class' => 'absolute inset-0 h-full w-full object-cover',
                                            'loading' => 'eager',
                                            'fetchpriority' => 'high',
                                            'sizes' => $thumbnails ? '(max-width: 767px) 100vw, 680px' : '100vw',
                                    ]); ?>
                                </a>
                            </div>

                            <?php if ($thumbnails): ?>
                                <div class="grid gap-1.5 max-md:col-start-1 max-md:row-start-2 <?= esc_attr($gallery_columns[count($thumbnails)]); ?>">
                                    <?php foreach ($thumbnails as $index => $photo): ?>
                                        <a class="relative block aspect-5/4 md:aspect-auto <?= count($thumbnails) === 3 && $index === 2 ? 'md:col-span-2' : ''; ?>"
                                           href="<?= esc_url($photo['url']); ?>" data-photo-index="<?= esc_attr($index + 1); ?>"
                                           aria-label="View property photo <?= esc_attr($index + 2); ?>">
                                            <?= wp_get_attachment_image($photo['id'], 'medium_large', false, [
                                                    'class' => 'absolute inset-0 h-full w-full object-cover',
                                                    'sizes' => '(max-width: 767px) 25vw, 300px',
                                            ]); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($photo_count > 1): ?>
                                <a class="z-1 inline-flex items-center gap-2 rounded-button bg-surface px-3 py-2.5 text-sm font-extrabold
                                hover:bg-page md:absolute md:right-4 md:bottom-4 max-md:col-start-1 max-md:row-start-1
                                max-md:mr-2 max-md:mb-1.5 max-md:self-end max-md:justify-self-end max-md:gap-1 max-md:px-2 max-md:py-2 max-md:text-[10px]"
                                   href="<?= esc_url($photos[0]['url']); ?>" data-photo-index="0">
                                    <?= estateflow_icon('images', 'size-4 text-accent max-md:size-3'); ?>
                                    View all <?= esc_html($photo_count); ?> photos
                                </a>
                            <?php endif; ?>
                        </div>

                        <dialog class="fixed inset-0 m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-240 overflow-auto
                        rounded-2xl bg-surface p-4 text-primary backdrop:bg-footer/85" aria-label="Property photos">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <p class="text-sm font-bold" data-photo-count aria-live="polite"></p>
                                <form method="dialog">
                                    <button class="btn-surface" autofocus>Close</button>
                                </form>
                            </div>
                            <img class="h-[min(66dvh,42rem)] w-full rounded-lg bg-page object-contain" alt="" data-gallery-image>
                            <?php if ($photo_count > 1): ?>
                                <div class="mt-3 flex justify-between gap-3">
                                    <button class="btn-surface" type="button" data-photo-step="-1">
                                        <?= estateflow_icon('chevron-left', 'size-4'); ?>
                                        Previous
                                    </button>
                                    <button class="btn-surface" type="button" data-photo-step="1">
                                        Next
                                        <?= estateflow_icon('chevron-right', 'size-4'); ?>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </dialog>
                    </div>
                <?php endif; ?>

                <div class="mt-8 grid items-start gap-12 lg:grid-cols-[1fr_28%] max-lg:gap-8 max-md:mt-5">
                    <div>
                        <?php if ($facts): ?>
                            <dl class="grid grid-cols-2 overflow-hidden rounded-xl border border-line bg-page md:flex md:divide-x md:divide-line md:py-4">
                                <?php foreach ($facts as $fact): ?>
                                    <div class="flex flex-1 items-center gap-2.5 px-5 max-md:border-l max-md:border-t
                                    max-md:border-line max-md:p-3 max-md:nth-[2n+1]:border-l-0 max-md:nth-[-n+2]:border-t-0">
                                        <?= estateflow_icon($fact['icon'], 'size-5 shrink-0 text-accent'); ?>
                                        <div class="flex flex-col-reverse">
                                            <dt class="text-xs text-muted"><?= esc_html($fact['label']); ?></dt>
                                            <dd class="text-lg font-extrabold max-md:text-base">
                                                <?= esc_html($fact['value'] . ($fact['unit'] ?? '')); ?>
                                            </dd>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        <?php endif; ?>

                        <?php if ($description || trim(get_the_content()) !== ''): ?>
                            <section class="mt-7 pt-0 max-md:mt-5">
                                <h2 class="text-3xl max-md:text-[26px]">About this home</h2>
                                <div class="mt-2.5 space-y-3 text-muted max-md:text-sm">
                                    <?php if ($description): ?>
                                        <?= wpautop(esc_html($description)); ?>
                                    <?php else: ?>
                                        <?php the_content(); ?>
                                    <?php endif; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <?php if ($amenities && !is_wp_error($amenities)): ?>
                            <section class="mt-6 border-t border-line pt-5">
                                <h2 class="text-3xl max-md:text-[26px]">Features &amp; amenities</h2>
                                <ul class="mt-6 grid grid-cols-3 gap-x-3 gap-y-8 text-sm font-semibold
                                max-md:mt-4 max-md:grid-cols-2 max-md:gap-y-4 max-md:text-xs">
                                    <?php foreach ($amenities as $amenity): ?>
                                        <li class="flex items-center gap-2">
                                            <?= estateflow_icon($amenity_icons[$amenity->slug] ?? 'check', 'size-5 shrink-0 text-accent max-md:size-4'); ?>
                                            <?= esc_html($amenity->name); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>
                        <?php endif; ?>
                    </div>

                    <div id="inquiry" class="scroll-mt-5 rounded-2xl border border-line p-6 max-md:p-4.5">
                        <h2 class="text-2xl">Request a viewing</h2>
                        <p class="mt-1 text-sm text-muted">Ask about this home or arrange a private tour.</p>

                        <form class="mt-5 grid gap-3.5 text-sm font-bold max-md:mt-4 max-md:gap-3"
                              action="<?= esc_url(admin_url('admin-post.php')); ?>" method="post">
                            <label class="grid gap-2">
                                Full name
                                <input class="form-control" name="name" type="text" autocomplete="name"
                                       maxlength="100" placeholder="Your name" required>
                            </label>

                            <label class="grid gap-2">
                                Email address
                                <input class="form-control" name="email" type="email" autocomplete="email"
                                       maxlength="254" placeholder="you@example.com" required>
                            </label>

                            <?php get_template_part('template-parts/components/inquiry-fields', null, [
                                    'placeholder' => 'I’m interested in viewing ' . get_the_title() . '.',
                                    'button' => 'Send inquiry',
                            ]); ?>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php
        $similar_properties = new WP_Query([
                'post_type' => 'property',
                'post_status' => 'publish',
                'post__not_in' => [$property_id],
                'posts_per_page' => 3,
                'no_found_rows' => true,
                'tax_query' => $offer ? [[
                        'taxonomy' => 'property_offer',
                        'field' => 'term_id',
                        'terms' => $offer->term_id,
                ]] : [],
        ]);

        if ($similar_properties->have_posts()): ?>
            <section class="section-py bg-page">
                <div class="page-container">
                    <div class="flex items-end justify-between gap-4 max-md:flex-col max-md:items-start">
                        <div>
                            <h2 class="text-[42px] max-md:text-3xl">Similar properties</h2>
                            <p class="mt-3 text-muted max-md:text-sm">
                                <?= $is_rental ? 'More homes for rent in Seattle and the Eastside.' : 'More homes for sale in Seattle and the Eastside.'; ?>
                            </p>
                        </div>
                        <?php get_template_part('template-parts/components/btn-arrow', null, [
                                'value' => 'View all properties',
                                'href' => get_post_type_archive_link('property'),
                        ]); ?>
                    </div>

                    <?php get_template_part('template-parts/components/property-grid', null, [
                            'query' => $similar_properties,
                            'class' => 'mt-9 grid-cols-3 max-lg:grid-cols-2 max-md:mt-6 max-md:grid-cols-1',
                    ]); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
