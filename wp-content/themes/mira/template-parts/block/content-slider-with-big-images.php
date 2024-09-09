<?php
/**
 * Block Name: Slider with big images block
 *
 * This is the template that displays the Slider with big images block.
 */
$slides = get_field('slides');
$title = get_field('title');
?>

<div class="slider-with-big-images">
    <div class="row-full">
        <div class="wrapper">
            <?php if ($slides) { ?>
                <div class="swiper swiper-with-big-images">
                    <div class="swiper-wrapper">
                        <?php foreach ($slides as $slide) {
                            $image = $slide['image'];
                            ?>
                            <div class="swiper-slide">
                                <?php if (($image)) { ?>
                                    <div class="img-wrap">
                                        <img src="<?php echo esc_url($image['url']); ?>"
                                             srcset="<?php echo esc_url($image['url']); ?> 2x"
                                             alt="<?php echo esc_attr($image['alt']); ?>"/>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <div class="row1548 container_tabs">
                <?php if ($slides) { ?>
                    <div class="slide-text">
                        <?php if ($title) { ?>
                            <div class="slide-title">
                                <?php echo $title ?>
                            </div>
                        <?php } ?>
                        <div class="slides-wrapper tabs">
                            <?php foreach ($slides as $slide) {
                                $subtitle = $slide['subtitle'];
                                $description = $slide['description'];
                                ?>
                                <div class="slide-text-item tab-title">
                                    <?php if ($subtitle) { ?>
                                        <div class="slide-subtitle">
                                            <?php echo $subtitle ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                        <?php foreach ($slides as $slide) {
                            $description = $slide['description'];
                            ?>
                            <?php if ($description) { ?>
                                <p class="slide-description tab-content">
                                    <?php echo $description ?>
                                </p>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
                <?php if ($slides) { ?>
                    <div class="slide-btn">
                        <?php foreach ($slides as $slide) {
                            $button = $slide['button'];
                            ?>
                            <?php if ($button) {
                                $link_url = $button['url'];
                                $link_title = $button['title'];
                                $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                                <a class="btn-global small" href="<?php echo esc_url($link_url); ?>"
                                   target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>