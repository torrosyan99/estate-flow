<?php

function estateflow_register_post_types() {
   register_post_type('property',  array(
       'labels' => array(
           'name' => 'Недвижемости',
           'singular_name' => 'Недвижемость',
           'add_new_item'  => 'Добавить недвижемость',
           'edit_item'     => 'Поменять данные',
           'all_items'     => 'Все недвижемости',
       ),
       'public' => true,
       'has_archive' => true,
       'show_in_rest' => true,
       'menu_icon' => 'dashicons-admin-home',
       'rewrite' => [
           'slug' => 'properties',
       ],
       'supports' => [
           'title',
           'editor',
           'thumbnail',
       ],
   ));
};

add_action( 'init', 'estateflow_register_post_types' );