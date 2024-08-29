<?php
/**
 * Block Name: Form block
 *
 * This is the template that displays the Form block.
 */
$select_video_or_image = get_field('select_video_or_image');
$image = get_field('image');
$video = get_field('video');
$text_on_the_image = get_field('text_on_the_image');
$title_form = get_field('title_form');
$description_form = get_field('description_form');
$select_a_form = get_field('select_a_form');
$logo_modal = get_field('logo_modal', 'options');
$text_modal = get_field('text_modal', 'options');

?>

<div class="form-gutenberg-block">
    <div class="row1326">
        <div class="wrapper">
            <?php if( $video || $image ) { ?>
                <div class="media-wrapper">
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
                    <?php if( $text_on_the_image ) { ?>
                        <h2>
                            <?php echo $text_on_the_image ?>
                        </h2>
                    <?php } ?>
                </div>
            <?php } ?>
            <div class="form-content">
                <?php if ($title_form) { ?>
                    <div class="title-form">
                        <?php echo $title_form; ?>
                    </div>
                <?php } ?>
                <?php if ($description_form) { ?>
                    <p>
                        <?php echo $description_form; ?>
                    </p>
                <?php } ?>
                <?php echo do_shortcode('[contact-form-7 id="' . $select_a_form . '"]'); ?>
                <div class="modal-thanks" id="m-thanks">
                    <div class="modal-thanks_wrapper">
                        <div class="container">
                            <?php if ($logo_modal) { ?>
                                <div class="logo">
                                    <img src="<?php echo $logo_modal; ?>" alt="logo">
                                </div>
                            <?php } ?>
                            <?php if ($text_modal) { ?>
                                <p><?php echo $text_modal; ?></p>
                            <?php } ?>
                            <div class="btn-global small" id="close">
                                <?php echo __('Continue', 'mira') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>