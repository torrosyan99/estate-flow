<footer class="bg-footer pt-10 text-page max-md:pt-7">
    <div class="page-container">
        <div class="grid grid-cols-1 gap-x-4 gap-y-5 text-sm
        min-[375px]:max-md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:grid-cols-3 md:gap-x-6 lg:gap-x-10">
            <div class="max-md:col-span-full max-md:border-b max-md:border-white/10 max-md:pb-5">
                <?php $logo_id = get_theme_mod('footer_logo'); ?>
                <a class="inline-block align-top" href="<?= esc_url(home_url('/')); ?>">
                    <?php
                    echo wp_get_attachment_image($logo_id, 'full', false, [
                            'class' => 'h-auto w-40.5 max-md:w-37',
                            "alt" => 'EstateFlow',
                            'loading' => 'lazy',
                    ]) ?>
                </a>
                <p class="mt-3 max-w-72 leading-6 text-page/75">
                    <?php the_field('footer-description', 'option'); ?>
                </p>
            </div>

            <nav class="md:border-l md:border-white/10 md:pl-6 lg:pl-9" aria-label="Footer navigation">
                <h5 class="mb-2.5 text-base">Explore</h5>
                <?php
                wp_nav_menu(array(
                        'theme_location' => 'menu',
                        'container' => false,
                        'menu_class' => 'grid max-w-58 gap-x-4 gap-y-2 wrap-anywhere text-page/75
                        md:grid-cols-2 max-[375px]:grid-cols-2 [&_a]:hover:text-surface'
                ))
                ?>
            </nav>

            <div class="md:border-l md:border-white/10 md:pl-6 lg:pl-9">
                <h5 class="mb-2.5 text-base">Get in touch</h5>
                <ul class="flex flex-col gap-2 wrap-anywhere text-page/75 [&_a]:hover:text-surface">
                    <?php
                    $phone = get_field('phone-number', 'option');
                    $email = get_field('mail', 'option');
                    $address = get_field('address', 'option');
                    if (!empty($email)) : ?>
                        <li>
                            <a class="inline-flex items-start gap-2"
                               href="mailto:<?= esc_attr($email) ?>">
                                <?= estateflow_icon('mail', 'mt-0.5 size-4 shrink-0 text-[#97b6dc]'); ?>
                                <?= esc_html($email); ?>
                            </a>
                        </li> <?php endif;
                    if (!empty($phone)) : ?>
                        <li>
                            <a class="inline-flex items-start gap-2"
                               href="tel:<?= esc_attr('+1' . preg_replace('/\D/', '', $phone)) ?>">
                                <?= estateflow_icon('phone', 'mt-0.5 size-4 shrink-0 text-[#97b6dc]'); ?>
                                <?= esc_html($phone); ?>
                            </a>
                        </li>
                    <?php endif;
                    if (!empty($address)) : ?>
                        <li class="flex items-start gap-2">
                            <?= estateflow_icon('map-pin', 'mt-0.5 size-4 shrink-0 text-[#97b6dc]'); ?>
                            <?= esc_html($address); ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-white/10
        py-4 text-xs text-page/75 max-md:mt-5">
            <p>&copy; <?= esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>
            <div class="flex flex-wrap items-center gap-2 [&_a]:hover:text-surface">
                <a href="<?= esc_url(get_privacy_policy_url() ?: '#'); ?>">Privacy Policy</a>
                <span aria-hidden="true">&bull;</span>
                <a href="<?= esc_url(home_url('/terms-of-use/')); ?>">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>
<?php
wp_footer();
?>

</body>
</html>
