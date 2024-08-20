<?php
/**
 * Block Name: Title two color section
 *
 * This is the template that displays the Title two color section.
 */
$titleBlack = get_field('title_black');
$titleGray = get_field('title_gray');
?>
<?php if ($titleBlack || $titleGray) { ?>
    <div class="title-two-color-section">
        <div class="row1156">
            <div class="title-two-color-wrapper">
                <?php if ($titleBlack) { ?>
                    <h2 class="title-color black">
                        <?php echo $titleBlack; ?>
                    </h2>
                <?php } ?>
                <?php if ($titleGray) { ?>
                    <h2 class="title-color gray">
                        <?php echo $titleGray; ?>
                    </h2>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
