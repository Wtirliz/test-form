<?php
/**
 * Block Name: FAQ
 *
 * This is the template that displays the FAQ block.
 */
$title_content = get_field('title_content');
$accordion_faq = get_field('accordion_faq');
?>
<?php if ($accordion_faq) { ?>
    <section class="faq-content">
        <div class="row1548">
            <?php if ($title_content) { ?>
                <div class="title_content">
                    <?php echo $title_content; ?>
                </div>
            <?php } ?>
            <div class="acc_faq">
                <?php foreach ($accordion_faq as $item) {
                    $title = $item['question'];
                    $text = $item['answer'];
                    if ($title) { ?>
                        <div class="item">
                            <h3 class="title">
                                <span class="text"><?php echo esc_html($title); ?></span>
                                <span class="icon">
                                </span>
                            </h3>
                            <?php if ($text) { ?>
                                <div class="info">
                                    <div class="container">
                                        <?php echo $text; ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </section>
<?php } ?>