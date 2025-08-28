<?php
/**
 * Block Name: Subscribe form
 *
 * This is the template that displays the Subscribe form.
 */

$titleContactForm = get_field('title_contact_form', 'options');
$subtitleContactForm = get_field('subtitle_contact_form', 'options');
$selectContactForm = get_field('select_contact_form', 'option');
$titleThankYouContactForm = get_field('title_thank_you_contact_form', 'option');
?>
<?php if ($selectContactForm) { ?>
    <div id="contact-form-modal" class="form-pop-up contact-form-pop-up">
        <div class="modal-form">
            <div class="wrapper-form">
                <div class="form-content">
                    <?php if ($titleContactForm) { ?>
                        <h2>
                            <?php echo $titleContactForm; ?>
                        </h2>
                    <?php } ?>
                    <?php if ($subtitleContactForm) { ?>
                        <div class="description">
                            <?php echo $subtitleContactForm; ?>
                        </div>
                    <?php } ?>
                    <?php echo do_shortcode('[contact-form-7 id="' . $selectContactForm . '"]'); ?>
                </div>
                <div id="form-loader-<?php echo $selectContactForm; ?>" class="form-loader">
                    <span class="loader-circle"></span>
                </div>
                <div id="thank-you-<?php echo $selectContactForm; ?>" class="thank-you-pop-up">
                    <div class="thank-you-wrap">
                        <?php if ($titleThankYouContactForm) { ?>
                            <h2>
                                <?php echo $titleThankYouContactForm; ?>
                            </h2>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>