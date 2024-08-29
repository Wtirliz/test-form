<?php
/**
 * Block Name: Cards plan block
 *
 * This is the template that displays the Cards plan block.
 */

$title = get_field('title');
$cards = get_field('cards');
?>
<div class="cards-plan-block" id="card_plan">
    <div class="row1300">
        <?php if ($title) { ?>
            <h2 class="title-section title-h1">
                <?php echo $title ?>
            </h2>
        <?php } ?>
        <?php if ($cards) { ?>
            <div class="swiper swiper-cards-plan">
                <div class="swiper-wrapper">
                    <?php foreach ($cards as $card) {
                        $top_label = $card['top_label'];
                        $plan_name = $card['plan_name'];
                        $plan_description = $card['plan_description'];
                        $button = $card['button'];
                        $list = $card['list'];?>
                        <?php if ($top_label || $plan_name || $plan_description || $button || $list) { ?>
                            <div class="card-item swiper-slide">
                                <div class="top-card">
                                    <?php if ($top_label) { ?>
                                        <div class="top-label">
                                            <?php echo $top_label; ?>
                                        </div>
                                    <?php } ?>
                                    <?php if ($plan_name) { ?>
                                        <h3 class="plan-name">
                                            <?php echo $plan_name; ?>
                                        </h3>
                                    <?php } ?>
                                    <?php if ($plan_description) { ?>
                                        <div class="plan-description">
                                            <?php echo $plan_description; ?>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="bottom-card">
                                    <?php if( $button ) {
                                        $link_url = $button['url'];
                                        $link_title = $button['title'];
                                        $link_target = $button['target'] ? $button['target'] : '_self';
                                        ?>
                                        <a class="btn-global big" href="<?php echo esc_url( $link_url ); ?>"
                                           target="<?php echo esc_attr( $link_target ); ?>">
                                            <?php echo esc_html( $link_title ); ?>
                                        </a>
                                    <?php } ?>
                                    <?php if ($list) { ?>
                                       <div class="wys">
                                           <?php echo $list; ?>
                                       </div>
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


