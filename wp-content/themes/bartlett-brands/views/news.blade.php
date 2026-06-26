@layout('layouts/master')
<?php /* Template Name: News */ ?>
@section('content')
@while(have_posts())
<?php 
the_post(); 
$select = get_field('post_selection');
$merged_news = [];
$regular_news = [];
$featured_news_ids = get_field('featured_news');
$featured_count = 0; 
$regular_count = 0;
$default_image = get_field('default_image');
$total_count = 0;

if(is_array($featured_news_ids) && !empty($featured_news_ids)){
    foreach ($featured_news_ids as $id) {
        $featured_news[] = [
            'id' => $id,
            'featured' => true,
        ];
    }

    $featured_count = count($featured_news);
}

if($select === "manual") {
    $regular_news_ids = get_field('regular_news') ?: [];

    foreach ($regular_news_ids as $id) {
        $regular_news[] = [
            'id' => $id,
            'featured' => false,
        ];
    }

    $regular_count = count($regular_news);
} else {
    $args = [
        'post_type' => 'post',
        'post_status' => 'publish',
        'post__not_in' => $featured_news_ids, 
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
    ];

    $query = new WP_Query($args);
    $total_count = $query->post_count;

    if($total_count >= 9) {
        $regular_count = 9;
    } else {
        $regular_count = $total_count;
    }

    if ($query->have_posts()) {
        $count = 0;
        while ($query->have_posts() && $count <= 9) {
            $query->the_post();
            $regular_news[] = [
                'id' => get_the_id(),
                'featured' => false,
            ];

            $count++;
        }
        wp_reset_postdata();
    }
}

$regular_index = 0;
    
for ($i = 0; $i < $featured_count; $i++) {
    $merged_news[] = $featured_news[$i];

    for ($j = 0; $j < 6 && $regular_index < $regular_count; $j++) {
        $merged_news[] = $regular_news[$regular_index];
        $regular_index++;
    }
}

while ($regular_index < $regular_count) {
    $merged_news[] = $regular_news[$regular_index];
    $regular_index++;
}
?>

<section class="container news">
    <div class="news-list" total-posts="{{ $total_count }}" default-image="{{ $default_image ? $default_image['id'] : '' }}">
        @if(is_array($merged_news) && !empty($merged_news))
            @foreach($merged_news as $key => $news)
                <?php 
                $post_id = $news['id'];
                $external = get_field('external_post', $post_id);
                $title = get_the_title($post_id);
                $description = get_field('short_description', $post_id);
                $image = get_post_thumbnail_id($post_id);
                $featured = $news['featured'];
                $link = '#';
                if(!$external) {
                    $link = get_permalink($post_id);
                } else {  
                    $link = get_field('url', $post_id);
                }
                ?>

                <div class="{{ $featured ? 'featured' : 'regular' }} post-article" data-id="{{ $post_id }}">
                    <div class="news-content">
                        <a href="{{ $link }}" target="{{ $external == 'external' ? '_blank' : '' }}" class="{{ $image ? 'image' : 'default-image'}}">
                            @if($image)
                                {{ Helper::image($image,'large') }}
                            @elseif($default_image)
                                {{ Helper::image($default_image['id'],'large') }}
                            @endif
                        </a>
                        <div class="text-content">
                            <div class="news-title">
                                {{ $title }}
                            </div>
                            <div class="description">
                                {{ $description }}
                                <a href="{{ $link }}" target="{{ $external == 'external' ? '_blank' : '' }}" >READ MORE</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    @if($total_count > 9 && $select === "auto")
        <div class="btn-wrap load-more">
            <a href="" id="load-more-posts" class="u-link">Load More</a>
        </div>
    @endif
</section>
@endwhile
@endsection
