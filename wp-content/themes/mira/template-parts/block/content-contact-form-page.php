<?php
/**
 * Block Name: contact-us-section
 *
 * This is the template that displays the Contact us section.
 */

$title_for_contact_form = get_field('title_for_contact_form');
$subtitle_for_contact_form = get_field('subtitle_for_contact_form');
$select_form = get_field('select_form');
$background = get_field('background');
$text_modal = get_field( 'text_modal', 'options' );
$logo_modal = get_field( 'logo_modal', 'options' );
?>
<?php if ($select_form) { ?>
        <div class="contact-form-container">
            <picture>
                <?php if (!empty($background)) { ?>
                    <img class="image-bg"
                         srcset="<?php echo esc_url($background['url']); ?> 2x"
                         src="<?php echo esc_url($background['url']); ?>"
                         alt="<?php echo esc_attr($background['alt']); ?>"
                         title="<?php echo esc_attr($background['title']); ?>">
                <?php } ?>
            </picture>
            <div class="form-content">
                <?php if ($title_for_contact_form) { ?>
                    <h1>
                        <?php echo $title_for_contact_form; ?>
                    </h1>
                <?php } ?>
                <?php if ($subtitle_for_contact_form) { ?>
                    <p>
                        <?php echo $subtitle_for_contact_form; ?>
                    </p>
                <?php } ?>
                <?php echo do_shortcode('[contact-form-7 id="' . $select_form . '"]'); ?>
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
                                Continue
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php } ?>
