<?php
/**
 * Block Name: Text image block
 *
 * This is the template that displays the Text image block.
 */
$selectImageSide = get_field('select_image_side');
$selectMedia = get_field('select_video_or_image');
$image = get_field('image');
$video = get_field('video');
$info = get_field('info_section');
?>
<?php if ($image || $video || $info ) { ?>
    <div class="image-and-info-section">
        <div class="row1548">
            <div class="image-and-info-wrapper right">
                <?php if ($image || $video) { ?>
                    <div class="media-block">
                        <?php if ($selectMedia === 'video') { ?>
                            <?php if (!empty($video)) { ?>
                                <video class="video-bg" autoplay muted playsinline loop>
                                    <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                                </video>
                            <?php } ?>
                        <?php } elseif ($selectMedia === 'image') { ?>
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
                <?php if ($info) { ?>
                    <div class="info-block">
                        <?php echo $info; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
