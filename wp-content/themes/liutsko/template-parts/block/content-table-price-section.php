<?php
/**
 * Block Name: Table price section
 *
 * This is the template that displays the End default section block.
 */
$title = get_field('title');
$titlePage = get_field('title_page');
$table = get_field('table');
$groupStarter = get_field('group_starter');
?>

<section class="table-price-section">
    <?php if ($title) { ?>
        <div class="title-price-block">
            <div class="row1014">
                <?php if ($titlePage) { ?>
                    <h1>
                        <?php echo $title; ?>
                    </h1>
                <?php } else { ?>
                    <h2>
                        <?php echo $title; ?>
                    </h2>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    <?php if ($table || $groupStarter) { ?>
        <div class="table-block">
            <div class="row1312">
                <div class="table-block-wrap">
                    <?php if ($table) { ?>
                        <div class="tabs">
                            <ul class="tabs__navigation">
                                <?php foreach ($table as $tabIndex => $tab) {
                                    $title_tab = $tab['title_tab'];
                                    if ($title_tab) { ?>
                                        <li class="tabs__title <?php echo $tabIndex === 0 ? 'active' : ''; ?>">
                                            <span class="label"><?php echo esc_html($title_tab); ?></span>
                                        </li>
                                    <?php } ?>
                                <?php } ?>
                            </ul>
                            <div class="tabs__content">
                                <?php foreach ($table as $tabIndex => $tab) {
                                    $contentTab = $tab['content_tab'];
                                    if (!$contentTab) continue;

                                    $columns = [];
                                    foreach ($contentTab as $row) {
                                        $cells = $row['row_price'];
                                        foreach ($cells as $colIndex => $cell) {
                                            $columns[$colIndex][] = $cell;
                                        }
                                    }

                                    $row_titles = $columns[0] ?? [];

                                    $columnTabs = array_slice($columns, 1, 3, true);
                                    ?>
                                    <?php if ($contentTab) { ?>
                                        <div class="tabs__body"
                                             style="<?php echo $tabIndex === 0 ? '' : 'display:none'; ?>">
                                            <?php foreach ($contentTab as $contentTab_item) {
                                                $row_items = $contentTab_item['row_price'];
                                                ?>
                                                <div class="row-items-desktop">
                                                    <?php foreach ($row_items as $row_item) {
                                                        $select_item = $row_item['select_item'];
                                                        $title_column = $row_item['title_column'];
                                                        $title_column_popular = $row_item['title_column_popular'];
                                                        $name_row = $row_item['name_row'];
                                                        $price_column = $row_item['price_column'];
                                                        $text_column_item = $row_item['text_column_item'];
                                                        $button = $row_item['button'];
                                                        $checked_item = $row_item['checked_item'];
                                                        $small_text = $row_item['small_text'];
                                                        $link_small_text = $row_item['link_small_text'];
                                                        ?>
                                                        <div class="row-item">
                                                            <?php if ($select_item === 'check') { ?>
                                                                <?php if ($checked_item) { ?>
                                                                    <div class="check-column">
                                                                        <svg version="1.0"
                                                                             xmlns="http://www.w3.org/2000/svg"
                                                                             width="23px" height="28px"
                                                                             viewBox="0 0 21.000000 21.000000"
                                                                             preserveAspectRatio="xMidYMid meet">
                                                                            <g transform="translate(0.000000,21.000000) scale(0.100000,-0.100000)"
                                                                               fill="#000000" stroke="none">
                                                                                <path d="M131 125 c-16 -36 -35 -65 -40 -65 -6 0 -17 13 -26 30 -10 19 -20 27
-30 24 -18 -7 -18 -8 -1 -43 37 -72 67 -62 120 38 41 78 42 81 22 81 -8 0 -28
-29 -45 -65z"/>
                                                                            </g>
                                                                        </svg>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <div class="check-column">
                                                                        <svg fill="#fe4a23" width="23px" height="28px"
                                                                             viewBox="0 0 1920 1920"
                                                                             xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M797.32 985.882 344.772 1438.43l188.561 188.562 452.549-452.549 452.548 452.549 188.562-188.562-452.549-452.548 452.549-452.549-188.562-188.561L985.882 797.32 533.333 344.772 344.772 533.333z"/>
                                                                        </svg>
                                                                    </div>
                                                                <?php } ?>
                                                            <?php } else { ?>
                                                                <?php if ($title_column) { ?>
                                                                    <div class="title-column">
                                                                        <?php echo $title_column; ?>
                                                                    </div>
                                                                    <?php if ($title_column_popular) { ?>
                                                                        <div class="popular-title">
                                                                            <svg width="92" height="92"
                                                                                 viewBox="0 0 97 97"
                                                                                 fill="none"
                                                                                 xmlns="http://www.w3.org/2000/svg">
                                                                                <path d="M96.5 60V97L48.25 48.75L0 0.5H37L96.5 60Z"
                                                                                      fill="#36E28C"/>
                                                                                <path d="M22.1551 10.8974L27.7816 5.27089L28.9665 6.45584L27.0358 12.016L32.5918 10.0811L33.7768 11.2661L28.1503 16.8926L27.0316 15.7739L30.4829 12.3226L25.8922 13.8805L25.1672 13.1554L26.725 8.56473L23.2737 12.016L22.1551 10.8974ZM31.8835 20.7915C30.1806 19.0886 30.1226 16.6607 31.8213 14.962C33.5242 13.2592 35.9728 13.2964 37.6757 14.9993C39.3868 16.7104 39.4158 19.1591 37.7171 20.8578C36.0184 22.5565 33.5946 22.5026 31.8835 20.7915ZM32.9773 16.1097C31.8752 17.2118 31.8876 18.7157 32.9276 19.7557C33.9799 20.8081 35.4715 20.8081 36.5736 19.706C37.6674 18.6122 37.6881 17.0999 36.6357 16.0475C35.5917 15.0034 34.0711 15.0159 32.9773 16.1097ZM36.6856 22.9337L38.1067 23.1616C37.8292 23.9695 37.9617 24.8479 38.6371 25.5232C39.1757 26.0618 39.8635 26.2275 40.2281 25.8629C40.601 25.4901 40.3814 24.8727 39.9215 23.9902C39.1798 22.5691 38.6288 21.3551 39.7143 20.2696C40.775 19.209 42.3701 19.6937 43.323 20.6466C44.3423 21.6659 44.45 22.9668 44.1807 23.9488L42.7057 23.7002C42.8714 23.0456 42.8797 22.2252 42.2831 21.6286C41.8481 21.1936 41.2307 21.0403 40.862 21.409C40.4104 21.8606 40.7543 22.3371 41.21 23.29C41.8936 24.7194 42.4861 25.8837 41.3757 26.994C40.2736 28.0961 38.6164 27.5244 37.6137 26.5217C36.5282 25.4362 36.2589 24.0316 36.6856 22.9337ZM44.5662 24.0442L45.5605 23.0499L50.1926 27.682L49.1983 28.6763L47.4415 26.9196L42.8094 31.5517L41.6949 30.4372L46.327 25.8051L44.5662 24.0442ZM47.9556 36.6896L46.8328 35.5668L52.4552 29.9445L54.9162 32.4056C56.1385 33.6278 56.1799 35.1691 55.0737 36.2753C54.013 37.336 52.4469 37.3194 51.2246 36.0972L49.8864 34.7589L47.9556 36.6896ZM52.6085 32.0368L50.8559 33.7894L52.1237 35.0572C52.741 35.6745 53.4454 35.6083 53.926 35.1276C54.4356 34.618 54.4936 33.922 53.8763 33.3046L52.6085 32.0368ZM54.5352 43.4432C52.8324 41.7404 52.7744 39.3124 54.4731 37.6137C56.1759 35.9109 58.6246 35.9482 60.3274 37.651C62.0386 39.3622 62.0676 41.8108 60.3688 43.5095C58.6701 45.2082 56.2464 45.1544 54.5352 43.4432ZM55.629 38.7614C54.5269 39.8635 54.5394 41.3675 55.5793 42.4074C56.6317 43.4598 58.1232 43.4598 59.2253 42.3577C60.3191 41.2639 60.3398 39.7516 59.2875 38.6993C58.2434 37.6552 56.7228 37.6676 55.629 38.7614ZM59.5652 48.2992L58.4424 47.1764L64.0647 41.5541L66.5258 44.0151C67.7481 45.2374 67.7895 46.7787 66.6833 47.8849C65.6226 48.9456 64.0565 48.929 62.8342 47.7067L61.496 46.3685L59.5652 48.2992ZM64.218 43.6464L62.4655 45.399L63.7333 46.6668C64.3506 47.2841 65.055 47.2178 65.5356 46.7372C66.0452 46.2276 66.1032 45.5316 65.4859 44.9142L64.218 43.6464ZM65.9086 54.8166C64.4668 53.3748 64.3715 51.5394 65.7222 50.1887L69.2108 46.7001L70.3253 47.8146L66.8616 51.2783C66.0992 52.0407 66.1655 53.0682 66.9113 53.814C67.6571 54.5598 68.6846 54.6261 69.4469 53.8637L72.9107 50.4L74.0252 51.5145L70.5366 55.0031C69.1859 56.3538 67.3505 56.2585 65.9086 54.8166ZM74.6882 61.4998L73.7229 62.4652L69.5755 58.3178L75.202 52.6913L76.3207 53.81L71.6596 58.4711L74.6882 61.4998ZM74.8749 63.6171L73.6816 62.4239L81.5786 59.0679L82.863 60.3523L79.5111 68.2534L78.3179 67.0601L79.0056 65.5437L76.3954 62.9335L74.8749 63.6171ZM77.6011 62.3576L79.5733 64.3298L81.0565 60.8826L77.6011 62.3576ZM81.1851 69.9191L80.0623 68.7963L85.6846 63.174L88.1664 65.6558C89.3887 66.878 89.4508 68.3986 88.3736 69.4758C87.6568 70.1926 86.6749 70.3873 85.7385 70.0144L84.7773 73.5196L83.5509 72.2932L84.45 69.0988L83.2277 67.8765L81.1851 69.9191ZM85.8379 65.2663L84.1972 66.907L85.4858 68.1955C86.1031 68.8129 86.7992 68.7549 87.2259 68.3281C87.6941 67.8599 87.7438 67.1722 87.1265 66.5548L85.8379 65.2663Z"
                                                                                      fill="#212168"/>
                                                                            </svg>
                                                                        </div>
                                                                    <?php } ?>
                                                                <?php } ?>
                                                                <?php if ($name_row) { ?>
                                                                    <div class="name-row">
                                                                        <?php echo $name_row; ?>
                                                                    </div>
                                                                <?php } ?>
                                                                <?php if ($price_column) { ?>
                                                                    <?php if ($small_text) { ?>
                                                                            <?php if ($link_small_text):
                                                                            $link_url = $link_small_text;
                                                                            $link_target = '_self';
                                                                            ?>
                                                                            <a class="price-column small-text"
                                                                                <?php echo with_fancybox($link_url, $link_target); ?>
                                                                               target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($price_column); ?>
                                                                                <svg width="13" height="12"
                                                                                     viewBox="0 0 13 12"
                                                                                     fill="none"
                                                                                     xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M12.5303 6.53033C12.8232 6.23744 12.8232 5.76256 12.5303 5.46967L7.75736 0.6967C7.46447 0.403806 6.98959 0.403806 6.6967 0.6967C6.40381 0.989593 6.40381 1.46447 6.6967 1.75736L10.9393 6L6.6967 10.2426C6.40381 10.5355 6.40381 11.0104 6.6967 11.3033C6.98959 11.5962 7.46447 11.5962 7.75736 11.3033L12.5303 6.53033ZM0 6L-6.55671e-08 6.75L12 6.75L12 6L12 5.25L6.55671e-08 5.25L0 6Z"
                                                                                          fill="#151542"/>
                                                                                </svg>
                                                                                <?php endif; ?>
                                                                            </a>

                                                                    <?php } else { ?>
                                                                        <div class="price-column">
                                                                            <?php echo $price_column; ?>
                                                                        </div>
                                                                    <?php } ?>
                                                                <?php } ?>
                                                                <?php if ($text_column_item) { ?>
                                                                    <div class="text-item">
                                                                        <?php echo $text_column_item; ?>
                                                                    </div>
                                                                <?php } ?>
                                                                <?php if ($button):
                                                                    $link_url = $button['url'];
                                                                    $link_title = $button['title'];
                                                                    $link_target = $button['target'] ? $button['target'] : '_self';
                                                                    ?>
                                                                    <a class="btn-green"
                                                                        <?php echo with_fancybox($link_url, $link_target); ?>
                                                                       target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                                                <?php endif; ?>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                            <div class="row-items-mobile">
                                                <div class="row-item-nav">
                                                    <?php foreach ($columnTabs as $colIndex => $colData) {
                                                        $title = $colData[0]['title_column'] ?? '';
                                                        ?>
                                                        <div class="row-item-title js-mobile-tab-nav <?php echo ($colIndex === 1) ? 'active' : ''; ?>"
                                                             data-tab="mob-tab-<?php echo $tabIndex . '-' . $colIndex; ?>">
                                                            <div class="title-column"><?php echo esc_html($title); ?></div>
                                                        </div>
                                                    <?php } ?>
                                                </div>

                                                <?php foreach ($columnTabs as $colIndex => $colData) { ?>
                                                    <div class="row-item-content js-mobile-tab-content"
                                                         id="mob-tab-<?php echo $tabIndex . '-' . $colIndex; ?>"
                                                         style="<?php echo ($colIndex === 1) ? '' : 'display:none'; ?>">
                                                        <?php foreach ($colData as $rowIndex => $cell) {
                                                            $name_row = $row_titles[$rowIndex]['name_row'] ?? '';
                                                            ?>
                                                            <div class="row-item">
                                                                <?php if ($name_row) { ?>
                                                                    <div class="name-row"><?php echo esc_html($name_row); ?></div>
                                                                <?php } ?>

                                                                <?php if ($cell['select_item'] === 'check') { ?>
                                                                    <?php if ($cell['checked_item']) { ?>
                                                                        <div class="check-column">
                                                                            <svg version="1.0"
                                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                                 width="23px" height="28px"
                                                                                 viewBox="0 0 21.000000 21.000000"
                                                                                 preserveAspectRatio="xMidYMid meet">
                                                                                <g transform="translate(0.000000,21.000000) scale(0.100000,-0.100000)"
                                                                                   fill="#000000" stroke="none">
                                                                                    <path d="M131 125 c-16 -36 -35 -65 -40 -65 -6 0 -17 13 -26 30 -10 19 -20 27
-30 24 -18 -7 -18 -8 -1 -43 37 -72 67 -62 120 38 41 78 42 81 22 81 -8 0 -28
-29 -45 -65z"/>
                                                                                </g>
                                                                            </svg>
                                                                        </div>
                                                                    <?php } else { ?>
                                                                        <div class="check-column">
                                                                            <svg fill="#fe4a23" width="23px"
                                                                                 height="28px"
                                                                                 viewBox="0 0 1920 1920"
                                                                                 xmlns="http://www.w3.org/2000/svg">
                                                                                <path d="M797.32 985.882 344.772 1438.43l188.561 188.562 452.549-452.549 452.548 452.549 188.562-188.562-452.549-452.548 452.549-452.549-188.562-188.561L985.882 797.32 533.333 344.772 344.772 533.333z"/>
                                                                            </svg>
                                                                        </div>
                                                                    <?php } ?>
                                                                <?php } else { ?>
                                                                    <?php if (!empty($cell['price_column'])) { ?>
                                                                        <?php
                                                                        $price_column = $cell['price_column'];
                                                                        $small_text = $cell['small_text'] ?? false;
                                                                        $link_small_text = $cell['link_small_text'] ?? '';
                                                                        ?>
                                                                        <div class="price-column<?php echo $small_text ? ' small-text' : ''; ?>">
                                                                            <?php if ($small_text && $link_small_text): ?>
                                                                                <?php
                                                                                $link_url = $link_small_text;
                                                                                $link_target = '_self';
                                                                                ?>
                                                                                <a class="small-text"
                                                                                    <?php echo with_fancybox($link_url, $link_target); ?>
                                                                                   target="<?php echo esc_attr($link_target); ?>">
                                                                                    <?php echo esc_html($price_column); ?>
                                                                                    <svg width="13" height="12"
                                                                                         viewBox="0 0 13 12"
                                                                                         fill="none"
                                                                                         xmlns="http://www.w3.org/2000/svg">
                                                                                        <path d="M12.5303 6.53033C12.8232 6.23744 12.8232 5.76256 12.5303 5.46967L7.75736 0.6967C7.46447 0.403806 6.98959 0.403806 6.6967 0.6967C6.40381 0.989593 6.40381 1.46447 6.6967 1.75736L10.9393 6L6.6967 10.2426C6.40381 10.5355 6.40381 11.0104 6.6967 11.3033C6.98959 11.5962 7.46447 11.5962 7.75736 11.3033L12.5303 6.53033ZM0 6L-6.55671e-08 6.75L12 6.75L12 6L12 5.25L6.55671e-08 5.25L0 6Z"
                                                                                              fill="#151542"/>
                                                                                    </svg>
                                                                                </a>
                                                                            <?php else: ?>
                                                                                <?php echo esc_html($price_column); ?>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    <?php } ?>

                                                                    <?php if (!empty($cell['text_column_item'])) { ?>
                                                                        <div class="text-item"><?php echo $cell['text_column_item']; ?></div>
                                                                    <?php } ?>

                                                                    <?php if (!empty($cell['button'])):
                                                                        $link_url = $cell['button']['url'];
                                                                        $link_title = $cell['button']['title'];
                                                                        $link_target = $cell['button']['target'] ? $cell['button']['target'] : '_self';
                                                                        ?>
                                                                        <a class="btn-green"
                                                                            <?php echo with_fancybox($link_url, $link_target); ?>
                                                                           target="<?php echo esc_attr($link_target); ?>">
                                                                            <?php echo esc_html($link_title); ?>
                                                                        </a>
                                                                    <?php endif; ?>
                                                                <?php } ?>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($groupStarter) {
                        $title_price = $groupStarter['title_price'];
                        $price = $groupStarter['price'];
                        $analytics = $groupStarter['analytics'];
                        $benefits = $groupStarter['benefits'];
                        $link = $groupStarter['link'];
                        ?>
                        <div class="block-or">
                            <?php esc_html_e('OR', 'wpwp'); ?>
                        </div>
                        <div class="last-row-items">
                            <?php if ($title_price) { ?>
                                <div class="title-column">
                                    <?php echo str_replace('-', '&#8209;', $title_price); ?>
                                </div>
                            <?php } ?>
                            <?php if ($price) { ?>
                                <div class="price-column">
                                    <div class="price-title">
                                        <?php esc_html_e('Price', 'wpwp'); ?>
                                    </div>
                                    <div class="column-item">
                                        <?php echo $price; ?>
                                    </div>
                                    <?php if ($link):
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <div class="column-btn">
                                            <a class="btn-green" <?php echo with_fancybox($link_url, $link_target); ?>
                                               target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php } ?>
                            <?php if ($analytics) { ?>
                                <div class="analytics-column">
                                    <div class="price-title">
                                        <?php esc_html_e('Analytics Included', 'wpwp'); ?>
                                    </div>
                                    <div class="column-item">
                                        <?php echo $analytics; ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($benefits) { ?>
                                <div class="benefits-column">
                                    <div class="price-title">
                                        <?php esc_html_e('Benefits', 'wpwp'); ?>
                                    </div>
                                    <div class="column-item">
                                        <?php echo $benefits; ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($link):
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                                <div class="column-btn mobile">
                                    <a class="btn-green" <?php echo with_fancybox($link_url, $link_target); ?>
                                       target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</section>