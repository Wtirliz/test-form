<?php
/**
 * Block Name: Title and button section
 *
 * This is the template that displays the Title and button section.
 */
$title = get_field('title');
$button = get_field('link');
$select_section_type = get_field('select_section_type');
if ($select_section_type === 'pink'){
    $wrapper_class = 'pink';
} else {
    $wrapper_class = 'green';
}
?>
<?php if ($title || $button) { ?>
    <div class="title-and-button-section">
        <div class="row1548">
            <div class="title-and-button-wrapper <?php echo $wrapper_class ?>">
                <?php if ($title) { ?>
                    <h2 class="title-big">
                        <?php echo $title; ?>
                    </h2>
                <?php } ?>
                <?php if ($button) {
                    $link_url = $button['url'];
                    $link_title = $button['title'];
                    $link_target = $button['target'] ? $button['target'] : '_self';
                    ?>
                    <a class="btn-global big" href="<?php echo esc_url($link_url); ?>"
                       target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
