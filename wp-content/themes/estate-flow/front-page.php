<?php
get_header();


?>

    <main>
        <section class="relative isolate z-5">
            <div class="relative isolate">
                <?php $property_id = get_field('hero-property');

                echo get_the_post_thumbnail($property_id, 'full', [
                        'class' => 'absolute inset-0 w-full h-full -z-5 object-cover',
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'sizes' => '100vw',
                ]); ?>
                <div class="absolute inset-0 -z-4 bg-linear-to-r from-primary to-transparent"></div>
                <div class="page-container pt-35 pb-60 relative text-white max-md:pt-10 ">
                    <p class="eyebrow"><?= esc_html(get_field('hero-eyebrow')); ?></p>
                    <h1 class="whitespace-pre-line mt-4"><?= esc_html(get_field('hero-title')); ?></h1>
                    <p class="mt-4 max-w-120 text-lg max-md:text-base">
                        <?= esc_html(get_field('hero-description')); ?>
                    </p>
                    <p class="absolute right-5 bottom-25 flex items-center text-sm gap-2
                    bg-primary/70  p-2 border-white border rounded-md">
                        <?= estateflow_icon('map-pin', 'size-5 shrink-0') ?>
                        <?php
                        $cities = get_the_terms($property_id, 'property_city');
                        $address = get_field('property-address', $property_id);

                        echo esc_html($address);
                        ?>
                    </p>
                </div>
            </div>
            <div class="page-container absolute bottom-0 inset-x-0 max-md:relative max-md:-mt-8">
                <div class="py-4 px-8 bg-surface border border-line rounded-2xl translate-y-1/2
                max-md:p-3 max-md:translate-y-0 max-md:shadow-default">
                    <?php get_template_part('template-parts/components/search-form'); ?>
                </div>
            </div>
        </section>

        <section>
            <div class="page-container">
                <div class="flex items-end gap-4 justify-between max-md:flex-col max-md:items-start ">
                    <div>
                        <h2><?php the_field('home-property-title'); ?></h2>
                        <p class="mt-4 text-muted text-lg max-md:text-base"><?php the_field('home-property-text'); ?></p>
                    </div>

                    <?php get_template_part('template-parts/components/btn-arrow', false, array(
                            'value' => get_field('home-property-link-value'),
                            'href' => get_post_type_archive_link('property'),
                    )); ?>

                </div>
                <div class="grid grid-cols-3 gap-5 mt-10 max-md:mt-6 max-lg:grid-cols-2 max-sm:grid-cols-1">
                    <?php
                    $properties = new WP_Query([
                            'post_type' => 'property',
                            'posts_per_page' => 6,
                            'post_status' => 'publish',
                    ]);

                    if ($properties->have_posts()):
                        while ($properties->have_posts()):
                            $properties->the_post();
                            get_template_part('template-parts/components/property-card');
                        endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section>

        </section>
    </main>

<?php

get_footer();
