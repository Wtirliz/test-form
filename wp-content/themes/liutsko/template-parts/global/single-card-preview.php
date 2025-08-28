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
$date_card = get_the_date('d.m.Y', $post_id);
?>
<?php if ($image_card || $title_card || $link_card) { ?>
    <div class="post-card-blog">
        <a class="card-link" href="<?php echo esc_url($link_card); ?>"
           target="_self">
            <?php if (!empty($image_card)) { ?>
                <div class="image-blocks">
                    <img class="image-bg"
                         srcset="<?php echo esc_url($image_card); ?> 2x"
                         src="<?php echo esc_url($image_card); ?>"
                         alt="<?php echo esc_attr($title_card); ?>"/>
                </div>
            <?php } else { ?>
                <div class="image-blocks">
                    <img class="image-bg"
                         srcset="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/holder.png'); ?> 2x"
                         src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/holder.png'); ?>"
                         alt="<?php echo esc_attr($title_card); ?>"/>
                </div>
            <?php } ?>
            <div class="info-block">
                <?php
                $categories = get_the_category($post_id);
                if (!empty($categories)) {
                    echo '<div class="category-name">';
                    echo  esc_html($categories[0]->name);
                    echo '</div>';
                }
                ?>
                <?php if ($title_card) { ?>
                    <div class="title-card">
                        <?php echo $title_card; ?>
                    </div>
                <?php } ?>
                <?php if ($description_card) { ?>
                    <div class="description-card">
                        <?php echo $description_card; ?>
                    </div>
                <?php } ?>
            </div>
        </a>
    </div>
<?php } ?>