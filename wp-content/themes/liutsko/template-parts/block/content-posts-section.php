<?php
/**
 * Block Name: Posts section
 *
 * This is the template that displays the Posts section.
 */

$featuredTitle = get_field('featured_title');
$featuredPosts = get_field('featured_posts');
if (!$featuredPosts) {
    $query_args = [
        'post_type' => 'post',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    $cards_query = new WP_Query($query_args);
    $featuredPosts = $cards_query->posts;
}
$allTitle = get_field('all_title');
$allPosts = get_field('all_posts');
$featuredID = is_array($featuredPosts) ? $bannerPost[0]->ID ?? 0 : ($bannerPost->ID ?? 0);
if (!$allPosts) {
    $args = [
        'post_type' => 'post',
        'posts_per_page' => 4,
        'paged' => 1,
        'post__not_in' => [$featuredID],
    ];
    $cards_query = new WP_Query($args);
    $allPosts = $cards_query->posts;
}
$query = new WP_Query($args);
?>
<section class="posts-section" id="posts_section">
    <div class="background">
        <div class="row1312">
            <?php if ($featuredPosts) { ?>
                <div class="featured-post">
                    <div class="title-block">
                        <?php if ($featuredTitle) { ?>
                            <h2>
                                <?php echo $featuredTitle; ?>
                            </h2>
                        <?php } ?>
                    </div>
                    <div class="post-wrap">
                        <?php foreach ($featuredPosts as $post) {
                            setup_postdata($post); ?>
                            <?php get_template_part('template-parts/global/single-card', 'preview-home-big', array('post_id' => $post->ID)); ?>
                        <?php }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            <?php } ?>
            <?php if ($allPosts) { ?>
                <div class="all-posts">
                    <div class="title-block">
                        <?php if ($allTitle) { ?>
                            <h2>
                                <?php echo $allTitle; ?>
                            </h2>
                        <?php } ?>
                        <a class="link-blog" href="/blog" target="_self"><?php esc_html_e('View All', 'wpwp'); ?></a>
                    </div>
                    <div class="post-wrap">
                        <?php foreach ($allPosts as $post) {
                            setup_postdata($post); ?>
                            <?php get_template_part('template-parts/global/single-card', 'preview-home-small', array('post_id' => $post->ID)); ?>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>