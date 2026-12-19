<?php
/*
Template Name: Contact
*/

get_header();

$phone = get_field('phone-number', 'option');
$email = get_field('mail', 'option');
$address = get_field('address', 'option');
$digits = preg_replace('/\D/', '', (string) $phone);
$contacts = [
        'Office' => ['icon' => 'map-pin', 'value' => $address],
        'Email' => ['icon' => 'mail', 'value' => $email, 'href' => 'mailto:' . $email],
        'Phone' => ['icon' => 'phone', 'value' => $phone, 'href' => 'tel:+' . (strlen($digits) === 10 ? '1' : '') . $digits],
];
$hours = [
        'Monday – Friday' => '9:00 am – 6:00 pm',
        'Saturday' => '10:00 am – 4:00 pm',
        'Sunday' => 'By appointment',
];
?>

<main class="bg-surface">
    <?php while (have_posts()): the_post(); ?>
        <?php get_template_part('template-parts/components/page-intro', null, [
                'title' => get_the_title(),
                'heading' => get_the_title() . ' ' . get_bloginfo('name'),
                'description' => 'Talk to our Bellevue team about a property or your next move.',
        ]); ?>

        <div class="page-container pt-13 pb-19 max-md:pt-7 max-md:pb-12">
            <div class="grid items-start gap-7 md:grid-cols-[1fr_55%]">
                <div class="max-w-100 md:pt-3">
                    <h2 class="mb-5 text-4xl max-md:mb-1 max-md:text-3xl">Get in touch</h2>
                    <ul class="flex flex-col divide-y divide-line wrap-anywhere text-sm text-muted">
                        <?php foreach ($contacts as $label => $contact):
                            if (!$contact['value']) {
                                continue;
                            }
                            ?>
                            <li class="flex items-start gap-3.5 py-3.5 last:pb-0 max-md:py-3">
                                <span class="icon size-10.5 shrink-0 rounded-xl bg-accent/10 text-accent">
                                    <?= estateflow_icon($contact['icon']); ?>
                                </span>
                                <div>
                                    <h3 class="mb-0.5 text-base text-primary"><?= esc_html($label); ?></h3>

                                    <?php if (isset($contact['href'])): ?>
                                        <a class="hover:underline" href="<?= esc_url($contact['href']); ?>">
                                            <?= esc_html($contact['value']); ?>
                                        </a>
                                    <?php else: ?>
                                        <?= nl2br(esc_html(preg_replace('/,\s*/', "\n", $address, 1))); ?>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div id="inquiry" class="scroll-mt-5 rounded-2xl border border-line p-7 max-md:p-4.5">
                    <h2 class="text-[28px] max-md:text-2xl">Send us a message</h2>
                    <form class="mt-5 grid gap-3.5 text-sm font-bold max-md:mt-4 max-md:gap-3"
                          action="<?= esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <div class="grid grid-cols-2 gap-3">
                            <label class="grid gap-2">
                                First name
                                <input class="form-control" name="name" type="text" autocomplete="given-name"
                                       maxlength="100" placeholder="Jane" required>
                            </label>
                            <label class="grid gap-2">
                                Last name
                                <input class="form-control" name="last_name" type="text" autocomplete="family-name"
                                       maxlength="100" placeholder="Smith" required>
                            </label>
                        </div>

                        <label class="grid gap-2">
                            Email address
                            <input class="form-control" name="email" type="email" autocomplete="email"
                                   maxlength="254" placeholder="you@example.com" required>
                        </label>

                        <label class="grid gap-2">
                            What can we help with?
                            <span class="relative">
                                <select class="form-control cursor-pointer appearance-none pr-8" name="topic" required>
                                    <option value="">Select a topic</option>
                                    <?php foreach (estateflow_inquiry_topics() as $key => $topic): ?>
                                        <option value="<?= esc_attr($key); ?>"><?= esc_html($topic); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= estateflow_icon('chevron-down', 'pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-muted'); ?>
                            </span>
                        </label>

                        <?php get_template_part('template-parts/components/inquiry-fields', null, [
                                'placeholder' => 'Tell us a little about what you’re looking for.',
                                'button' => 'Send message',
                                'class' => 'md:justify-self-start',
                        ]); ?>
                    </form>
                </div>
            </div>

            <div class="mt-12 grid overflow-hidden rounded-2xl border border-line bg-page md:grid-cols-[64%_1fr] max-md:mt-5">
                <div class="relative isolate overflow-hidden md:min-h-100 max-md:h-61" data-office-map>
                    <img class="absolute inset-0 -z-1 size-full origin-[53%_56%] object-cover motion-safe:transition-transform"
                         src="<?= esc_url(get_theme_file_uri('assets/images/bellevue-map.svg')); ?>"
                         width="860" height="430" loading="lazy" alt="Downtown Bellevue near Main Street">
                    <a class="absolute top-[56%] left-[53%] flex -translate-x-4.5 -translate-y-1/2 items-center gap-1
                    drop-shadow-lg" href="<?= esc_url('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address)); ?>">
                        <span class="icon size-9 rounded-full border-2 border-white bg-accent text-white">
                            <?= estateflow_icon('map-pin'); ?>
                        </span>
                        <span class="rounded-md bg-surface px-2.5 py-1.5 text-xs font-extrabold">
                            <?php bloginfo('name'); ?>
                            <span class="block text-[10px] font-medium text-muted"><?= esc_html(explode(',', $address)[0]); ?></span>
                        </span>
                    </a>

                    <div class="absolute right-3 bottom-3 divide-y divide-line rounded-md bg-surface shadow-default">
                        <?php foreach (['plus' => 'Zoom in', 'minus' => 'Zoom out'] as $icon => $label): ?>
                            <button type="button" class="grid size-7 place-items-center hover:text-accent disabled:opacity-40"
                                    data-zoom="<?= esc_attr($icon); ?>" aria-label="<?= esc_attr($label); ?>">
                                <?= estateflow_icon($icon, 'size-4'); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-7 max-lg:p-5">
                    <span class="icon size-12 rounded-xl bg-accent/10 text-accent">
                        <?= estateflow_icon('clock-3', 'size-6'); ?>
                    </span>
                    <h2 class="mt-3 text-[26px] max-md:text-2xl">Office hours</h2>
                    <dl class="mt-3 text-sm text-muted max-lg:text-xs">
                        <?php foreach ($hours as $day => $time): ?>
                            <div class="flex flex-wrap justify-between gap-1 border-b border-line py-3">
                                <dt><?= esc_html($day); ?></dt>
                                <dd class="font-bold text-primary"><?= esc_html($time); ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                    <p class="mt-4 text-xs text-muted">All hours are Pacific Time.</p>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
