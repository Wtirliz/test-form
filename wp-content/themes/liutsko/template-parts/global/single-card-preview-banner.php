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
    <div class="post-card-banner">
        <div class="left-content">
            <?php if ($title_card) { ?>
                <h1 class="title-card">
                    <?php echo $title_card; ?>
                </h1>
            <?php } ?>
            <div class="info-block">
                <div class="author-name">
                    <span><?php esc_html_e('By', 'wpwp'); ?></span>
                    <a href="<?php echo esc_url($author_url); ?>">
                        <?php echo esc_html($author_name); ?>
                    </a>
                </div>
                <div class="line"></div>
                <div class="data-block">
                <span>
                    <?php echo $date_card; ?>
                </span>
                </div>
            </div>
            <?php if ($description_card) { ?>
                <div class="description-card">
                    <?php echo $description_card; ?>
                </div>
            <?php } ?>
            <a class="btn-green" href="<?php echo esc_url($link_card); ?>"
               target="_self">
                <span class="text">
                    <?php esc_html_e('Read More', 'wpwp'); ?>
                </span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.4297 5.92999L20.4997 12L14.4297 18.07" stroke="#212168" stroke-width="1.5"
                          stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M3.5 12H20.33" stroke="#212168" stroke-width="1.5" stroke-miterlimit="10"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        <div class="image-blocks">
            <?php if (!empty($image_card)) { ?>
                <img class="image-bg"
                     srcset="<?php echo esc_url($image_card); ?> 2x"
                     src="<?php echo esc_url($image_card); ?>"
                     alt="<?php echo esc_attr($title_card); ?>"/>
            <?php } else { ?>
                <img class="image-bg"
                     srcset="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/holder.png'); ?> 2x"
                     src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/holder.png'); ?>"
                     alt="<?php echo esc_attr($title_card); ?>"/>
            <?php } ?>
        </div>
    </div>
<?php } ?>