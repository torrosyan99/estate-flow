<?php
/*
Template Name: Legal
*/

get_header();
?>

<main class="bg-surface">
    <?php while (have_posts()): the_post(); ?>
        <?php get_template_part('template-parts/components/page-intro', null, [
                'title' => get_the_title(),
                'description' => 'Last updated ' . get_post_datetime(get_the_ID(), 'modified')->format('F j, Y'),
        ]); ?>

        <div class="page-container py-14 max-md:py-8">
            <article class="max-w-200 space-y-4 wrap-anywhere text-muted max-md:text-sm
            [&_h2]:mt-9 [&_h2]:text-2xl [&_h2]:text-primary max-md:[&_h2]:text-xl
            [&_a]:text-accent [&_a]:underline [&_ul]:list-disc [&_ul]:pl-5">
                <?php the_content(); ?>
            </article>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
