<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function astra_child_site_logo() {
    if ( function_exists( 'the_custom_logo' ) ) {
        the_custom_logo();
    } else {
        bloginfo('name');
    }
}
