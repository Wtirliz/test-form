<?php
/**
 * Block Name: Subscribe form
 *
 * This is the template that displays the Subscribe form.
 */

$titleSubscribeForm = get_field('title_subscribe', 'options');
$subtitleSubscribeForm = get_field('subtitle_subscribe','options');
$descriptionSubscribeForm = get_field('description_subscribe','options');
$selectFormSubscribe = get_field('select_form_subscribe','options');
$titleThankYouSubscribe = get_field('title_thank_you_subscribe','options');
?>

<?php if ($selectFormSubscribe) { ?>
    <div id="subscribe-form" class="form-pop-up subscribe-form form-blog">
        <div class="modal-form">
            <?php if ($titleSubscribeForm || $subtitleSubscribeForm) { ?>
                <div class="title-block">
                    <?php if ($titleSubscribeForm) { ?>
                        <h2>
                            <?php echo $titleSubscribeForm; ?>
                        </h2>
                    <?php } ?>
                    <?php if ($subtitleSubscribeForm) { ?>
                        <div class="sub-title">
                            <?php echo $subtitleSubscribeForm; ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <div class="wrapper-form">

                <div class="form-content">
                    <?php echo do_shortcode('[contact-form-7 id="' . $selectFormSubscribe . '"]'); ?>
                </div>
                <div id="form-loader-<?php echo $selectFormSubscribe; ?>" class="form-loader">
                    <span class="loader-circle"></span>
                </div>
                <div id="thank-you-<?php echo $selectFormSubscribe; ?>" class="thank-you-pop-up">
                    <div class="thank-you-wrap">
                        <?php if ($titleThankYouSubscribe) { ?>
                            <h4>
                                <?php echo $titleThankYouSubscribe; ?>
                            </h4>
                        <?php } ?>
                    </div>
                </div>

            </div>
            <?php if ($descriptionSubscribeForm) { ?>
                <div class="description">
                    <?php echo $descriptionSubscribeForm; ?>
                </div>
            <?php } ?>
        </div>
    </div>
<?php } ?>