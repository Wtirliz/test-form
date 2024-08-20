<?php
function custom_allowed_block_types($allowed_blocks, $editor_context)
{
    $restricted_blocks = array(
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',

    );

    if (isset($editor_context->post) && $editor_context->post->post_type === 'post') {
        return $restricted_blocks;
    }

    $post_id = isset($editor_context->post) ? $editor_context->post->ID : null;
    if ($post_id) {
        $template_file = get_page_template_slug($post_id);
        if ($template_file && basename($template_file, '.php') === 'tpl-privacy') {
            return $restricted_blocks;
        }
    }

    return array(
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'acf/text-block'
    );
}
add_filter('allowed_block_types_all', 'custom_allowed_block_types', 10, 2);


// check function exists
if (function_exists('acf_register_block')) {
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
}
