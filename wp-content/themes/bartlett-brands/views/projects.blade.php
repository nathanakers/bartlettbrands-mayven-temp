@layout('layouts/master')
<?php /* Template Name: Projects */ ?>
@section('content')
@while(have_posts())
<?php the_post(); ?>
<section class="products">
    <div class="container">
        <?php
            $projects = get_field('projects.list');

            if(empty($projects)) {
                $args = [
                    'post_type' => 'project',
                    'posts_per_page' => -1,
                ];
                $projects_query = new WP_Query($args);
                $projects = $projects_query->posts;
            }
        ?>
        @if(!empty($projects))
            <div class="row">
                @foreach($projects as $key => $project)
                    @include('partials/project-item', ['item' => $project, 'index' => $key])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endwhile
@endsection
