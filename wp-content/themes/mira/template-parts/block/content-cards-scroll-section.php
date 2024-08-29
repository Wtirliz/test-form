<?php
/**
 * Block Name: Cards plan block
 *
 * This is the template that displays the Cards plan block.
 */

$title = get_field('title');
$cards = get_field('cards');
?>
<div class="cards-scroll-block" id="card_scroll">
    <div class="row1286">
        <?php if ($title) { ?>
            <h2 class="title-section title-h1">
                <?php echo $title ?>
            </h2>
        <?php } ?>
        <?php if ($cards) { ?>
            <div class="swiper swiper-scroll-cards">
                <div class="swiper-wrapper">
                    <?php $a = 0;
                    foreach ($cards as $card) {
                        $a++;
                        $title_card = $card['title_card'];
                        $card_description = $card['card_description'];
                        $button = $card['button']; ?>
                        <?php if ($title_card || $card_description || $button) { ?>
                            <div class="card-item swiper-slide">
                                <div class="left-content">
                                    <div class="num large-number">
                                        <?php echo $a; ?>
                                    </div>
                                    <div class="text-content">
                                        <?php if ($title_card) { ?>
                                            <h3 class="card-title">
                                                <?php echo $title_card; ?>
                                            </h3>
                                        <?php } ?>
                                        <?php if ($card_description) { ?>
                                            <div class="description">
                                                <?php echo $card_description; ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="right-content">
                                    <?php if( $button ) {
                                        $link_url = $button['url'];
                                        $link_title = $button['title'];
                                        $link_target = $button['target'] ? $button['target'] : '_self';
                                        ?>
                                        <a class="btn-global small" href="<?php echo esc_url( $link_url ); ?>"
                                           target="<?php echo esc_attr( $link_target ); ?>">
                                            <?php echo esc_html( $link_title ); ?>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        <?php } ?>
    </div>
</div>


