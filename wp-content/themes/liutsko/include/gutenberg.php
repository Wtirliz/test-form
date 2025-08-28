<?php
//Remove custom gutenberg blocks
add_filter('allowed_block_types_all', 'custom_allowed_block_types', 10, 2);

function custom_allowed_block_types($allowed_blocks, $editor_context)
{
    $restricted_blocks = array(
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'core/image',
        'core/table',
        'core/quote',

    );

    if (isset($editor_context->post) && $editor_context->post->post_type === 'post') {
        return $restricted_blocks;
    }

    return array(
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'core/image',
        'core/table',
        'acf/start-default-section',
        'acf/end-default-section',
        'acf/table-price-section',
        'acf/banner-home',
        'acf/text-block',
        'acf/free-guide',
        'acf/icon-cards',
        'acf/number-cards',
        'acf/label-cards',
        'acf/price-cards',
        'acf/trust-cards',
        'acf/review',
        'acf/subscribe-form',
        'acf/contact-form',
        'acf/posts-section',
        'acf/faq-section',
    );
}

// check function exists
if( function_exists('acf_register_block') ) {

    acf_register_block(array(
        'name' => 'start-default-section',
        'title' => __('Start default section'),
        'mode' => 'edit',
        'description' => __('Start default section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'database-import',
        'keywords' => array('section', 'block', 'start'),
        'example'           => array(
            'attributes' => array(
            ),
            'mode' => 'preview'
        ),
    ));

    acf_register_block(array(
        'name' => 'end-default-section',
        'title' => __('End default section'),
        'mode' => 'edit',
        'description' => __('End default section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'database-export',
        'keywords' => array('section', 'block', 'ens'),
    ));

    acf_register_block(array(
        'name' => 'table-price-section',
        'title' => __('Table price section'),
        'mode' => 'edit',
        'description' => __('End default section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'editor-table',
        'keywords' => array('section', 'block', 'ens'),
    ));

    acf_register_block_type(array(
        'name'              => 'banner-home',
        'title'             => __('Banner home'),
        'mode'              => 'edit',
        'description'       => __('Banner home'),
        'render_callback'   => 'my_acf_block_render_callback',
        'enqueue_assets'    => 'my_acf_block_render_assets',
        'category'          => 'tech-cargo',
        'supports'          => array(
            'anchor' => true
        ),
        'icon'              => 'superhero-alt',
        'keywords'          => array('home', 'banner', 'block'),
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'banner_image'   => get_template_directory_uri() . '/assets/img/blocks/image-banner-home.png',
                )
            ),
        ),
    ));

    acf_register_block(array(
        'name' => 'text-block',
        'title' => __('Text block'),
        'mode' => 'edit',
        'description' => __('Text block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'media-text',
        'keywords' => array('home', 'text', 'block'),
    ));

    acf_register_block(array(
        'name' => 'free-guide',
        'title' => __('Free guide'),
        'mode' => 'edit',
        'description' => __('Free guide'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'pdf',
        'keywords' => array('home', 'Free guide', 'block'),
    ));

    acf_register_block(array(
        'name' => 'icon-cards',
        'title' => __('Icon cards'),
        'mode' => 'edit',
        'description' => __('Icon cards'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'screenoptions',
        'keywords' => array('home', 'card', 'block', 'icon'),
    ));

    acf_register_block(array(
        'name' => 'number-cards',
        'title' => __('Number cards'),
        'mode' => 'edit',
        'description' => __('Number cards'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'table-row-after',
        'keywords' => array('home', 'card', 'block', 'number'),
    ));

    acf_register_block(array(
        'name' => 'label-cards',
        'title' => __('Label cards'),
        'mode' => 'edit',
        'description' => __('Label cards'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'controls-play',
        'keywords' => array('home', 'card', 'block', 'label'),
    ));

    acf_register_block(array(
        'name' => 'price-cards',
        'title' => __('Price cards'),
        'mode' => 'edit',
        'description' => __('Price cards'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'cart',
        'keywords' => array('home', 'card', 'block', 'price'),
    ));

    acf_register_block(array(
        'name' => 'trust-cards',
        'title' => __('Trust cards'),
        'mode' => 'edit',
        'description' => __('Trust cards'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'shield-alt',
        'keywords' => array('home', 'card', 'block', 'trust'),
    ));

    acf_register_block(array(
        'name' => 'review',
        'title' => __('Review'),
        'mode' => 'edit',
        'description' => __('Review'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'tech-cargo',
        'keywords' => array('home', 'block', 'review'),
));

acf_register_block(array(
        'name' => 'subscribe-form',
        'title' => __('Subscribe form'),
        'mode' => 'edit',
        'description' => __('End default section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'email',
        'keywords' => array('section', 'block', 'form', 'subscribe'),
    
    ));
    acf_register_block(array(
        'name' => 'contact-form',
        'title' => __('Contact form'),
        'mode' => 'edit',
        'description' => __('End default section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'email',
        'keywords' => array('section', 'block', 'form', 'contact'),

    ));


    acf_register_block(array(
        'name' => 'posts-section',
        'title' => __('Posts section'),
        'mode' => 'edit',
        'description' => __('Posts section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'embed',
        'keywords' => array('section', 'block', 'posts', 'blog'),

    ));

    acf_register_block(array(
        'name' => 'faq-section',
        'title' => __('Faq section'),
        'mode' => 'edit',
        'description' => __('Faq section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'my_acf_block_render_assets',
        'category' => 'tech-cargo',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'email',
        'keywords' => array('section', 'block', 'FAQ', 'question'),

    ));
}
