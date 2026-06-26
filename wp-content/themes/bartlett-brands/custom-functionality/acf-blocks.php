<?php

if( function_exists( 'acf_register_block_type' ) ) {
    acf_register_block_type(array(
        'name'              => 'bartlett_images_grid',
        'title'             => 'Images Grid (Custom)',
        'description'       => 'A custom images block.',
        'render_callback'   => 'bartlett_images_grid_block_render_callback',
        'post_types'        => ['project'],
        'mode'              => 'edit',
        'category'          => 'theme',
        'supports'          => ['align' => false, 'mode' => false],
    ));

    function bartlett_images_grid_block_render_callback( $block, $content = '', $is_preview = false, $post_id = 0 ) {

        $id = 'images-grid-' . $block['id'];
        if( !empty($block['anchor']) ) {
            $id = $block['anchor'];
        }

        $className = 'images-grid products';
        if( !empty($block['className']) ) {
            $className .= ' ' . $block['className'];
        }

        $images = !empty(get_field('images_grid.images')) ? get_field('images_grid.images') : [];

        ?>
            <div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?>">
                <div class="row">
                    <?php foreach ($images as $index => $image): ?>
                        <div class="col <?php echo $index % 3 == 0 ? 'lg' : 'md' ?>">
                            <div class="product-wrap">
                                <div class="product" data-appear-text>
                                    <div class="img-wrap">
                                        <?php
                                            if(!empty($image['image'])) {
                                                echo Helper::image($image['image'], 'large', ['width' => $index % 3 == 0 ? 660 : 500 ]);
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php
    }
}