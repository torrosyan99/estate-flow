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


                        <?php wp_reset_postdata();
                    endif; ?>
                </div>
            </div>
        </section>

        <section class="bg-surface-muted section-mt section-py">
            <div class="page-container">
                <h2><?php the_field('helping-title'); ?></h2>
                <p class="mt-4 text-muted text-lg max-md:text-base"><?php the_field('helping-text'); ?></p>

                <?php
                $services = get_field('services');

                if ($services && count($services) > 0): ?>
                    <div class="mt-10 grid grid-cols-3 gap-5 max-md:mt-6 max-md:grid-cols-1">
                        <?php foreach ($services as $service): ?>
                            <article
                                    class="flex flex-col rounded-2xl border border-line bg-surface p-6 max-md:p-4">
                            <span class="icon icon-accent">
                                <?= estateflow_icon($service['icon']) ?>
                            </span>
                                <h4 class="mt-4">
                                    <?= esc_html($service['title']) ?>
                                </h4>
                                <p class="mt-2  text-muted max-md:text-sm">
                                    <?= esc_html($service['description']) ?>
                                </p>

                                <?php
                                if (!empty($service['link']) && !empty($service['link-text'])): ?>
                                    <div class="pt-4 mt-auto">
                                        <?php

                                        get_template_part('template-parts/components/btn-arrow', null, [
                                                'value' => $service['link-text'],
                                                'href' => $service['link']
                                        ]); ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="section-py">
            <div class="page-container">
                <div class="grid grid-cols-2 gap-6  max-md:grid-cols-1">

                    <?php $why_us_photo_id = get_field('why-us-photo');
                    echo wp_get_attachment_image($why_us_photo_id, 'medium_large', false, [
                            'class' => 'max-h-112 w-full rounded-2xl object-cover max-md:aspect-2/1 max-md:max-h-none',
                            'loading' => 'lazy',
                    ]);

                    ?>
                    <div>
                        <p class="eyebrow"> <?php the_field('why-us-eyebrow'); ?>  </p>
                        <h3 class="mt-4 whitespace-pre-line"><?php the_field('why-us-title'); ?></h3>

                        <?php
                        $advantages = get_field('why-us-advantages');
                       if($advantages && count($advantages) > 0): ?>
                        <ul class="mt-6 divide-y divide-line border-t border-line">
                            <?php foreach ($advantages as $advantage): ?>
                                <li class="flex gap-3 py-3 last:pb-0">
                                    <span class="icon icon-accent size-10.5 shrink-0 rounded-xl bg-accent/10">
                                        <?= estateflow_icon($advantage['icon']); ?>
                                    </span>
                                    <div>
                                        <h3 class="text-base leading-5"><?= esc_html($advantage['title']); ?></h3>
                                        <p class="mt-1 max-w-132 text-sm leading-[21px] text-muted">
                                            <?= esc_html($advantage['description']); ?>
                                        </p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                       <?php endif; ?>
                    </div>
                </div>

                <div class="section-mt relative isolate flex min-h-51 items-center justify-between gap-6 overflow-hidden
                rounded-2xl bg-[#102b52] p-12 text-surface
                max-md:min-h-0 max-md:flex-col max-md:items-start max-md:gap-5 max-md:p-6">
                    <img class="pointer-events-none absolute -top-3 -right-12 -z-10 h-auto w-128 max-w-none
                         max-md:top-18.5 max-md:-right-30 max-md:w-87.5"
                         src="<?= esc_url(get_theme_file_uri('assets/images/cta-pattern.svg')); ?>"
                         alt="" width="480" height="310" loading="lazy">
                    <div>
                        <h3>
                            <?php  the_field('cta-title'); ?>
                        </h3>
                        <p class="mt-2">
                            <?php  the_field('cta-description'); ?>
                        </p>
                    </div>
                    <?php get_template_part('template-parts/components/btn-agent'); ?>
                </div>
            </div>
        </section>
    </main>

<?php


get_footer();
