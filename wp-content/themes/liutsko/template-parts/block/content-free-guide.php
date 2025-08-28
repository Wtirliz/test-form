<?php
/**
 * Block Name: Free guide
 *
 * This is the template that displays the Free guide.
 */

$title = get_field('title');
$text = get_field('text');
$button_color = get_field('button');
$image = get_field('image');
?>
<section class="free-guide" id="free_guide">
    <div class="background">
        <div class="row1312">
            <?php if ($title || $button_color || $text) { ?>
                <div class="left-content">
                    <?php if ($title) { ?>
                        <h2 class="title">
                            <?php echo $title; ?>
                        </h2>
                    <?php } ?>
                    <?php if ($text) { ?>
                        <p class="text">
                            <?php echo $text; ?>
                        </p>
                    <?php } ?>
                    <div class="btn-wrap">
                        <?php
                        if ($button_color) {
                            $link_url = $button_color['url'];
                            $link_title = $button_color['title'];
                            $link_target = $button_color['target'] ? $button_color['target'] : '_self';
                            ?>
                            <a class="btn-green" <?php echo with_fancybox($link_url, $link_target); ?>
                               target="<?php echo esc_attr($link_target); ?>">
                                <span class="text">
                                    <?php echo esc_html($link_title); ?>
                                </span>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <?php if (!empty($image)) { ?>
                <div class="right-content">
                    <img class="desk" srcset="<?php echo esc_url($image['url']); ?> 2x"
                         src="<?php echo esc_url($image['url']); ?>"
                         alt="<?php echo esc_attr($image['alt']); ?>">
                </div>
        <?php } ?>
        </div>
    </div>
</section>