<div class="latest-articles-section">
    <div class="top-wrapper">
        <h2><?php esc_html_e('What to read next', 'wpwp'); ?></h2>
    </div>
    <div class="wrapper">
        <?php
        $current_post_id = get_the_ID();
        $args = array(
            'posts_per_page' => 3,
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish',
            'post__not_in' => array($current_post_id),
        );
        $the_query = new WP_Query($args);

        if ($the_query->have_posts()) :
            while ($the_query->have_posts()) : $the_query->the_post(); ?>
                <div class="post-item">
                    <div class="top">
                        <a class="img-post-thumbnail" href="<?php the_permalink(); ?>">
                            <?php if (get_the_post_thumbnail()) {
                                the_post_thumbnail();
                            } else { ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/holder.png"
                                     alt="image">
                            <?php } ?>
                        </a>
                        <div class="date-title-wrap">
                            <div class="date-category-wrap">
                                <span class="category"><?php the_category(', '); ?></span>
                            </div>
                            <a class="post-title"
                               href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            <?php $description_card = get_the_excerpt();
                            if ($description_card) { ?>
                                <div class="post-desc">
                                    <?php echo $description_card; ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
</div>