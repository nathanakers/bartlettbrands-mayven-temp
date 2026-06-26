<?php
add_filter('wpseo_exclude_from_sitemap_by_post_ids', function ($excluded_posts) {
    $external_posts = get_posts([
        'post_type' => 'post', 
        'meta_key' => 'external_post',
        'meta_value' => 1,
        'fields' => 'ids',
        'posts_per_page' => -1
    ]);

    return array_merge($excluded_posts, $external_posts);
});