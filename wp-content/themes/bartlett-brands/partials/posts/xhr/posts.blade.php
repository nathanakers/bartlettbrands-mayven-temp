<?php
if(is_array($regular_news) && !empty($regular_news)):
    foreach($regular_news as $key => $news):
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

        <div class="regular post-article" data-id="<?= $post_id ?>">
            <div class="news-content">
                <a href="<?= $link ?>" target="<?= $external == 'external' ? '_blank' : '' ?>" class="<?= $image ? 'image' : 'default-image' ?>">
                    <?php if($image): ?>
                        <?= Helper::image($image,'large') ?>
                    <?php elseif($default_image): ?>
                        <?= Helper::image($default_image,'large') ?>
                    <?php endif ?>
                </a>
                <div class="text-content">
                    <div class="news-title">
                        <?= $title ?>
                    </div>
                    <div class="description">
                        <?= $description ?>
                        <a href="<?= $link ?>" target="<?= $external == 'external' ? '_blank' : '' ?>">READ MORE</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    endforeach;
endif;
?>
  