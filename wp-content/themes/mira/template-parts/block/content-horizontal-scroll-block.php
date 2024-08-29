<?php
/**
 * Block Name: Horizontal scroll block
 *
 * This is the template that displays the Horizontal scroll block.
 */
$title = get_field('title');
$text = get_field('text');
$gray_text = get_field('gray_text');
$button = get_field('button');
$cards = get_field('cards');
?>

<div class="horizontal-scroll-block">
    <div class="row1283">
        <div class="wrapper">
            <?php if ($title) { ?>
                <h2 class="title-h1">
                    <?php echo $title ?>
                </h2>
            <?php } ?>
            <?php if ($text) { ?>
                <p class="description">
                    <?php echo $text ?>
                </p>
            <?php } ?>
            <?php if ($gray_text) { ?>
                <p class="gray-description">
                    <?php echo $gray_text ?>
                </p>
            <?php } ?>
            <?php if ($button) {
                $link_url = $button['url'];
                $link_title = $button['title'];
                $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                <a class="link" href="<?php echo esc_url($link_url); ?>"
                   target="<?php echo esc_attr($link_target); ?>">
                    <?php echo esc_html($link_title); ?>
                </a>
            <?php } ?>
        </div>
        <?php if ($cards) { ?>
            <div class="horizontal-container">
                <div class="horizontal-wrapper">
                    <div class="horizontal-scroller">
                        <div class="row">
                            <?php foreach ($cards as $card) {
                                $image_card = $card['image_card'];
                                $title_card = $card['title_card'];
                                $description_card = $card['description_card'];
                                ?>
                                <?php if ($image_card || $title_card || $description_card) { ?>
                                    <div class="scroll-card">
                                        <?php if (($image_card)) { ?>
                                            <div class="img-wrap">
                                                <img src="<?php echo esc_url($image_card['url']); ?>"
                                                     srcset="<?php echo esc_url($image_card['url']); ?> 2x"
                                                     alt="<?php echo esc_attr($image_card['alt']); ?>"/>
                                            </div>
                                        <?php } ?>
                                        <?php if ($title_card) { ?>
                                            <div class="title-card">
                                                <?php echo $title_card ?>
                                            </div>
                                        <?php } ?>
                                        <?php if ($description_card) { ?>
                                            <div class="description-card">
                                                <?php echo $description_card ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper horizontalSwiperHome">
                    <div class="swiper-wrapper">
                        <?php foreach ($cards as $card) {
                            $image_card = $card['image_card'];
                            $title_card = $card['title_card'];
                            $description_card = $card['description_card'];
                            ?>
                            <?php if ($image_card || $title_card || $description_card) { ?>
                                <div class="swiper-slide scroll-card">
                                    <?php if (($image_card)) { ?>
                                        <div class="img-wrap">
                                            <img src="<?php echo esc_url($image_card['url']); ?>"
                                                 srcset="<?php echo esc_url($image_card['url']); ?> 2x"
                                                 alt="<?php echo esc_attr($image_card['alt']); ?>"/>
                                        </div>
                                    <?php } ?>
                                    <?php if ($title_card) { ?>
                                        <div class="title-card">
                                            <?php echo $title_card ?>
                                        </div>
                                    <?php } ?>
                                    <?php if ($description_card) { ?>
                                        <div class="description-card">
                                            <?php echo $description_card ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
        <?php } ?>
    </div>
</div>