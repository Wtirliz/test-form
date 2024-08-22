<?php
/**
 * Block Name: contact-us-section
 *
 * This is the template that displays the Contact us section.
 */

$title_for_contact_form = get_field('title_for_contact_form', 'options');
$select_form = get_field('select_form', 'options');
?>
<?php if ($title_for_contact_form || $select_form ) { ?>
    <div id="contact-form" class="contact-form-section">
        <div class="white-background row1836">
            <div class="contact-form">
                <div class="wrapper-form">
                    <div class="text-container">
                        <?php if ($title_for_contact_form) { ?>
                            <h2>
                                <?php echo $title_for_contact_form; ?>
                            </h2>
                        <?php } ?>
                    </div>
                    <?php if ($select_form) { ?>
                        <div class="form-content">
                            <?php echo do_shortcode('[contact-form-7 id="' . $select_form . '"]'); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
