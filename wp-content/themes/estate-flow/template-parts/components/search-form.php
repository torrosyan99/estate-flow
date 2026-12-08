<form class="flex items-center divide-x divide-line *:px-4 *:first:pl-0 *:last:pr-0
max-md:flex-col max-md:items-stretch max-md:divide-x-0 max-md:*:px-0" method="get" action="properties">
    <div class="flex-1 min-w-0 max-md:flex-none max-md:border-b max-md:border-line">
        <?php get_template_part('template-parts/components/select', null, array(
                'title' => 'Location',
                'icon' => 'map-pin',
                'list' => get_terms(array(
                        'taxonomy' => 'property_city',
                        'hide_empty' => false,
                        'fields' => 'names',
                )),
                'name' => 'location',
        )) ?>
    </div>
    <div class="flex-1 min-w-0 max-md:flex-none max-md:border-b max-md:border-line">
        <?php get_template_part('template-parts/components/select', null, array(
                'title' => "I'm looking to",
                'icon' => 'key-round',
                'list' => get_terms(array(
                        'taxonomy' => 'property_offer',
                        'hide_empty' => false,
                        'fields' => 'names',
                )),
                'name' => 'offer_type',
        )) ?>
    </div>
    <div class="flex-1 min-w-0 max-md:flex-none">
        <?php get_template_part('template-parts/components/select', null, array(
                'title' => "Property type",
                'icon' => 'house',
                'list' => get_terms(array(
                        'taxonomy' => 'property_type',
                        'hide_empty' => false,
                        'fields' => 'names',
                )),
                'name' => 'property_type',
        )) ?>
    </div>
    <div class="max-md:mt-1.5">
        <button class="btn max-md:h-11.5 max-md:w-full max-md:gap-3 max-md:text-sm max-md:font-bold" type="submit">
            <?= estateflow_icon('search', 'size-5 max-md:size-4') ?>
            Search properties
        </button>
    </div>
</form>
