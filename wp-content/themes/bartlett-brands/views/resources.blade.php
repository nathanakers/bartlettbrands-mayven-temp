@layout('layouts/master')
<?php /* Template Name: Resources */ ?>
@section('content')
@while(have_posts())
<?php the_post(); ?>
<div class="container resources">
    @if(get_field('resources.title'))
        <h1>{{ get_field('resources.title') }}</h1>
    @endif
    @if(!empty(get_field('resources.boxes')))
        @foreach(get_field('resources.boxes') as $key => $box)
            @if($key == 0 || $key%2 == 0)
                <div class="two-col">
            @endif
            <?php $box_type = !empty($box['box_type']) ? $box['box_type'] : 'box_form' ?>
            <div class="col">
                <div class="box">
                    <div class="body">
                        @if(!empty($box[$box_type]['title']))
                            <strong class="title">{{ $box[$box_type]['title'] }}</strong>
                        @endif
                        @if(!empty($box[$box_type]['description']))
                            {{ $box[$box_type]['description'] }}
                        @endif
                    </div>
                    @if('box_form' == $box_type)
                        <div id="mc_embed_signup_1">
                            <form action="https://bartlettbrands.us7.list-manage.com/subscribe/post-json?u=ea8809791249ba98e2379bcb8&amp;id=543e616ea6" method="get" id="mc-embedded-subscribe-1-form" data-resource-id="{{get_the_ID() . '-' . $key}}" name="mc-embedded-subscribe-1-form" class="validate foot" target="_blank" novalidate>
                                    {{ wp_nonce_field( 'download-form-nonce', 'download-form-nonce' ) }}
                                    <input type="email" value="" name="EMAIL" class="required email" id="mce-EMAIL-1" placeholder="Email Address">
                                    <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
                                    <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_ea8809791249ba98e2379bcb8_543e616ea6" tabindex="-1" value=""></div>
                                    <input type="submit" value="Get" name="subscribe" id="mc-embedded-subscribe-1" class="btn">
                            </form>
                        </div>
                        @if(!empty($box[$box_type]['message']))
                            <div class="circle-info success-message-lead-form" style="display: none;">{{ $box[$box_type]['message'] }}</div>
                        @endif
                    @else
                        <div class="foot">
                            @if(!empty($box[$box_type]['link']))
                                <a href="{{ $box[$box_type]['link']['url'] }}" target="{{ $box[$box_type]['link']['target'] }}" class="btn">{{ $box[$box_type]['link']['title'] }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            @if($key == 1 || $key%2 == 1 || count(get_field('resources.boxes')) == $key + 1)
                </div>
            @endif
        @endforeach
    @endif
</div>
 @endwhile
@endsection
