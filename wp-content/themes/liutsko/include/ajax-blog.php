<?php

function load_more_posts_ajax() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $banner_post = isset($_POST['banner_post']) ? intval($_POST['banner_post']) : 0;

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 5,
        'paged' => $page,
        'post__not_in' => array($banner_post),
    );

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) {
        $counter = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $counter++;

            get_template_part('template-parts/global/single-card-preview');

            if ($counter % 3 === 0) {
                get_template_part('template-parts/global/subscribe-form');
            }
        }
    }

    $posts_html = ob_get_clean();

    $pagination_links_raw = paginate_links(array(
        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format' => '?paged=%#%',
        'current' => $page,
        'total' => $query->max_num_pages,
        'type' => 'array',
    ));

    $pagination_links = render_ajax_pagination($pagination_links_raw, $page);

    wp_send_json_success(array(
        'posts' => $posts_html,
        'pagination' => $pagination_links,
    ));
}

add_action('wp_ajax_load_category_posts', 'load_category_posts_ajax');
add_action('wp_ajax_nopriv_load_category_posts', 'load_category_posts_ajax');

function load_category_posts_ajax() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $term_id = isset($_POST['term_id']) ? intval($_POST['term_id']) : 0;
    $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field($_POST['taxonomy']) : 'category';

    $args = [
        'post_type' => 'post',
        'posts_per_page' => 5,
        'paged' => $page,
        'tax_query' => [
            [
                'taxonomy' => $taxonomy,
                'field'    => 'term_id',
                'terms'    => $term_id,
            ]
        ]
    ];

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) {
        $i = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $i++;
            get_template_part('template-parts/global/single-card-preview');
            if ($i % 3 === 0) {
                get_template_part('template-parts/global/subscribe-form');
            }
        }
    }

    $posts_html = ob_get_clean();

    $pagination_links_raw = paginate_links([
        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format' => '?paged=%#%',
        'current' => $page,
        'total' => $query->max_num_pages,
        'type' => 'array',
    ]);

    $pagination_links = function_exists('render_ajax_pagination')
        ? render_ajax_pagination($pagination_links_raw, $page)
        : join('', $pagination_links_raw);

    wp_send_json_success([
        'posts' => $posts_html,
        'pagination' => $pagination_links,
    ]);
}
add_action('wp_ajax_load_author_posts', 'load_author_posts_ajax');
add_action('wp_ajax_nopriv_load_author_posts', 'load_author_posts_ajax');

function load_author_posts_ajax() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $author_id = isset($_POST['author_id']) ? intval($_POST['author_id']) : 0;
    $banner_post = isset($_POST['banner_post']) ? intval($_POST['banner_post']) : 0;

    $args = [
        'post_type' => 'post',
        'posts_per_page' => 5,
        'paged' => $page,
        'post__not_in' => [$banner_post],
        'author' => $author_id
    ];

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) {
        $i = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $i++;
            get_template_part('template-parts/global/single-card-preview');
            if ($i % 3 === 0) {
                get_template_part('template-parts/global/subscribe-form');
            }
        }
    }

    $posts_html = ob_get_clean();

    $pagination_links_raw = paginate_links([
        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format' => '?paged=%#%',
        'current' => $page,
        'total' => $query->max_num_pages,
        'type' => 'array',
    ]);

    $pagination_links = function_exists('render_ajax_pagination')
        ? render_ajax_pagination($pagination_links_raw, $page)
        : join('', $pagination_links_raw);

    wp_send_json_success([
        'posts' => $posts_html,
        'pagination' => $pagination_links,
    ]);
}

require_once get_template_directory() . '/include/ajax-blog/class-search.php';

add_action('wp_ajax_blog_search', ['CustomSearchHandler', 'handle']);
add_action('wp_ajax_nopriv_blog_search', ['CustomSearchHandler', 'handle']);