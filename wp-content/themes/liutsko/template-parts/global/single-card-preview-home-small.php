<?php
if (get_query_var('current_post')) {
    $post = get_query_var('current_post');
    setup_postdata($post);
}
$post_id = (isset($args['post_id']) && !empty($args['post_id'])) ? $args['post_id'] : '';
$image_card = get_the_post_thumbnail_url($post_id, 'full');
$link_card = get_permalink($post_id);
$title_card = get_the_title($post_id);
$description_card = get_the_excerpt($post_id);
$date_card = get_the_date('F j, Y', $post_id);
$author_id = get_post_field('post_author', $post_id);
$author_name = get_the_author_meta('display_name', $author_id);
$author_url = get_author_posts_url($author_id);
?>
<?php if ($image_card || $title_card || $link_card) { ?>
    <div class="post-card-small">
        <a class="link-content" href="<?php echo esc_url($link_card); ?>"  target="_self">
            <div class="info-block">
                <div class="author-name">
                    <span><?php esc_html_e('By', 'wpwp'); ?></span>
                    <span class="author">
                        <?php echo esc_html($author_name); ?>
                    </span>
                </div>
                <div class="line"></div>
                <div class="data-block">
                <span>
                    <?php echo $date_card; ?>
                </span>
                </div>
            </div>
            <?php if ($title_card) { ?>
                <div class="title-card">
                    <?php echo $title_card; ?>
                </div>
            <?php } ?>
        </a>
    </div>
<?php } ?>