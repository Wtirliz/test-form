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
                                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.58033 20.3009C5.07229 20.5615 4.49581 20.1048 4.59847 19.5217L5.69089 13.2963L1.05405 8.87923C0.621031 8.46595 0.846095 7.71047 1.42652 7.62887L7.87309 6.71282L10.7476 1.01779C11.0069 0.504487 11.7084 0.504487 11.9677 1.01779L14.8422 6.71282L21.2887 7.62887C21.8692 7.71047 22.0942 8.46595 21.6599 8.87923L17.0244 13.2963L18.1168 19.5217C18.2194 20.1048 17.643 20.5615 17.1349 20.3009L11.3557 17.3316L5.58033 20.3009Z" fill="#EFE464"/>
                                </svg>
                                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.58033 20.3009C5.07229 20.5615 4.49581 20.1048 4.59847 19.5217L5.69089 13.2963L1.05405 8.87923C0.621031 8.46595 0.846095 7.71047 1.42652 7.62887L7.87309 6.71282L10.7476 1.01779C11.0069 0.504487 11.7084 0.504487 11.9677 1.01779L14.8422 6.71282L21.2887 7.62887C21.8692 7.71047 22.0942 8.46595 21.6599 8.87923L17.0244 13.2963L18.1168 19.5217C18.2194 20.1048 17.643 20.5615 17.1349 20.3009L11.3557 17.3316L5.58033 20.3009Z" fill="#EFE464"/>
                                </svg>
                                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.58033 20.3009C5.07229 20.5615 4.49581 20.1048 4.59847 19.5217L5.69089 13.2963L1.05405 8.87923C0.621031 8.46595 0.846095 7.71047 1.42652 7.62887L7.87309 6.71282L10.7476 1.01779C11.0069 0.504487 11.7084 0.504487 11.9677 1.01779L14.8422 6.71282L21.2887 7.62887C21.8692 7.71047 22.0942 8.46595 21.6599 8.87923L17.0244 13.2963L18.1168 19.5217C18.2194 20.1048 17.643 20.5615 17.1349 20.3009L11.3557 17.3316L5.58033 20.3009Z" fill="#EFE464"/>
                                </svg>
                                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.58033 20.3009C5.07229 20.5615 4.49581 20.1048 4.59847 19.5217L5.69089 13.2963L1.05405 8.87923C0.621031 8.46595 0.846095 7.71047 1.42652 7.62887L7.87309 6.71282L10.7476 1.01779C11.0069 0.504487 11.7084 0.504487 11.9677 1.01779L14.8422 6.71282L21.2887 7.62887C21.8692 7.71047 22.0942 8.46595 21.6599 8.87923L17.0244 13.2963L18.1168 19.5217C18.2194 20.1048 17.643 20.5615 17.1349 20.3009L11.3557 17.3316L5.58033 20.3009Z" fill="#EFE464"/>
                                </svg>
                                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.58033 20.3009C5.07229 20.5615 4.49581 20.1048 4.59847 19.5217L5.69089 13.2963L1.05405 8.87923C0.621031 8.46595 0.846095 7.71047 1.42652 7.62887L7.87309 6.71282L10.7476 1.01779C11.0069 0.504487 11.7084 0.504487 11.9677 1.01779L14.8422 6.71282L21.2887 7.62887C21.8692 7.71047 22.0942 8.46595 21.6599 8.87923L17.0244 13.2963L18.1168 19.5217C18.2194 20.1048 17.643 20.5615 17.1349 20.3009L11.3557 17.3316L5.58033 20.3009Z" fill="#EFE464"/>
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
                                        <span>—<?php echo $author_reviews; ?></span>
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
                                            <span>—<?php echo $author_reviews; ?></span>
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
