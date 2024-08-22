<?php
/**
 * Block Name: Faq section global
 *
 * This is the template that displays the Faq section global.
 */

$visible = get_field('visible_section');
$titleQuestion = get_field('title_question', 'options');
$questions = get_field('questions', 'options');
?>
<?php if ($visible) { ?>
    <div class="small-faq-section">
        <div class="row1674">
            <div class="small-faq-wrapper">
                <?php if ($questions) { ?>
                    <?php if ($titleQuestion) { ?>
                        <h2>
                            <?php echo $titleQuestion ?>
                        </h2>
                    <?php } ?>
                    <div class="acc_faq">
                        <?php foreach ($questions as $questions_item) {
                            $title = $questions_item['question'];
                            $info = $questions_item['answer']; ?>
                            <div class="item">
                                <?php if ($title) { ?>
                                    <h3><?php echo $title ?>
                                        <span class="arrow-icon"></span>
                                    </h3>
                                <?php } ?>
                                <?php if ($info) { ?>
                                    <div class="info">
                                        <?php echo $info ?>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>

