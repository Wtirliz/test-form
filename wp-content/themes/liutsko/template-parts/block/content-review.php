<?php
/**
 * Block Name: Review
 *
 * This is the template that displays the Review.
 */

$title = get_field('title');
$text = get_field('text');
$swiper_review = get_field('cards');
$button_color = get_field('button_color');
?>
<section class="review" id="review_block">
    <div class="background">
        <div class="row1312">
            <div class="title-content">
                <?php if ($title) { ?>
                    <h2 class="title">
                        <?php echo $title; ?>
                    </h2>
                <?php } ?>
                <div class="btn-control">
                    <div class="swiper-btn-prev">
                        <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.292893 8.70711C-0.0976311 8.31658 -0.0976311 7.68342 0.292893 7.29289L6.65685 0.928932C7.04738 0.538408 7.68054 0.538408 8.07107 0.928932C8.46159 1.31946 8.46159 1.95262 8.07107 2.34315L2.41421 8L8.07107 13.6569C8.46159 14.0474 8.46159 14.6805 8.07107 15.0711C7.68054 15.4616 7.04738 15.4616 6.65685 15.0711L0.292893 8.70711ZM18 8V9H1V8V7H18V8Z" fill="#151542"/>
                        </svg>
                    </div>
                    <div class="swiper-btn-next">
                        <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.7071 8.70711C18.0976 8.31658 18.0976 7.68342 17.7071 7.29289L11.3431 0.928932C10.9526 0.538408 10.3195 0.538408 9.92893 0.928932C9.53841 1.31946 9.53841 1.95262 9.92893 2.34315L15.5858 8L9.92893 13.6569C9.53841 14.0474 9.53841 14.6805 9.92893 15.0711C10.3195 15.4616 10.9526 15.4616 11.3431 15.0711L17.7071 8.70711ZM0 8V9H17V8V7H0V8Z" fill="#151542"/>
                        </svg>
                    </div>
                </div>
            </div>
            <?php if ($swiper_review) { ?>
                <div class="swiper swiper-reviews">
                    <div class="swiper-wrapper">
                        <?php foreach ($swiper_review as $item) {
                            $review_text = $item['review_text'];
                            $name = $item['name'];
                            $company = $item['company'];
                            if ($review_text || $name || $company) { ?>
                                <div class="swiper-slide">
                                    <?php if ($review_text) { ?>
                                        <div class="review-text">
                                            <?php echo esc_html($review_text)?>
                                        </div>
                                    <?php } ?>
                                    <div class="bottom-content-review">
                                        <?php if ($name) { ?>
                                            <div class="name">
                                                <?php echo esc_html($name)?>
                                            </div>
                                        <?php } ?>
                                        <?php if ($company) { ?>
                                            <div class="company"><?php echo esc_html($company)?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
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