<?php
/**
 * Block Name: Image and text block
 *
 * This is the template that displays the Image and text block.
 */
$select_image_side = get_field('select_image_side');
$select_video_or_image = get_field('select_video_or_image');
$image = get_field('image');
$video = get_field('video');
$subtitle = get_field('subtitle');
$title = get_field('title');
$description = get_field('description');
$button = get_field('button');

if ($select_image_side === "left") {
    $wrap = "left";
} else {
    $wrap = "right";
}

?>

<div class="image-and-text-block">
    <div class="row1548">
        <div class="image-and-info-wrapper <?php echo $wrap; ?>">
            <?php if ($image || $video) { ?>
                <div class="media-block">
                    <?php if ($select_video_or_image === 'video') { ?>
                        <?php if (!empty($video)) { ?>
                            <video class="video-bg" autoplay muted playsinline loop>
                                <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                            </video>
                        <?php } ?>
                    <?php } elseif ($select_video_or_image === 'image') { ?>
                        <?php if (!empty($image)) { ?>
                            <img class="image-bg"
                                 srcset="<?php echo esc_url($image['url']); ?> 2x"
                                 src="<?php echo esc_url($image['url']); ?>"
                                 alt="<?php echo esc_attr($image['alt']); ?>"
                                 title="<?php echo esc_attr($image['title']); ?>">
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php if ($subtitle || $title || $description || $button) { ?>
                <div class="info-block">
                    <?php if ($subtitle) { ?>
                        <div class="subtitle">
                            <?php echo $subtitle ?>
                        </div>
                    <?php } ?>
                    <?php if ($title) { ?>
                        <h3 class="title">
                            <?php echo $title ?>
                        </h3>
                    <?php } ?>
                    <?php if ($description) { ?>
                        <p class="description">
                            <?php echo $description ?>
                        </p>
                    <?php } ?>
                    <?php if ($button) {
                        $link_url = $button['url'];
                        $link_title = $button['title'];
                        $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                        <a class="button-gray" href="<?php echo esc_url($link_url); ?>"
                           target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

