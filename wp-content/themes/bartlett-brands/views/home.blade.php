@layout('layouts/master', ['class' => 'home'])
<?php /* Template Name: Home */ ?>
@section('content')
@while(have_posts())
<?php the_post(); ?>

<section class="hero">
    <div class="hero-slider-space">
    @if(!empty(get_field('hero.slider')))
        <div class="hero-slider" data-appear-text="fade-in">
            <div class="slider">
                @foreach(get_field('hero.slider') as $slide)
                <div class="slide">
                    @if(!empty($slide['image']))
                    {{ Helper::image($slide['image'], 'large', ['class' => 'hidden-sm']) }}
                    @endif
                    @if(!empty($slide['mobile_image']))
                    {{ Helper::image($slide['mobile_image'], 'large', ['class' => 'visible-sm']) }}
                    @endif
                </div>
                @endforeach
            </div>
            <div class="scroll-down">
                <a href="#hero-content" class="scroll-to"><img src="{{ asset('images/arrow-down.svg') }}" width="20" alt=""></a>
            </div>
        </div>
    @endif
    </div>
    <div class="container sm">
        <div id="hero-content" class="hero-content">
            <div class="home-logo visible-md" data-appear-block>
                @if(get_field('hero.logo'))
                    <div class="logo">
                        <a href="#">  
                            <div class="logo-img">
                                {{ Helper::image(get_field('hero.logo'), 'medium') }}
                            </div>
                        </a>
                    </div>
                @endif
            </div>
            @if(get_field('hero.description'))
                <div class="text-wrap">
                    <p class="lead-p" data-appear-text>{{ get_field('hero.description') }}</p>
                </div>
            @endif
        </div>
    </div>
</section>
<section class="products">
    <?php
        $projects = get_field('projects.list');

        if(empty($projects)) {
            $args = [
                'post_type' => 'project',
                'posts_per_page' => get_option( 'posts_per_page' ),
            ];
            $projects_query = new WP_Query($args);
            $projects = $projects_query->posts;
        }
    ?>
    <div class="container">
        @if(!empty($projects))
            <div class="row">
                @foreach($projects as $key => $project)
                    @include('partials/project-item', ['item' => $project, 'index' => $key])
                @endforeach
                <?php $link = get_field('projects.link');?>
                @if(!empty($link['title']))
                    <div class="col lg">
                        <div class="product-wrap">
                            <div class="product">
                                <div class="btn-wrap" data-appear-text>
                                    <a href="{{ $link['url'] }}" target="{{ $link['target'] }}" class="u-link">{{ $link['title'] }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
       @endif
    </div>
</section>
<section class="pledge">
    <div class="container sm" data-appear-block>
        <div class="planet">
            @if(!empty(get_field('pledge.image')))
                {{ Helper::image(get_field('pledge.image'),'medium', ['width' => get_field('pledge.image_width')]) }}
            @endif
        </div>
        @if(get_field('pledge.title'))
            <h2>{{ get_field('pledge.title') }}</h2>
        @endif
        <div class="text-wrap">
            @if(get_field('pledge.description'))
                <p class="lead-p">{{ get_field('pledge.description') }}</p>
            @endif

            <?php $link = get_field('pledge.link'); ?>
            @if(!empty($link['title']))
                <a href="{{ $link['url'] }}" target="{{ $link['target'] }}">{{ $link['title'] }}</a>
            @endif
        </div>
    </div>
</section>
@endwhile
@endsection