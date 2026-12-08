<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="relative bg-white max-md:overflow-x-clip">
    <div class="page-container flex justify-between items-center gap-5 max-md:h-20">
        <?php
        if (has_custom_logo()) the_custom_logo();
        else  echo '<h1 style="font-size: 20px">' . get_bloginfo('name') . '</h1>';
        ?>
        <button class="hidden relative w-8 h-6 group  max-md:block "
                id="header-menu-button"
                aria-expanded="false" aria-controls="header-menu" aria-label="Toggle menu">
            <span class="w-full h-px transition-transform
            bg-primary block absolute top-1/2 -translate-y-2 group-aria-expanded:rotate-45 group-aria-expanded:translate-0"></span>
            <span class="w-full h-px transition-[width] bg-primary block absolute top-1/2 group-aria-expanded:w-0"></span>
            <span class="w-full h-px transition-transform
            bg-primary block absolute top-1/2 translate-y-2 group-aria-expanded:-rotate-45 group-aria-expanded:translate-0"></span>
        </button>
        <div
                id="header-menu"
                class="contents z-10  transition-transform max-md:data-[opened=false]:pointer-events-none
                max-md:overflow-y-auto
                max-md:data-[opened=false]:translate-x-full max-md:top-full
        max-md:flex max-md:flex-col max-md:absolute
        max-md:h-[calc(100dvh-80px-var(--wp-admin--admin-bar--height,0px))]
        max-md:inset-x-0 max-md:p-4 max-md:bg-page" data-opened="false">
            <nav aria-label="Header navigation" class="pb-px max-md:pb-0">
                <?php
                wp_nav_menu(array(
                        'theme_location' => 'header-menu',
                        'container' => false,
                        'menu_class' => 'flex items-center gap-4 max-md:flex-col max-md:items-start',

                ))
                ?>
            </nav>
            <?php get_template_part('template-parts/components/btn-agent', false, array(
                    'class' => 'max-md:mt-auto'
            )); ?>
        </div>
    </div>

</header>
</body>
</html>