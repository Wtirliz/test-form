<section class="blog-posts">

    <style>
        .active-none > a {
            pointer-events: none;
        }
    </style>

    <?php
    $terms = get_terms(array(
        'taxonomy' => 'category',
        'hide_empty' => true,
        'parent' => 0
    ));
    $thisChildObject = get_queried_object();
    $current_term = $thisChildObject->slug;
    $current_page = get_query_var('paged') ? get_query_var('paged') : 1;
    $load_more_link = get_pagenum_link($current_page + 1);
    $thisChildParent = $thisChildObject->parent;

    echo '<div class="group-tabs">';
    echo '<div class="row1286">';
    echo '<div class="scroll-container">';
    echo '<ul class="style-list blog-category filter-wrapper-category tabs">';

    echo '<li class="btn-filter">' . __('Filter', 'mira') . '</li>';

    $all_link = get_post_type_archive_link('post');
    if ($current_term == '') {
        echo '<li class="category-item active tab"><a  class="category-post" href="' . $all_link . '">' . __('All', 'garvis') . '</a></li>';
    } else {
        echo '<li class="category-item tab"><a class="category-post" href="' . $all_link . '">' . __('All', 'garvis') . '</a></li>';
    }

    if ($terms && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            $color = get_term_meta($term->term_id, 'category_color', true);

            if ($current_term == $term->slug) {
                $activeTermId = $term->term_id;
                echo '<li class="category-item active active-none tab">';
                echo '<a class="category-post" href="' . get_term_link($term) . '" style="--hover-color: ' . esc_attr($color) . ';">' . $term->name . '</a>';
                echo '</li>';
            } else {
                if ($thisChildParent === $term->term_id) {
                    echo '<li class="category-item active tab">';
                    echo '<a class="category-post" href="' . get_term_link($term) . '" style="--hover-color: ' . esc_attr($color) . ';">' . $term->name . '</a>';
                    echo '</li>';
                } else {
                    echo '<li class="category-item tab">';
                    echo '<a class="category-post" href="' . get_term_link($term) . '" style="--hover-color: ' . esc_attr($color) . ';">' . $term->name . '</a></li>';
                }
            }
        }
    }

    echo '</ul>';
    echo '</div>';
    echo '</div>';
    echo '</div>';


    foreach ($terms as $parent_term) {
        $child_terms = get_terms(array(
            'taxonomy' => 'category',
            'hide_empty' => true,
            'parent' => $parent_term->term_id
        ));
        if ($current_term === $parent_term->slug) {
            if ($child_terms && !is_wp_error($child_terms)) {
                echo '<div class="wrapper-child-list-category">';
                echo '<div class="group-tabs-child">';
                echo '<div class="row1286">';
                echo '<div class="scroll-container">';
                echo '<ul class="child-list-category tabs">';
                foreach ($child_terms as $child) {
                    echo '<li class="child-category-item tab"><a href="' . get_term_link($child) . '">' . $child->name . '</a></li>';
                }
                echo '</ul>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        }
    }

    $child_terms = get_terms(array(
        'taxonomy' => 'category',
        'hide_empty' => true,
        'parent' => $thisChildParent
    ));

    echo '<div class="wrapper-child-list-category">';
    if ($child_terms && !is_wp_error($child_terms) && !empty($thisChildParent)) {
        echo '<div class="group-tabs-child">';
        echo '<div class="row1548">';
        echo '<div class="scroll-container">';
        echo '<ul class="child-list-category tabs">';
        foreach ($child_terms as $child) {
            if ($current_term == $child->slug) {
                echo '<li class="child-category-item active active-none tab">';
                echo '<a href="' . get_term_link($child) . '">' . $child->name . '</a>';
                echo '</li>';
            } else {
                echo '<li class="child-category-item tab"><a href="' . get_term_link($child) . '">' . $child->name . '</a></li>';
            }
        }
        echo '</ul>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
    echo '</div>';

    echo '<div class="row1548">';

    $args = array(
        'post_type' => 'post',
        'paged' => $current_page,
        'posts_per_page' => 6,
    );

    if ($current_term) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'category',
                'field' => 'slug',
                'terms' => $current_term
            )
        );
    }

    $query = new WP_Query($args);
    echo '<div class="group-posts">';
    if ($query->have_posts()) :
        echo '<div class="post-list filter-wrapper flex-wrapper">';
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="item-post">
                <?php get_template_part("/template-parts/single-post-blog") ?>
            </div>
        <?php endwhile;
        echo '</div>';
        echo '</div>';



        $max_pages = $query->max_num_pages;

        $current_page = get_query_var('paged') ? get_query_var('paged') : 1;

        echo '<div class="pagenavi-wrapper">';
        echo '<div class="wp-pagenavi row1164 btn-wrap">';


        echo '<div class="right-load-more">';
        if ($current_page < $max_pages) {
            echo '<a href="' . $load_more_link . '" class="load-more btn-global small">';
            echo '<span>';
            echo __("Show Less Articles", "mira");
            echo '</span>';
            echo '</a>';
        }

        echo '</div>';
        echo '</div>';
        echo '</div>';
    endif;
    echo '</div>';
    wp_reset_postdata();
    ?>

    </div>
</section>
