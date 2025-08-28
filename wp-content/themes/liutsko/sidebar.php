<div class="category-block-list">
    <div class="category-list-wrap">
        <h3><?php esc_html_e('All Categories', 'wpwp');?></h3>
        <ul class="category-list">
            <?php
            $current_cat_id = get_queried_object_id();
            $categories = get_terms( array(
                'taxonomy'   => 'category',
                'orderby'    => 'count',
                'order'      => 'DESC',
                'hide_empty' => true,
                'number'     => 5,
                'exclude'    => array(1),
            ) );

            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                foreach ( $categories as $category ) {
                    $cat_link = get_category_link( $category->term_id );
                    $icon = get_field('icon', 'category_' . $category->term_id);
                    $cat_name = $category->name;
                    $active_class = ($category->term_id === $current_cat_id) ? 'active' : '';
                    ?>
                    <li class="<?php echo $active_class; ?>">
                        <a href="<?php echo esc_url( $cat_link );?>" target="_self">
                            <img src="<?php echo esc_url($icon['url']) ;?>" alt="<?php echo $cat_name;?> icon">
                            <span><?php echo $cat_name;?></span>
                        </a>
                    </li>
                <?php }
            }
            ?>
        </ul>
    </div>
    <div class="tag-list-wrap">
        <h3><?php esc_html_e('All Tags', 'wpwp');?></h3>
        <ul class="tag-list">
            <?php
            $current_term_id = get_queried_object_id();
            $tags = get_terms( array(
                'taxonomy'   => 'post_tag',
                'orderby'    => 'count',
                'order'      => 'DESC',
                'hide_empty' => true,
            ) );

            if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
                foreach ( $tags as $tag ) {
                    $tag_link = get_tag_link( $tag->term_id );
                    $tag_name = $tag->name;
                    $active_class = ($tag->term_id === $current_term_id) ? 'active' : '';
                    ?>
                   <li class="<?php echo $active_class; ?>">
                       <a href="<?php echo esc_url( $tag_link );?>" target="_self">
                           <span><?php echo $tag_name;?></span>
                       </a>
                   </li>
               <?php }
            }
            ?>
        </ul>
    </div>
</div>
