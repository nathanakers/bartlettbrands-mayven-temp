@layout('layouts/master')
<?php /* Template Name: Events */ ?>
@section('content')
@while(have_posts())
<?php the_post(); ?>
<div class="container events">
    <div class="head" data-appear-block data-animation-delay="0.05">
        @if(get_field('events.title'))
            <h1>{{ get_field('events.title') }}</h1>
        @endif
        @if(get_field('events.subtitle'))
            <h2>{{ get_field('events.subtitle') }}</h2>
        @endif
    </div>
    <?php $terms = get_field('events.event_type');?>
    @if(!empty($terms))
        @foreach($terms as $term)
            <section class="events-row" data-appear-text>
                @if(!empty(get_field('event_type.image', $term)))
                    {{ Helper::image(get_field('event_type.image', $term), 'large', ['class' => 'logo']) }}
                @endif
                @if(!empty($term->description))
                    <h2>{{ $term->description }}</h2>
                @endif
                <?php
                    $args = [
                        'post_type' => 'event',
                        'posts_per_page' => -1,
                        'orderby' => 'date',
                        'order' => 'asc',
                        'tax_query' => array(
                            array (
                                'taxonomy' => 'event-type',
                                'field' => 'term_id',
                                'terms' => $term->term_id,
                            ),
                        ),
                    ];
                    $events = new WP_Query($args);
                ?>
                @if(!empty($events->posts))
                    <ul class="list" data-appear-block data-animation-delay="0.05">
                        @foreach($events->posts as $event)
                            <li>
                                @if(!empty($event->post_title))
                                    <strong class="title">{{ $event->post_title }}</strong>
                                @endif
                                @if(get_field('event.date_time', $event->ID) || !empty(get_field('event.button', $event->ID)['title']))
                                    <div class="meta">
                                        <?php $date = get_field('event.date_time', $event->ID) ? explode(' ', get_field('event.date_time', $event->ID)) : ''; ?>
                                        @if(!empty($date[0]))
                                            <time datetime="{{ $date[0] }}">{{ date('F j, Y', strtotime($date[0])) }}</time>
                                        @endif
                                        <?php $button = get_field('event.button', $event->ID); ?>
                                        @if(!empty($button['title']))
                                            <a href="{{ $button['url'] }}" target="{{ $button['target'] }}">{{ $button['title'] }}</a>
                                        @endif
                                    </div>
                                @endif
                                <div class="desc">
                                    @if(get_field('event.excerpt', $event->ID))
                                        <p>{{ get_field('event.excerpt', $event->ID) }}</p>
                                    @endif
                                    @if(!get_field('event.disable_details_link', $event->ID))
                                        <a href="{{ get_permalink($event->ID) }}">Details</a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    @endif
</div>
@endwhile
@endsection
