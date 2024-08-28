<?php
$categories = get_the_terms( get_the_ID(), 'category' );
$category_classes = '';
$category_names = array();
if ( $categories ) {
    foreach ( $categories as $category ) {
        $category_classes .= ' ' . $category->slug;
        $category_names[] = $category->name;
    }
}
$current_post_id = get_the_ID();
$preview_video_post = get_field('preview_video_post');
?>
<article class="single-blog <?php echo $category_classes ?>">
    <a href="<?php the_permalink(); ?>">
        <div class="image">
            <?php if (!empty($preview_video_post)) { ?>
                <video id="videoPlayer" class="video-bg" playsinline autoplay muted loop>
                    <source src="<?php echo esc_url($preview_video_post['url']); ?>" type="video/mp4">
                    <source src="<?php echo esc_url($preview_video_post['url']); ?>" type="video/webm">
                </video>
            <?php } elseif (get_the_post_thumbnail()) {
                the_post_thumbnail();
            } else { ?>
                <img src="<?php echo theme(); ?>/assets/img/holder.png" alt="image">
            <?php } ?>
        </div>
        <div class="flex-wrapper">
            <div class="info">
                <h4 class="title_h4"><?php echo the_title(); ?></h4>
                <div class="description">
                    <?php
                    if (has_excerpt()) {
                        the_excerpt();
                    } else {
                        echo wp_trim_words( strip_shortcodes( get_the_content() ), 20, ".." );
                    }
                    ?>
                </div>
                <span class="link">Read article</span>
            </div>
            <div class="cat-wrapper">
                <?php $categories = get_the_category();
                if ($categories) {
                    foreach ($categories as $category) {
                        $color = get_term_meta($category->term_id, 'category_color', true);
                        ?>
                        <div class="category-post" style="color: <?php echo esc_attr($color); ?>;">
                            <?php echo $category->name; ?>
                        </div>
                    <?php }} ?>
            </div>
        </div>
    </a>
</article>