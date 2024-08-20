<?php
/**
 * Block Name: Text block
 *
 * This is the template that displays the Text block.
 */
$text = get_field('text_content');
?>
<div class="text-block">
    <div class="row634">
        <?php if ($text) { ?>
            <div class="text-content">
                <?php echo $text; ?>
            </div>
        <?php } ?>
        <a href="#" class="btn-global big">
            Get my Quote
        </a>
        <a href="#" class="link">
            Get my Quote
        </a>
    </div>
</div>