@layout('layouts/master', ['class' => 'studio'])
<?php /* Template Name: Studio */ ?>
@section('content')
@while(have_posts())
<?php the_post(); ?>
<div class="container studio">
    @if(get_field('studio.title'))
        <h1 data-appear-text>{{ get_field('studio.title') }}</h1>
    @endif
    <section class="studio-expertise" data-appear-block>
        @if(get_field('expertise.title'))
            <span class="subtitle">{{ get_field('expertise.title') }}</span>
        @endif
        @if(!empty(get_field('expertise.content')))
            {{ get_field('expertise.content') }}
        @endif
    </section>
    <section class="studio-clients" data-appear-block>
        @if(get_field('clients.title'))
            <span class="subtitle">{{ get_field('clients.title') }}</span>
        @endif
        @if(get_field('clients.subtitle'))
            <h2>{{ get_field('clients.subtitle') }}</h2>
        @endif
        @if(!empty(get_field('clients.list')))
            <ul class="col-3">
                @foreach(get_field('clients.list') as $item)
                    @if( !empty($item['link']) && !empty($item['name']) )
                        <li><a href="{{ $item['link'] }}">{{ $item['name'] }}</a></li>
                    @elseif( !empty($item['name'])  )
                        <li>{{ $item['name'] }}</li>
                    @endif
                @endforeach
            </ul>
        @endif
    </section>
    <section class="studio-people" data-page="{{ get_page_uri() }}" data-appear-block>
        @if(get_field('people.title'))
            <span class="subtitle">{{ get_field('people.title') }}</span>
        @endif
        @if(get_field('people.subtitle'))
            <h2>{{ get_field('people.subtitle') }}</h2>
        @endif
        @if(!empty(get_field('people.list')))
            <ul class="list" data-appear-block data-animation-delay="0.07">
                @foreach(get_field('people.list') as $key => $person)
                    <li>
                        <a href="#modal-{{ $key }}" data-modal data-slug="{{ !empty($person['name']) ? '' . sanitize_title(str_replace(' ', '', $person['name'])) : '' }}">
                            @if(!empty($person['avatar']))
                                {{ Helper::image($person['avatar'], 'large') }}
                            @endif
                            @if(!empty($person['name']))
                                <span class="name">{{ $person['name'] }}</span>
                            @endif
                            @if(!empty($person['position']))
                                <span class="title">{{ $person['position'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
    <section class="studio-people" data-page="{{ get_page_uri() }}" data-appear-block>
        @if(get_field('collaborators.title'))
            <span class="subtitle">{{ get_field('collaborators.title') }}</span>
        @endif
        @if(get_field('collaborators.subtitle'))
            <h2>{{ get_field('collaborators.subtitle') }}</h2>
        @endif
        @if(!empty(get_field('collaborators.list')))
            <ul class="list" data-appear-block data-animation-delay="0.07">
                @foreach(get_field('collaborators.list') as $key => $person)
                    <li>
                        <a href="#modal-collab-{{ $key }}" data-modal data-slug="{{ !empty($person['name']) ? '' . sanitize_title(str_replace(' ', '', $person['name'])) : '' }}">
                            @if(!empty($person['avatar']))
                                {{ Helper::image($person['avatar'], 'large') }}
                            @endif
                            @if(!empty($person['name']))
                                <span class="name">{{ $person['name'] }}</span>
                            @endif
                            @if(!empty($person['position']))
                                <span class="title">{{ $person['position'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
    <section class="studio-awards" data-appear-block data-animation-delay="0.07">
        @if(get_field('awards.title'))
            <span class="subtitle">{{ get_field('awards.title') }}</span>
        @endif
        @if(!empty(get_field('awards.list')))
            <ul class="list">
                @foreach(get_field('awards.list') as $award)
                    <li>
                        @if(!empty($award['title']))
                            <span class="title">{{ $award['title'] }}</span>
                        @endif
                        @if(!empty($award['organisation']))
                            <strong class="org">{{ $award['organisation'] }}</strong>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="jobs" data-appear-block data-animation-delay="0.07">
        @if(get_field('jobs.title'))
            <span class="subtitle">{{ get_field('jobs.title') }}</span>
        @endif
        <?php $jobs_link = get_field('jobs.link')?>
        @if($jobs_link)
            <a href="{{ $jobs_link['url'] }}" class="title jobs-title">{{ $jobs_link['title'] }}</a>
        @endif
    </section>
</div>

<?php
    $modals = [
        'people' => get_field('people.list'),
        'collaborators' => get_field('collaborators.list')
    ];
?>

@foreach($modals as $modal_type => $people)
    @if( !empty($people))
        @foreach($people as $key => $person)
            <?php $slug = !empty($person['name']) ? '' . sanitize_title(str_replace(' ', '', $person['name'])) : ''; ?>
            <div class="modal {{ get_query_var('popup_id') == $slug ? 'show' : '' }}" id="modal{{ 'collaborators' == $modal_type ? '-collab' : '' }}-{{ $key }}" data-slug="{{ $slug }}">
                <div class="modal-inner">
                    <div class="modal-box">
                        <a href="#" class="close">
                            <img src="{{ asset('images/close.svg') }}" alt="Close">
                        </a>
                        <div class="head">
                            <div class="left">
                                @if(!empty($person['name']))
                                    <span class="name">{{ $person['name'] }}</span>
                                @endif
                                @if(!empty($person['position']))
                                    <span class="title">{{ $person['position'] }}</span>
                                @endif
                            </div>
                            @if(!empty($person['links']))
                                <ul class="links">
                                    @foreach($person['links'] as $link)
                                        @if(!empty($link['link']['title']))
                                            <li><a href="{{ $link['link']['url'] }}" target="{{ $link['link']['target'] }}">{{ $link['link']['title'] }}</a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if(!empty($person['description']))
                            {{ $person['description'] }}
                        @endif
                        <a href="#" class="close close-bottom">
                            <img src="{{ asset('images/close.svg') }}" alt="Close">
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endforeach

@endwhile
@endsection
