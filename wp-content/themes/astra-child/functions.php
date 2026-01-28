<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Load child theme files */
require get_stylesheet_directory() . '/inc/enqueue.php';
require get_stylesheet_directory() . '/inc/setup.php';
require get_stylesheet_directory() . '/inc/helpers.php';

//cpt
require get_stylesheet_directory() . '/inc/cpt/main-section.php';
