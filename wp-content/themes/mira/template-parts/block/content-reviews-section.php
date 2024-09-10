<?php
/**
 * Block Name: Slider cases block
 *
 * This is the template that displays the Slider cases block.
 */
$title = get_field('title');
$reviews = get_field('reviews');
?>
<div class="slider-reviews " >
    <div class="row1300">
        <?php if ($title) { ?>
            <h2>
                <?php echo esc_html($title)?>
            </h2>
        <?php } ?>
        <?php if ($reviews) { ?>
            <div class="swiper swiper-reviews">
                <div class="swiper-wrapper">
                    <?php foreach ($reviews as $item) {
                        $star_rank = $item['star_rank'];
                        $image = $item['image'];
                        $text_reviews = $item['text_reviews'];
                        $author_reviews = $item['author_reviews'];
                        $company_name = $item['company_name'];?>
                        <div class="swiper-slide slide-reviews">
                            <div class="rating <?php echo $star_rank;?>">
                                <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.3573 0L15.5662 7.71509L23.8953 8.38282L17.5494 13.8187L19.4882 21.9465L12.3573 17.591L5.22647 21.9465L7.16524 13.8187L0.819356 8.38282L9.14844 7.71509L12.3573 0Z" fill="#EFE464"/>
                                </svg>
                                <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.3573 0L15.5662 7.71509L23.8953 8.38282L17.5494 13.8187L19.4882 21.9465L12.3573 17.591L5.22647 21.9465L7.16524 13.8187L0.819356 8.38282L9.14844 7.71509L12.3573 0Z" fill="#EFE464"/>
                                </svg>
                                <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.3573 0L15.5662 7.71509L23.8953 8.38282L17.5494 13.8187L19.4882 21.9465L12.3573 17.591L5.22647 21.9465L7.16524 13.8187L0.819356 8.38282L9.14844 7.71509L12.3573 0Z" fill="#EFE464"/>
                                </svg>
                                <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.3573 0L15.5662 7.71509L23.8953 8.38282L17.5494 13.8187L19.4882 21.9465L12.3573 17.591L5.22647 21.9465L7.16524 13.8187L0.819356 8.38282L9.14844 7.71509L12.3573 0Z" fill="#EFE464"/>
                                </svg>
                                <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.3573 0L15.5662 7.71509L23.8953 8.38282L17.5494 13.8187L19.4882 21.9465L12.3573 17.591L5.22647 21.9465L7.16524 13.8187L0.819356 8.38282L9.14844 7.71509L12.3573 0Z" fill="#EFE464"/>
                                </svg>
                            </div>
                            <div class="image">
                                <?php if (!empty($image)) { ?>
                                    <img class="image-bg"
                                         srcset="<?php echo esc_url($image['url']); ?> 2x"
                                         src="<?php echo esc_url($image['url']); ?>"
                                         alt="<?php echo esc_attr($image['alt']); ?>"
                                         title="<?php echo esc_attr($image['title']); ?>">
                                <?php } ?>
                            </div>
                            <?php if ($text_reviews || $author_reviews || $company_name) { ?>
                                <div class="text-content">
                                    <?php if ($text_reviews || $author_reviews) { ?>
                                    <h3 class="title-h3">
                                        <?php echo $text_reviews; ?>
                                        <span><?php echo $author_reviews; ?></span>
                                    </h3>
                                    <?php } ?>
                                    <?php if ($company_name) { ?>
                                        <p>
                                            <?php echo $company_name; ?>
                                        </p>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="swiper swiper-reviews-bottom">
                <div class="swiper-wrapper">
                    <?php foreach ($reviews as $item) {
                        $text_reviews = $item['text_reviews'];
                        $author_reviews = $item['author_reviews'];
                        $company_name = $item['company_name'];?>
                        <div class="swiper-slide slide-reviews">
                            <?php if ($text_reviews || $author_reviews || $company_name) { ?>
                                <div class="text-content">
                                    <?php if ($text_reviews || $author_reviews) { ?>
                                        <h3 class="title-h3">
                                            <?php echo $text_reviews; ?>
                                            <span><?php echo $author_reviews; ?></span>
                                        </h3>
                                    <?php } ?>
                                    <?php if ($company_name) { ?>
                                        <p>
                                            <?php echo $company_name; ?>
                                        </p>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        <?php } ?>
    </div>
</div>
