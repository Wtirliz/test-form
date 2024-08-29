<?php
//Remove custom gutenberg blocks
add_filter('allowed_block_types', 'custom_allowed_block_types', 10, 2);

function custom_allowed_block_types($allowed_blocks, $post){

    $default_allowed_blocks = array(
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'core/quote',
        'acf/title-page-section',
        'acf/banner-section-about-us',
        'acf/title-two-color-section',
        'acf/media-and-info-section',
        'acf/fullscreen-image-transparent-text-block',
        'acf/title-and-button-section',
        'acf/text-block',
        'acf/faq-section',
        'acf/contact-form-page',
        'acf/faq-section-global',
        'acf/steps-section',
        'acf/reviews-section',
        'acf/cards-plan-section',
        'acf/left-text',
        'acf/two-images-section',
        'acf/full-screen-media',
        'acf/text-image-block',
        'acf/banner-section-home',
        'acf/image-and-text-block',
        'acf/form-block',
        'acf/slider-with-big-images',
        'acf/premises-layout-overview',
        'acf/exterior-overview-house',
        'acf/horizontal-scroll-block',
        'acf/map',
        'acf/cards-scroll-section',
    );

        return $default_allowed_blocks;

}

// check function exists
if( function_exists('acf_register_block') ) {

    acf_register_block(array(
        'name' => 'title-page-section',
        'title' => __('Title page section'),
        'mode' => 'edit',
        'description' => __('Title and description section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'welcome-view-site',
        'keywords' => array('Block', 'section', 'block', 'banner', 'title'),
    ));

    acf_register_block(array(
        'name' => 'banner-section-about-us',
        'title' => __('Banner section about-us'),
        'mode' => 'edit',
        'description' => __('Fullscreen image or video section about-us'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'superhero',
        'keywords' => array('Block', 'section', 'block', 'banner', 'image', 'video'),
    ));

    acf_register_block(array(
        'name' => 'title-two-color-section',
        'title' => __('Title two color section'),
        'mode' => 'edit',
        'description' => __('Title section with black and gray color'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'editor-textcolor',
        'keywords' => array('Block', 'section', 'block', 'title', 'black', 'gray'),
    ));

    acf_register_block(array(
        'name' => 'media-and-info-section',
        'title' => __('Media and info section'),
        'mode' => 'edit',
        'description' => __('Section with image or video and info'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'index-card',
        'keywords' => array('Block', 'section', 'block', 'media', 'image', 'video', 'text', 'info'),
    ));

    acf_register_block(array(
        'name' => 'fullscreen-image-transparent-text-block',
        'title' => __('Big image with transparent info block'),
        'mode' => 'edit',
        'description' => __('Full width image and transparent block with info'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'cover-image',
        'keywords' => array('Block', 'section', 'block', 'media', 'image', 'video', 'text', 'info'),
    ));

    acf_register_block(array(
        'name' => 'title-and-button-section',
        'title' => __('Title and button section'),
        'mode' => 'edit',
        'description' => __('Big title and pink button'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'editor-paste-text',
        'keywords' => array('Block', 'section', 'block', 'heading', 'title', 'button', 'text'),
    ));

    acf_register_block(array(
        'name' => 'text-block',
        'title' => __('Text block'),
        'mode' => 'edit',
        'description' => __('Text block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'custom-blocks',
        'icon' => 'superhero-alt',
        'keywords' => array('text', 'block'),
    ));

    acf_register_block(array(
        'name' => 'faq-section',
        'title' => __('FAQ section'),
        'mode' => 'edit',
        'description' => __('FAQ section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'custom-blocks',
        'icon' => 'menu',
        'keywords' => array('faq', 'section'),
    ));

    acf_register_block(array(
        'name' => 'contact-form-page',
        'title' => __('Contact form page'),
        'mode' => 'edit',
        'description' => __('Contact form page'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'custom-blocks',
        'icon' => 'feedback',
        'keywords' => array('contact', 'form', 'page'),
    ));

    acf_register_block(array(
        'name' => 'faq-section-global',
        'title' => __('Faq section global'),
        'mode' => 'edit',
        'description' => __('Small faq section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'welcome-learn-more',
        'keywords' => array('Block', 'section', 'block', 'faq', 'question', 'answer', 'text', 'info'),
    ));

    acf_register_block(array(
        'name' => 'steps-section',
        'title' => __('Steps section'),
        'mode' => 'edit',
        'description' => __('Steps section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'images-alt',
        'keywords' => array('Block', 'section', 'block', 'steps'),
    ));

    acf_register_block(array(
        'name' => 'cards-plan-section',
        'title' => __('Cards plan section'),
        'mode' => 'edit',
        'description' => __('Cards plan section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'admin-page',
        'keywords' => array('section', 'block', 'cards', 'plan'),
    ));

    acf_register_block(array(
        'name' => 'reviews-section',
        'title' => __('Reviews section'),
        'mode' => 'edit',
        'description' => __('Reviews section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'testimonial',
        'keywords' => array('Block', 'section', 'block', 'reviews'),
    ));

    acf_register_block(array(
        'name' => 'left-text',
        'title' => __('Left text'),
        'mode' => 'edit',
        'description' => __('Left text'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'custom-blocks',
        'icon' => 'align-pull-right',
        'keywords' => array('text', 'block', 'left'),
    ));

    acf_register_block(array(
        'name' => 'two-images-section',
        'title' => __('Two images section'),
        'mode' => 'edit',
        'description' => __('Two images section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'custom-blocks',
        'icon' => 'format-gallery',
        'keywords' => array('block', 'images'),
    ));

    acf_register_block(array(
        'name' => 'full-screen-media',
        'title' => __('Big image'),
        'mode' => 'edit',
        'description' => __('Full width image'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'cover-image',
        'keywords' => array('Block', 'section', 'block', 'media', 'image', 'video', 'text'),
    ));

    acf_register_block(array(
        'name' => 'text-image-block',
        'title' => __('Image text block'),
        'mode' => 'edit',
        'description' => __('Image text block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'embed-photo',
        'keywords' => array('Block', 'section', 'block', 'image', 'text'),
    ));

    acf_register_block(array(
        'name' => 'banner-section-home',
        'title' => __('Banner section home'),
        'mode' => 'edit',
        'description' => __('Fullscreen image or video and text section home'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'superhero',
        'keywords' => array('Block', 'section', 'block', 'banner', 'image', 'video', 'text', 'home'),
    ));

    acf_register_block(array(
        'name' => 'image-and-text-block',
        'title' => __('Image and text block'),
        'mode' => 'edit',
        'description' => __('Image and text block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'embed-photo',
        'keywords' => array('Block', 'section', 'block', 'image', 'text'),
    ));

    acf_register_block(array(
        'name' => 'form-block',
        'title' => __('Form block'),
        'mode' => 'edit',
        'description' => __('Form block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'format-aside',
        'keywords' => array('Block', 'section', 'block', 'form'),
    ));

    acf_register_block(array(
        'name' => 'slider-with-big-images',
        'title' => __('Slider with big images block'),
        'mode' => 'edit',
        'description' => __('Slider with big images block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'slides',
        'keywords' => array('Block', 'section', 'block', 'slider'),
    ));

    acf_register_block(array(
        'name' => 'premises-layout-overview',
        'title' => __('Premises layout overview block'),
        'mode' => 'edit',
        'description' => __('Premises layout overview block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'table-col-after',
        'keywords' => array('Block', 'section', 'block', 'layout', 'accordion', 'overview', 'premises'),
    ));

    acf_register_block(array(
        'name' => 'exterior-overview-house',
        'title' => __('Exterior overview house block'),
        'mode' => 'edit',
        'description' => __('Exterior overview house block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'table-col-after',
        'keywords' => array('Block', 'section', 'block', 'exterior', 'accordion', 'overview', 'house'),
    ));

    acf_register_block(array(
        'name' => 'horizontal-scroll-block',
        'title' => __('Horizontal scroll block'),
        'mode' => 'edit',
        'description' => __('Horizontal scroll block'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'image-flip-horizontal',
        'keywords' => array('Block', 'section', 'block', 'horizontal', 'scroll'),
    ));

    acf_register_block(array(
        'name' => 'map',
        'title' => __('Map'),
        'mode' => 'edit',
        'description' => __('Map'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'admin-site',
        'keywords' => array('map', 'locations', 'service'),
    ));

    acf_register_block(array(
        'name' => 'cards-scroll-section',
        'title' => __('Cards scroll section'),
        'mode' => 'edit',
        'description' => __('Cards scroll section'),
        'render_callback' => 'my_acf_block_render_callback',
        'render_template' => 'my_acf_block_render_callback',
        'enqueue_assets' => 'carc_style_js',
        'category' => 'mira',
        'supports' => array(
            'anchor' => true
        ),
        'icon' => 'image-flip-vertical',
        'keywords' => array('section', 'block', 'cards', 'plan', 'scroll'),
    ));
}