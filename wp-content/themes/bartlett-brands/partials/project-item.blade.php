@if(!empty($item->ID))
    <div class="col {{ $index % 3 == 0 ? 'lg' : 'md' }}">
        <div class="product-wrap">
            <div class="product" data-appear-text>
                <a href="{{ get_permalink($item->ID) }}">
                    @if(has_post_thumbnail($item->ID))
                        <div class="img-wrap">
                            {{ Helper::image(get_post_thumbnail_id($item->ID), 'large', ['width' => $index % 3 == 0 ? 660 : 500 ]) }}
                        </div>
                    @endif
                    @if(!empty($item->post_title))
                        <strong class="block-title">{{ $item->post_title }}</strong>
                    @endif
                    @if(get_the_excerpt($item->ID))
                        <p>{{ get_the_excerpt($item->ID) }}</p>
                    @endif
                </a>
            </div>
        </div>
    </div>
@endif
