<?php
$blog_page_id = get_option('page_for_posts');
$blog_page = get_post($blog_page_id);
$bannerPost = get_field('banner_post', $blog_page_id);

if (!$bannerPost) {
    $query_args = [
        'post_type' => 'post',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    $cards_query = new WP_Query($query_args);
    $bannerPost = $cards_query->posts;
}

$bannerID = is_array($bannerPost) ? $bannerPost[0]->ID ?? 0 : ($bannerPost->ID ?? 0);
$paged = get_query_var('paged') ?: 1;

$args = [
    'post_type' => 'post',
    'posts_per_page' => 5,
    'paged' => $paged,
    'post__not_in' => [$bannerID],
];

$query = new WP_Query($args);?>
<?php if ($bannerPost) { ?>
    <section class="banner-blog">
        <div class="row1312">
            <div class="banner-wrap">
                <?php foreach ($bannerPost as $post) {
                    setup_postdata($post); ?>
                    <?php get_template_part('template-parts/global/single-card', 'preview-banner', array('post_id' => $post->ID)); ?>
                <?php } ?>
            </div>
        </div>
    </section>
<?php } ?>
<section class="ajax-post-list-wrap" data-banner-post="<?php echo esc_attr($bannerID); ?>">
    <div class="row1312">
        <div class="title-block">
            <h2><?php esc_html_e('All posts', 'wpwp'); ?></h2>
            <div class="support-search">
                <div class="container">
                    <div class="search-block">
                        <form action="/sts-search" method="get" class="sts-search">
                            <input type="text" name="input-search" id="search-input" class="sts-input-search" placeholder="Search" >
                        </form>
                        <div id="search-results"></div>
                    </div>
                </div>
            </div>
        </div>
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
</section>
<?php
$current_cat_id = get_queried_object_id();

$categories = get_terms(array(
    'taxonomy'   => 'category',
    'hide_empty' => true,
    'exclude'    => array(1),
));

usort($categories, function($a, $b) {
    $order_a = get_field('order', 'category_' . $a->term_id);
    $order_b = get_field('order', 'category_' . $b->term_id);
    return intval($order_a) - intval($order_b);
});


$visible_categories = array_filter($categories, function($cat) {
    return true;
});

$category_class = count($visible_categories) <= 4 ? 'category-wrap few-categories' : 'category-wrap';
?>
<section class="category-navigation">
    <div class="row1312">
        <div class="title-block">
            <h3><?php esc_html_e('All Categories', 'wpwp'); ?></h3>
        </div>
        <div class="<?php echo esc_attr($category_class); ?>">
            <?php
            if (!empty($categories) && !is_wp_error($categories)) {
                foreach ($categories as $category) {
                    $cat_link = get_category_link($category->term_id);
                    $icon = get_field('icon', 'category_' . $category->term_id);

                    echo '<div class="cat-item">';
                    echo '<a href="' . esc_url($cat_link) . '">';
                    if (is_array($icon) && !empty($icon['url'])) {
                        echo '<img src="' . esc_url($icon['url']) . '" alt="' . esc_attr($category->name) . ' icon">';
                    }
                    echo '<h3 class="cat-name">' . esc_html($category->name) . '</h3>';
                    if (!empty($category->description)) {
                        echo '<div class="cat-description">' . ($category->description) . '</div>';
                    }
                    echo '</a></div>';
                }
            }
            ?>
        </div>
    </div>
</section>