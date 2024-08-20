<?php
/**
 * Block Name: Banner section about us
 *
 * This is the template that displays the Banner section about us.
 */

$description = get_field('description');
$image = get_field('image');
$video = get_field('video');
$select = get_field('select_video_or_image');
?>

<?php if ($image || $video) { ?>
    <div class="banner-full-section">
        <div class="row-full">
            <div class="banner-full-wrapper">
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
                    <div class="description-section">
                        <?php echo $description; ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>