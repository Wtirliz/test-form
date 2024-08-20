<?php
/**
 * Block Name: Title page section
 *
 * This is the template that displays the Title page section.
 */
$title = get_field('title');
$descriptionBlack = get_field('description_black');
$descriptionGray = get_field('description_gray');
?>
<div class="title-page-section">
    <div class="row1286">
        <?php if ($title || $descriptionBlack || $descriptionGray) { ?>
            <div class="title-page-wrapper">
                <?php if ($title) { ?>
                    <h1>
                        <?php echo $title; ?>
                    </h1>
                <?php } ?>
                <?php if ($descriptionBlack) { ?>
                    <div class="description black">
                        <?php echo $descriptionBlack; ?>
                    </div>
                <?php } ?>
                <?php if ($descriptionGray) { ?>
                    <div class="description gray">
                        <?php echo $descriptionGray; ?>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
