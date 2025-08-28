<?php
/**
 * Block Name: Text block
 *
 * This is the template that displays the Text block.
 */

$text_content = get_field('text_content');
?>
<section class="text-block">
    <div class="row1312">
        <?php if ($text_content ) { ?>
            <div class="text-content">
                <?php echo $text_content; ?>
            </div>
        <?php } ?>
    </div>
</section>