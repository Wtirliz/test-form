<?php

$term = get_queried_object();
$term_id = $term->term_id;
$taxonomy = $term->taxonomy;
$term_title = single_term_title('', false);
$term_description = term_description();
$paged = get_query_var('paged') ?: 1;

$args = [
    'post_type' => 'post',
    'posts_per_page' => 5,
    'paged' => $paged,
    'tax_query' => [
        [
            'taxonomy' => $taxonomy,
            'field'    => 'term_id',
            'terms'    => $term_id,
        ]
    ]
];

$query = new WP_Query($args);
?>

<section class="banner-category">
    <div class="row1312">
        <div class="banner-wrap">
            <h1 class="page-title"> <?php echo $term_title; ?></h1>
            <?php if (!empty($term_description)) : ?>
                <div class="description">
                    <?php echo wp_kses_post($term_description); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="ajax-post-list-wrap" data-term-id="<?php echo esc_attr($term_id); ?>" data-taxonomy="<?php echo esc_attr($taxonomy); ?>">
    <div class="row1312">
        <div class="post-content">
            <div class="ajax-posts-list">
                <?php
                $i = 0;
                if ($query->have_posts()) :
                    while ($query->have_posts()) :
                        $query->the_post();
                        $i++;
                        get_template_part('template-parts/global/single-card-preview');

                        if ($i % 3 === 0) {
                            get_template_part('template-parts/global/subscribe-form');
                        }
                    endwhile;
                endif;
                ?>
            </div>
            <div class="ajax-posts-pagination">
                <?php
                $pagination_links_raw = paginate_links([
                    'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format' => '?paged=%#%',
                    'current' => $paged,
                    'total' => $query->max_num_pages,
                    'type' => 'array',
                ]);
                if (!empty($pagination_links_raw)) {
                    echo render_ajax_pagination($pagination_links_raw, $paged);
                }
                ?>
            </div>
        </div>
        <?php get_sidebar(); ?>
    </div>
</section>

