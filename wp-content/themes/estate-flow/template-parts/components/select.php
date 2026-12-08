<?php
$list = $args['list'] ?? [];
$title = $args['title'] ?? '';
$icon = $args['icon'] ?? '';
$name = $args['name'] ?? '';
?>

<div class="select" data-open="false">
    <button class="select__trigger flex items-center gap-2 max-md:min-h-14 max-md:gap-2.5 max-md:px-1" type="button">

        <?php if ($icon) { ?>
            <span class="icon icon-accent max-md:size-8.5 max-md:shrink-0 max-md:rounded-lg max-md:bg-accent/8">
                <?= estateflow_icon($icon, 'size-5 max-md:size-4'); ?>
            </span>
        <?php } ?>
        <span>
                <span class="font-bold block text-sm max-md:text-[13px]"><?= $title ?></span>
                <span class="select__value text-sm text-muted max-md:block max-md:text-xs">
                     <?= $list[0] ?? '' ?>
                </span>
            </span>

        <?= estateflow_icon('chevron-down', 'select__chevron max-md:size-4 max-md:text-muted'); ?>
    </button>
    <div class="select__dropdown">
        <ul class="select__list">
            <?php if (count($list) > 0):
                foreach ($list as $item):
                    ?>

                    <li class="select__item">
                        <button class="select__button" data-value="<?= $item ?>" type="button"><?= $item ?></button>
                    </li>
                <?php endforeach;
            endif; ?>
        </ul>
    </div>
    <input type="hidden" name="<?= $name ?>" value="<?= $list[0] ?? '' ?>"/>
</div>
