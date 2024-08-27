<?php
/**
 *   Archive blog
 **/
get_header();
$title_blog = get_post_meta(get_option('page_for_posts'), 'title_blog', true);
$descriptionBlack_blog = get_post_meta(get_option('page_for_posts'), 'description_black_blog', true);
$descriptionGray_blog = get_post_meta(get_option('page_for_posts'), 'description_gray_blog', true);
$current_post_id = get_the_ID();

$title_bottom_section = get_post_meta(get_option('page_for_posts'), 'title_bottom_section', true);
$button_bottom_section = get_post_meta(get_option('page_for_posts'), 'button_bottom_section', true);
?>
    <div class="title-page-section">
        <div class="row1286">
            <?php if ($title_blog || $descriptionBlack_blog || $descriptionGray_blog) { ?>
                <div class="title-page-wrapper">
                    <?php if ($title_blog) { ?>
                        <h1>
                            <?php echo $title_blog; ?>
                        </h1>
                    <?php } ?>
                    <?php if ($descriptionBlack_blog) { ?>
                        <div class="description black">
                            <?php echo $descriptionBlack_blog; ?>
                        </div>
                    <?php } ?>
                    <?php if ($descriptionGray_blog) { ?>
                        <div class="description gray">
                            <?php echo $descriptionGray_blog; ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
<?php get_template_part('/template-parts/filter-blog'); ?>
<?php if ($title_bottom_section || $button_bottom_section) { ?>
    <div class="title-and-button-section">
        <div class="row1548">
            <div class="title-and-button-wrapper">
                <?php if ($title_bottom_section) { ?>
                    <h2 class="title-big">
                        <?php echo $title_bottom_section; ?>
                    </h2>
                <?php } ?>
                <?php if( $button_bottom_section ) {
                    $link_url = $button_bottom_section['url'];
                    $link_title = $button_bottom_section['title'];
                    $link_target = $button_bottom_section['target'] ? $button_bottom_section['target'] : '_self';
                    ?>
                    <a class="btn-pink" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
<?php get_footer(); ?>