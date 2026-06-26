@layout('layouts/master', ['headerClass' => 'header-transparent'])
@section('content')
@while(have_posts())
<?php the_post(); ?>
<?php global $post; ?>
@if(empty(get_field('project.hide_hero_background')))
    <?php $background_type = !empty(get_field('project.hero_background_type')) ? get_field('project.hero_background_type') : 'image'; ?>
    @if('video' == $background_type && get_field('project.hero_background_video'))
        <section class="hero-bg">
            <div class="video-wrap">
                <video class="bg-video" autoplay loop muted playsinline type="video/mp4" src="{{ get_field('project.hero_background_video') }}"></video>
            </div>
        </section>
    @elseif('vimeo' == $background_type && get_field('project.hero_background_vimeo'))
        <section class="hero-bg">
            <div class="iframe-wrap iframe-aspect-ratio-{{ get_field('hero_background_vimeo_video_aspect_ratio') ? get_field('hero_background_vimeo_video_aspect_ratio') : '16-9' }}">
                <iframe class="bg-video" src="https://player.vimeo.com/video/{{ get_field('project.hero_background_vimeo') }}?autoplay=1&loop=1&muted=1&background=1" width="640" height="360" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
            </div>
        </section>
    @elseif('image' == $background_type && get_field('project.hero_background'))
        <section class="hero-bg">
            <div class="img-wrap">
                <div class="img" style="background: url('{{ get_field('project.hero_background') }}') no-repeat 50% 50% / cover;"></div>
            </div>
        </section>
    @endif
@endif
<section class="project-info">
    @if(get_field('project.title'))
        <h1 class="container" data-appear-text>{{ get_field('project.title') }}</h1>
    @endif
    <div class="container">
        @if(get_field('project.content'))
            <div class="content" data-appear-text>
               {{ get_field('project.content') }}
            </div>
        @endif
        <?php
            $is_services_exists = get_field('aside.services_title') || !empty(get_field('aside.services_list'));
            $is_awards_exists = get_field('aside.awards_title') || !empty(get_field('aside.awards_list'));
        ?>
        @if($is_services_exists || $is_awards_exists)
            <div class="aside">
                <div class="inner">
                    @if($is_services_exists)
                        <div class="row {{ $is_awards_exists ? '' : 'one-row' }}" data-appear-text>
                            @if(get_field('aside.services_title'))
                                <strong class="title">{{ get_field('aside.services_title') }}</strong>
                            @endif
                            @if(!empty(get_field('aside.services_list')))
                                <ul>
                                    @foreach(get_field('aside.services_list') as $service)
                                       @if(!empty($service['value']))
                                            <li>{{ $service['value'] }}</li>
                                       @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif
                    @if($is_awards_exists)
                        <div class="row" data-appear-block>
                            @if(get_field('aside.awards_title'))
                                <strong class="title">{{ get_field('aside.awards_title') }}</strong>
                            @endif
                            @if(!empty(get_field('aside.awards_list')))
                                @foreach(get_field('aside.awards_list') as $key => $award)
                                    @if( 1 == $key )
                                        <div class="accordion-active">
                                            <div class="accordion-content">
                                                <div>
                                    @endif
                                    <div class="award" data-appear-text>
                                        @if(!empty($award['title']))
                                            <p>{{ $award['title'] }}</p>
                                        @endif
                                        @if(!empty($award['description']))
                                            <div class="meta">{{ $award['description'] }}</div>
                                        @endif
                                    </div>
                                    @if( 0 != $key && ( $key + 1 ) == count( get_field('aside.awards_list') ) )
                                                    </div>
                                                </div>
                                            <div class="more-row accordion-btn"></div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
<section class="blocks">
    <div class="container" data-appear-text>
        {{ the_content() }}
    </div>
</section>

<?php
    $projects_page = get_page_by_path( 'projects');
    $projects = get_field('projects.list', $projects_page);

    if(empty($projects)) {
        $args = [
            'post_type' => 'project',
            'numberposts' => -1,
        ];

        $projects = get_posts($args);
    }
?>
@if(!empty($projects))
    <section class="products">
        <div class="container">
            <?php $link = option('link_to_all_projects'); ?>
            @if(!empty($link['title']))
                <div class="btn-wrap">
                    <a href="{{ $link['url'] }}" class="u-link" target="{{ $link['target'] }}">{{ $link['title'] }}</a>
                </div>
            @endif
            <?php
                $current_project_key = array_search($post, $projects);

                $favorite_projects = [];
                if($current_project_key !== false){
                    foreach([-2, -1, 1, 2] as $counter) {
                        if(key_exists($current_project_key + $counter, $projects)) {
                            $favorite_projects[] = $projects[$current_project_key + $counter];
                        }
                    }
                }
            ?>

            <div class="row">
                @if(!empty($favorite_projects))
                    @foreach($favorite_projects as $key => $project)
                        @include('partials/project-item', ['item' => $project, 'index' => $key])
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endif

@endwhile
@endsection
