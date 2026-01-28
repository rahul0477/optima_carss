<?php
add_action( 'init', 'register_main_section_post_type' );

function register_main_section_post_type() {

    $labels = array(
        'name'               => 'Main Sections',
        'singular_name'      => 'Main Section',
        'menu_name'          => 'Main Sections',
        'name_admin_bar'     => 'Main Section',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Main Section',
        'new_item'           => 'New Main Section',
        'edit_item'          => 'Edit Main Section',
        'view_item'          => 'View Main Section',
        'all_items'          => 'All Main Sections',
        'search_items'       => 'Search Main Sections',
        'not_found'          => 'No Main Sections found',
        'not_found_in_trash' => 'No Main Sections found in Trash',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-images-alt2',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail', // 👈 Featured Image support
        ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'main-section' ),
        'show_in_rest'       => true, // Gutenberg + REST API
    );

    register_post_type( 'main_section', $args );
}
