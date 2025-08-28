<?php
/**
 * Block Name: Test banner
 *
 * This is the template that displays the Test banner.
 */
$visible_section = get_field('visible_section_test_banner');
$title_section = get_field('title_section_test_banner');
$title_section_heading = get_field('title_section_heading_test_banner');
$heading = get_allowed_heading_tag($title_section_heading, 'h2');
$imageBG = get_field('background_image_test_banner');
$firstImage = get_field('first_image_test_banner');
$secondImage = get_field('second_image_test_banner');
$titleForm = get_field('title_form_test_banner');
$contentForm = get_field('contact_form_test_banner');

$banner_image_url = $block['data']['banner_image'] ?? '';
$block_classes = $block['className'] ?? '';
$id_attr = !empty($block['anchor'])
    ? ' id="' . esc_attr($block['anchor']) . '"'
    : '';
if (is_admin() && $banner_image_url) {
    echo '<img src="' . esc_url($banner_image_url) . '" alt="" style="width:100%;max-width:900px;display:block;margin:auto;">';
}
?>

<?php if ($visible_section) { ?>
    <section <?php echo $id_attr; ?> class="test-banner <?php echo esc_attr($block_classes); ?>">
        <div class="row1061">
            <div class="test-banner-wrapper flex">
                <div class="left-content">
                    <?php if (!empty($imageBG)) {
                        $is_svg = false;
                        if (isset($imageBG['url'])) {
                            $is_svg = strtolower(pathinfo($imageBG['url'], PATHINFO_EXTENSION)) === 'svg';
                        } ?>
                        <?php if ($is_svg) { ?>
                            <div class="svg-block">
                                <?php imgSvg($imageBG['url']); ?>
                            </div>
                        <?php } else { ?>
                            <div class="image-block">
                                <img class="bg-image"
                                     srcset="<?php echo esc_url($imageBG['url']); ?> 2x"
                                     src="<?php echo esc_url($imageBG['url']); ?>"
                                     alt="<?php echo esc_attr($imageBG['alt']); ?>"
                                     title="<?php echo esc_attr($imageBG['title']); ?>">
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <?php if ($firstImage) {
                        $first_image = $firstImage['first_image'];
                        $positionY = $firstImage['position_vertical'];
                        $positionX = $firstImage['position_horizontal'];
                        ?>
                        <?php if (!empty($first_image)) { ?>
                            <div class="first-image-wrap"
                                 style="top:<?php echo esc_attr($positionY); ?>%; left:<?php echo esc_attr($positionX); ?>%;">
                                <img class="first-image"
                                     srcset="<?php echo esc_url($first_image['url']); ?> 2x"
                                     src="<?php echo esc_url($first_image['url']); ?>"
                                     alt="<?php echo esc_attr($first_image['alt']); ?>"
                                     title="<?php echo esc_attr($first_image['title']); ?>">
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <?php if ($secondImage) {
                        $second_image = $secondImage['second_image'];
                        $positionY = $secondImage['position_vertical'];
                        $positionX = $secondImage['position_horizontal'];
                        ?>
                        <?php if (!empty($second_image)) { ?>
                            <div class="second-image-wrap"
                                 style="top:<?php echo esc_attr($positionY); ?>%; left:<?php echo esc_attr($positionX); ?>%;">
                                <img class="second-image"
                                     srcset="<?php echo esc_url($second_image['url']); ?> 2x"
                                     src="<?php echo esc_url($second_image['url']); ?>"
                                     alt="<?php echo esc_attr($second_image['alt']); ?>"
                                     title="<?php echo esc_attr($second_image['title']); ?>">
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <?php if ($title_section) { ?>
                        <<?php echo esc_attr($heading); ?>>
                            <?php echo $title_section; ?>
                        </<?php echo esc_attr($heading); ?>>
                    <?php } ?>
                </div>
                <?php if ($contentForm) { ?>
                    <div class="right-content">
                        <?php if ($titleForm) { ?>
                            <h3>
                                <?php echo $titleForm; ?>
                            </h3>
                        <?php } ?>
                        <?php echo do_shortcode('[contact-form-7 id="' . $contentForm . '"]'); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php } ?>