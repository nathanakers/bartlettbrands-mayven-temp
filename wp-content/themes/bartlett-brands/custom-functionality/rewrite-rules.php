<?php

!is_admin() && add_filter('request', function ($query_vars) {

    $postTypeToArchivePage = [
        'event' => 'events',
        'project' => 'projects'
    ];

    foreach ($postTypeToArchivePage as $postType => $pageName)
    {
        if (isset($query_vars['post_type']) && $query_vars['post_type'] == $postType && ( count($query_vars) == 1 || isset($query_vars['preview'])) )
        {
            $query_vars['pagename'] = $pageName;
            $query_vars['post_type'] = 'page';
        }
    }

    return $query_vars;
});
