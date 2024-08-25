<?php
/**
 * Block Name: Left text
 *
 * This is the template that displays the Left text.
 */
$text = get_field('text_content');
?>
<div class="left-text">
    <div class="row1286">
        <?php if ($text) { ?>
            <div class="text-content">
                <?php echo $text; ?>
            </div>
        <?php } ?>
    </div>
</div>