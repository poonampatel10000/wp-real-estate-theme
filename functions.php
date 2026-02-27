<?php
require_once get_template_directory() . '/inc/ajax-handler.php';

function re_enqueue_scripts() {
    wp_enqueue_script(
        'property-filter',
        get_template_directory_uri() . '/js/property-filter.js',
        ['jquery'],
        '1.0',
        true
    );

    wp_localize_script('property-filter', 're_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('re_filter_nonce')
    ]);
}
add_action('wp_enqueue_scripts', 're_enqueue_scripts');