@layout('layouts/master')

<?php 
$image_id = get_post_thumbnail_id();
$button = get_field('cta_button');
$link = option('single_news_page_link');
?>

@section('content')
    <section class="container single-news">
        <div class="image">
            @if($image_id)
                {{ Helper::image($image_id,'large') }}
            @endif
        </div>
        <div class="news-content">
            <div class="col-left">
                <h1>{{ get_the_title() }}</h1>
                <div class="btn-wrap">
                    @if(!empty($button))
                        <a href="{{ $button['url'] }}" target="{{ $button['target'] }}" class="btn cta">{{ $button['title'] }}</a>
                    @endif
                </div>
            </div>
            <div class="col-right">
                {{ get_field('content') }}
            </div>
        </div>
    </section>
    @if($link)
        <section class="more">
            <a href="{{ $link['url'] }}" class="link-more u-link">{{ $link['title'] }}</a>
        </section>
    @endif
@endsection

