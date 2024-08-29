<?php
/**
 * Block Name: Banner section home
 *
 * This is the template that displays the Banner section home.
 */

$title = get_field('title');
$description = get_field('description');
$button_text = get_field('button_text');
$select_video_or_image = get_field('select_video_or_image');
$image = get_field('image');
$video = get_field('video');
?>


<div class="banner-section-home">
    <div class="row-full">
        <div class="banner-full-wrapper">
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
            <?php if( $title || $description || $button_text ) { ?>
                <div class="text-wrap">
                    <?php if( $title ) { ?>
                        <h1 class="title-h2">
                            <?php echo $title ?>
                        </h1>
                    <?php } ?>
                    <?php if ($description) { ?>
                        <div class="description">
                            <?php echo $description; ?>
                        </div>
                    <?php } ?>
                    <?php if( $button_text ) { ?>
                        <a href="#" class="pop-up-form-button">
                            <?php echo $button_text ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
