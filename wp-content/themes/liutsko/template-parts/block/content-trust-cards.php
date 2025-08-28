<?php
/**
 * Block Name: Trust cards
 *
 * This is the template that displays the Trust cards.
 */

$title = get_field('title');
$text = get_field('text');
$cards = get_field('cards');
$button_color = get_field('button_color');
?>
<section class="trust-cards" id="trust_cards_block">
    <div class="background">
        <div class="row1312">
            <?php if ($title || $text) { ?>
                <?php if ($title) { ?>
                    <h2 class="title">
                        <?php echo $title; ?>
                    </h2>
                <?php } ?>
                <?php if ($text) { ?>
                    <p class="text">
                        <?php echo $text; ?>
                    </p>
                <?php } ?>
            <?php } ?>
            <?php if ($cards) { ?>
                <div class="cards">
                    <?php foreach ($cards as $card) {
                        $icon_card = $card['icon_card'];
                        if ($icon_card) { ?>
                            <div class="card-item">
                                <div class="icon-img">
                                    <img srcset="<?php echo esc_url($icon_card['url']); ?> 2x"
                                         src="<?php echo esc_url($icon_card['url']); ?>"
                                         alt="<?php echo esc_attr($icon_card['alt']); ?>">
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php
            if ($button_color) {
                $link_url = $button_color['url'];
                $link_title = $button_color['title'];
                $link_target = $button_color['target'] ? $button_color['target'] : '_self';
                ?>
                <div class="btn-wrap">
                    <a class="btn-green" <?php echo with_fancybox($link_url, $link_target); ?>
                       target="<?php echo esc_attr($link_target); ?>">
                        <span class="text">
                            <?php echo esc_html($link_title); ?>
                        </span>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>