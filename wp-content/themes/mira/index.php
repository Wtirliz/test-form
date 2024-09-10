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
$select_section_type = get_post_meta(get_option('page_for_posts'), 'select_section_type', true);
if ($select_section_type === 'pink'){
    $wrapper_class = 'pink';
} else {
    $wrapper_class = 'green';
}

$visible_faq = get_post_meta(get_option('page_for_posts'), 'visible_faq', true);
$titleQuestion = get_field('title_question', 'options');
$questions = get_field('questions', 'options');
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
            <div class="title-and-button-wrapper <?php echo $wrapper_class ?>">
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
                    <a class="btn-global big" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($visible_faq) { ?>
    <div class="small-faq-section">
        <div class="row1674">
            <div class="small-faq-wrapper">
                <?php if ($questions) { ?>
                    <?php if ($titleQuestion) { ?>
                        <h2>
                            <?php echo $titleQuestion ?>
                        </h2>
                    <?php } ?>
                    <div class="acc_faq">
                        <?php foreach ($questions as $questions_item) {
                            $title = $questions_item['question'];
                            $info = $questions_item['answer']; ?>
                            <div class="item">
                                <?php if ($title) { ?>
                                    <h3><?php echo $title ?>
                                        <span class="arrow-icon"></span>
                                    </h3>
                                <?php } ?>
                                <?php if ($info) { ?>
                                    <div class="info">
                                        <?php echo $info ?>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
<?php get_footer(); ?>