<?php
/**
 * Block Name: Label cards
 *
 * This is the template that displays the Label cards.
 */

$title = get_field('title');
$text = get_field('text');
$cards = get_field('cards');
$link = get_field('link');
$text_after_link = get_field('text_after_link');
?>
<section class="label-cards" id="label_cards_block">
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
        </div>
        <?php if ($cards) { ?>
            <div id="logo-carousel" class="splide logos-static">
                <div class="splide__track">
                    <div class="cards splide__list">
                        <?php foreach ($cards as $card) {
                            $icon_card = $card['icon_card'];
                            if ($icon_card) { ?>
                                <div class="card-item splide__slide">
                                    <div class="icon-img">
                                        <img srcset="<?php echo esc_url($icon_card['url']); ?> 2x"
                                             src="<?php echo esc_url($icon_card['url']); ?>"
                                             alt="<?php echo esc_attr($icon_card['alt']); ?>">
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="row1312">
            <?php
            if ($link) {
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
                <div class="btn-wrap">
                    <a class="link" <?php echo with_fancybox($link_url, $link_target); ?>
                       target="<?php echo esc_attr($link_target); ?>">
                        <span class="text">
                            <?php echo esc_html($link_title); ?>
                        </span>
                        <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5303 6.53033C12.8232 6.23744 12.8232 5.76256 12.5303 5.46967L7.75736 0.6967C7.46447 0.403807 6.98959 0.403807 6.6967 0.6967C6.40381 0.989593 6.40381 1.46447 6.6967 1.75736L10.9393 6L6.6967 10.2426C6.40381 10.5355 6.40381 11.0104 6.6967 11.3033C6.98959 11.5962 7.46447 11.5962 7.75736 11.3033L12.5303 6.53033ZM0 6L-6.55671e-08 6.75L12 6.75L12 6L12 5.25L6.55671e-08 5.25L0 6Z" fill="#151542"/>
                        </svg>
                    </a>
                </div>
            <?php } ?>
            <?php if ($text_after_link) { ?>
                <div class="text_after_link">
                    <?php echo $text_after_link; ?>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<script>

</script>