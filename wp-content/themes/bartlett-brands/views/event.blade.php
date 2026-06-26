@layout('layouts/master')

@section('content')
@while(have_posts())
<?php the_post(); ?>
<div class="container event-single">
    <div class="head" data-appear-block>
        <?php $label = get_field('event.label') ? get_field('event.label') . '<br />' : ''; ?>
        @if(get_the_title())
            <h1>{{ $label }}{{ get_the_title() }}</h1>
        @endif
        <ul class="meta">
            <li>
                @if(get_field('event.date_label'))
                    <strong class="title">{{ get_field('event.date_label') }}</strong>
                @endif
                @if(get_field('event.date_time'))
                    <?php list($date, $time) = explode(' ', get_field('event.date_time')); ?>
                    <time datetime="{{ $date }}" class="val">{{ date('F j, Y', strtotime($date)) }}</time>
                @endif
            </li>
            <li>
                @if(get_field('event.time_label'))
                    <strong class="title">{{ get_field('event.time_label') }}</strong>
                @endif
                @if(get_field('event.time'))
                    <time datetime="{{ !empty(get_field('event.date_time')) ? $date . 'T' . $time : '' }}" class="val">{{ get_field('event.time') }}</time>
                @endif
            </li>
            <li>
                @if(get_field('event.location_label'))
                    <strong class="title">{{ get_field('event.location_label') }}</strong>
                @endif
                @if(get_field('event.location'))
                    <address class="val">{{ get_field('event.location') }}</address>
                @endif
            </li>
        </ul>
        <div class="btn-wrap">
            <?php $button = get_field('event.button'); ?>
           @if(!empty($button['title']))
                <a href="{{ $button['url'] }}" target="{{ $button['target'] }}" class="btn cta">{{ $button['title'] }}</a>
           @endif
        </div>
    </div>
    @if(get_field('event.subtitle'))
        <h2>{{ get_field('event.subtitle') }}</h2>
    @endif
    @if(!empty(get_field('event.content_columns')))
        <div class="text-col-2">

            @foreach(get_field('event.content_columns') as $column)
               @if(!empty($column['content']))
                    <div class="{{ 1 == count(get_field('event.content_columns')) ? 'one-col' : 'col' }}">
                        {{ $column['content'] }}
                    </div>
               @endif
            @endforeach
        </div>
    @endif
    <div class="text-center">
        <?php $link = get_field('event.link'); ?>
        @if(!empty($link['title']))
            <a href="{{ $link['url'] }}" target="{{ $link['target'] }}">{{ $link['title'] }}</a>
        @endif
    </div>
</div>
@endwhile
@endsection
