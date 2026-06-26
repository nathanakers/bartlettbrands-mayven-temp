<?php
/**
* AJAX Endpoint for team filters.
* Post to admin-ajax.php with the action param as "team_filters"
* This can be used as a sample to create other AJAX endpoints in the theme.
* Add as many of these files in the /endpoints/ directory and they will automatically be loaded into your WP site.
*/
$action_param = 'load_more_posts';

add_action( 'wp_ajax_' . $action_param, 'load_more_posts' );
add_action( 'wp_ajax_nopriv_' . $action_param, 'load_more_posts' );

function load_more_posts()
{   

    $displayed = $_POST['displayed'];
    $default_image = $_POST['defaultImage'];
    $regular_news = [];

    $args = [
        'post_type' => 'post',
        'post_status' => 'publish',
        'post__not_in' => $displayed, 
        'posts_per_page' => 9,
        'orderby' => 'date',
        'order' => 'DESC',
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $regular_news[] = [
                'id' => get_the_id()
            ];
        }
        wp_reset_postdata();
    }

    return wp_send_json(
        [
            'status' => 'success',
            'html' => view('partials/posts/xhr/posts', ['regular_news' => $regular_news, 'default_image' => $default_image])->render()
        ]
    );
}