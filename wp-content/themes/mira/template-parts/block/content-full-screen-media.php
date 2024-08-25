<?php
/**
 * Block Name: Full screen media block
 *
 * This is the template that displays the Full screen media block.
 */

$image = get_field('image');
$video = get_field('video');
$select = get_field('select_video_or_image');
$description = get_field('description');
?>

<?php if ($image || $video || $description) { ?>
    <div class="big-image-section">
        <div class="row-full">
            <div class="big-image-wrapper">
                <?php if ($select === 'video') { ?>
                    <?php if (!empty($video)) { ?>
                        <video class="video-bg" autoplay muted playsinline loop>
                            <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                        </video>
                    <?php } ?>
                <?php } elseif ($select === 'image') { ?>
                    <?php if (!empty($image)) { ?>
                        <img class="image-bg"
                             srcset="<?php echo esc_url($image['url']); ?> 2x"
                             src="<?php echo esc_url($image['url']); ?>"
                             alt="<?php echo esc_attr($image['alt']); ?>"
                             title="<?php echo esc_attr($image['title']); ?>">
                    <?php } ?>
                <?php } ?>
                <?php if ($description) { ?>
                    <span class="description">
                                   <?php echo $description; ?>
                               </span>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>