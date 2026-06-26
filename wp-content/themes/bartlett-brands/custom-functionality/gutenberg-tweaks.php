<?php

add_action('enqueue_block_editor_assets', function() {
    wp_enqueue_script('custom-gutenberg-filters', get_stylesheet_directory_uri() . '/assets/compiled/js/gutenberg-filters.js', ['wp-edit-post']);
});