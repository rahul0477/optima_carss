<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function astra_child_enqueue_assets() { 

    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        array('astra-theme-css'),
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'astra-child-custom',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'astra-child-custom-js',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        array('jquery'),
        '1.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_assets' );

add_action('wp_enqueue_scripts', function () {

    // Swiper CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11.0'
    );

    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        '11.0',
        true
    );

    // Custom JS
    wp_enqueue_script(
        'home-js',
        get_stylesheet_directory_uri() . '/assets/js/home.js',
        ['swiper-js'],
        '1.0',
        true
    );
});
