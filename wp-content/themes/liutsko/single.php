<?php get_header();
global $post;
$author_id = get_post_field('post_author', $post->ID);
$author_name_field = get_the_author_meta('display_name');
$author_field_image = get_field('photo_user', 'user_' . $author_id);
$cat_ID = get_the_category($post->ID)[0]->term_id;
?>
    <div class="single-post-content">
        <div class="row1312">
            <div class="post-content-wrap">
                <div class="banner-single-post">
                    <div class="center-information">
                        <div class="author-wrap">
                            <?php
                            $image = $author_field_image;
                            if (!empty($image)) { ?>
                                <div class="photo-wrp">
                                    <img class="img_author" src="<?php echo esc_url($image['url']); ?>"
                                         alt="<?php echo esc_attr($image['alt']); ?>"/>
                                </div>
                            <?php } else { ?>
                                <div class="photo-wrp">
                                    <img class="img_author" src="<?php echo theme(); ?>/assets/img/holder.png"
                                         alt="image"/>
                                </div>
                            <?php } ?>
                            <div class="info-author">
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"
                                   class="name-author">
                                    <?php echo $author_name_field; ?>
                                </a>
                                <div class="data-posted">
                                    <span><?php esc_html_e('Posted on ', 'wpwp'); ?></span>
                                    <span class="date-reg"><?php echo get_the_date('jS F Y'); ?></span>
                                </div>
                            </div>
                        </div>
                        <h1 class="post-title"><?php the_title(); ?></h1>
                        <div class="date-category-wrap">
                            <?php
                            $categories = get_the_category();
                            if ($categories) {
                                foreach ($categories as $category) {
                                    $icon = get_field('icon', 'category_' . $category->term_id);
                                    $link = get_category_link($category->term_id);
                                    ?>
                                    <a href="<?php echo esc_url($link); ?>" class="category">
                                        <?php if (!empty($icon)) { ?>
                                            <img class="icon"
                                                 srcset="<?php echo esc_url($icon['url']); ?> 2x"
                                                 src="<?php echo esc_url($icon['url']); ?>"
                                                 alt="<?php echo esc_attr($icon['alt']); ?>"
                                                 title="<?php echo esc_attr($icon['title']); ?>">
                                        <?php } ?>
                                        <span><?php echo esc_html($category->name); ?></span>
                                    </a>
                                <?php }
                            } ?>
                        </div>
                    </div>
                    <?php if (has_post_thumbnail()) { ?>
                        <div class="image-content">
                            <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" alt="">
                        </div>
                    <?php } ?>
                </div>
                <div class="text-share-wrap">
                    <div class="center">
                        <div class="row773">
                            <div class="table-of-content navigation-content">
                                <div class="jsScrollNav scroll-nav">
                                </div>
                            </div>
                            <div class="content_section" id="content_section">
                                <?php if (have_posts()) : while (have_posts()) : the_post();
                                    the_content();
                                endwhile; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php get_template_part('template-parts/global/latest-articles'); ?>
            </div>
        </div>
    </div>
<?php get_template_part('template-parts/global/subscribe-form'); ?>
<?php get_footer(); ?>