<?php

add_action( 'init', 'register_cpt' );
function register_cpt() {
//custom taxonomy attached to  CPT
    $ReviewName = esc_html__('Ліди', 'liutsko');;
    register_post_type('lids',
        array(
            'labels' => array(
                'name' => $ReviewName,
                'singular_name' => 'lid',
                'add_new' => 'Add New',
                'add_new_item' => 'Add New',
                'edit_item' => 'Edit',
                'new_item' => 'New',
                'all_items' => 'All',
                'view_item' => 'View',
                'search_items' => 'Search',
                'not_found' => 'Not found',
                'not_found_in_trash' => 'No found in Trash',
                'parent_item_colon' => '',
                'menu_name' => $ReviewName
            ),
            'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'page-attributes'),
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-flag',
            'rewrite' => array('slug' => 'lid', 'with_front' => false ),
            'has_archive' => false,
            'hierarchical' => true,
            'show_in_nav_menus' => true,
            'capability_type' => 'page',
            'query_var' => true,
        ));
// flush_rewrite_rules();
}
