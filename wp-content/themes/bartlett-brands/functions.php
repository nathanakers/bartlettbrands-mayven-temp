<?php

require('theme-config.php');

add_action('init', function () {
    $args = [
        'post_type' => 'page',
        'numberposts' => -1,
        'fields' => 'ids',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'views/studio.blade.php'
    ];
    $pages = get_posts($args);

    if(!empty($pages)) {
        foreach($pages as $page) {
            $page_name = get_post_field( 'post_name', $page );
            add_rewrite_rule(
                '^' . $page_name . '/?([^/]+)/?$',
                'index.php?page_id=' . $page . '&popup_id=$matches[1]',
                'top'
            );
        }
    }
}, 10, 0);

add_filter('query_vars', function ($query_vars) {
    $query_vars[] = 'popup_id';
    return $query_vars;
});

add_filter( 'big_image_size_threshold', '__return_false' );
