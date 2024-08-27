<?php get_header();
global $post;
$post_date = new DateTime();
$current_post_id = get_the_ID();
$preview_video_post = get_field('preview_video_post');
$author_post = get_field('author_post');
?>
    <section class="single-post-temp">
        <div class="banner-full-section">
            <div class="row-full">
                <div class="banner-full-wrapper">
                    <?php if ($preview_video_post) { ?>
                        <?php if (!empty($preview_video_post)) { ?>
                            <video id="videoPlayer" class="video-bg" playsinline autoplay muted loop>
                                <source src="<?php echo esc_url($preview_video_post['url']); ?>" type="video/mp4">
                                <source src="<?php echo esc_url($preview_video_post['url']); ?>" type="video/webm">
                            </video>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if ( has_post_thumbnail() ) { ?>
                            <img class="image-bg" src="<?php echo get_the_post_thumbnail_url( get_the_ID(), 'large' ); ?>" alt="">
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row1286">
            <div class="title-content">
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
                <h1 class="post-title"><?php the_title(); ?></h1>
                <div class="additional-info">
                    <?php if ($author_post) { ?>
                        <div class="author">
                            <?php echo $author_post; ?>
                        </div>
                    <?php } ?>
                    <div class="date">
                        <?php
                        $formatted_date = $post_date->format('M d, Y');
                        echo $formatted_date;
                        ?>
                    </div>
                    <span class="read">
                        ~<?php echo reading_time(); ?>
                    </span>
                </div>
                <a href="/blog" class="link">Go to Blog Index</a>
            </div>
        </div>
        <main class="index-main">
            <div class="wys">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post();
                    the_content();
                endwhile; endif; ?>
            </div>
        </main>
    </section>
<?php get_footer(); ?>