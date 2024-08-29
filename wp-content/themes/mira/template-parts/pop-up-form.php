<?php
$select_video_or_image_pop_up = get_field('select_video_or_image_pop_up', 'options');
$image_pop_up = get_field('image_pop_up', 'options');
$video_pop_up = get_field('video_pop_up', 'options');
$text_on_the_image_pop_up = get_field('text_on_the_image_pop_up', 'options');
$title_form_pop_up = get_field('title_form_pop_up', 'options');
$description_form_pop_up = get_field('description_form_pop_up', 'options');
$select_a_form_pop_up = get_field('select_a_form_pop_up', 'options');
$logo_modal = get_field('logo_modal', 'options');
$text_modal = get_field('text_modal', 'options');

?>

<div class="pop-up-form" id="pop-up-form">
    <div class="row1326">
        <div class="wrapper">
            <div class="close-button-form"></div>
            <div class="form-content">
                <?php if ($title_form_pop_up) { ?>
                    <div class="title-form">
                        <?php echo $title_form_pop_up; ?>
                    </div>
                <?php } ?>
                <?php if ($description_form_pop_up) { ?>
                    <p>
                        <?php echo $description_form_pop_up; ?>
                    </p>
                <?php } ?>
                <?php echo do_shortcode('[contact-form-7 id="' . $select_a_form_pop_up . '"]'); ?>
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
            <?php if( $video_pop_up || $image_pop_up ) { ?>
                <div class="media-wrapper">
                    <?php if ($select_video_or_image_pop_up === 'video') { ?>
                        <?php if (!empty($video_pop_up)) { ?>
                            <video class="video-bg" autoplay muted playsinline loop>
                                <source type="video/mp4" src="<?php echo esc_url($video_pop_up['url']); ?>">
                            </video>
                        <?php } ?>
                    <?php } elseif ($select_video_or_image_pop_up === 'image') { ?>
                        <?php if (!empty($image_pop_up)) { ?>
                            <img class="image-bg"
                                 srcset="<?php echo esc_url($image_pop_up['url']); ?> 2x"
                                 src="<?php echo esc_url($image_pop_up['url']); ?>"
                                 alt="<?php echo esc_attr($image_pop_up['alt']); ?>"
                                 title="<?php echo esc_attr($image_pop_up['title']); ?>">
                        <?php } ?>
                    <?php } ?>
                    <?php if( $text_on_the_image_pop_up ) { ?>
                        <h2>
                            <?php echo $text_on_the_image_pop_up ?>
                        </h2>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>