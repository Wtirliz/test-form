<?php
/**
 * Block Name: Faq section
 *
 * This is the template that displays the Faq section.
 */

$visible = get_field('visible');
$title = get_field('title');
$text_before_title = get_field('text_before_title');
$tabs_cards = get_field('tabs_cards');

$banner_image_url = $block['data']['banner_image2'] ?? '';
$block_classes = $block['className'] ?? '';
$id_attr = ! empty( $block['anchor'] )
    ? ' id="' . esc_attr( $block['anchor'] ) . '"'
    : '';
if (is_admin() && $banner_image_url) {
    echo '<img src="' . esc_url($banner_image_url) . '" alt="" style="width:100%;max-width:900px;display:block;margin:auto;">';
}
?>
<?php if ($visible) { ?>
    <section <?php echo $id_attr; ?> class="faq-section <?php echo esc_attr( $block_classes ); ?>">
        <div class="row868">
            <?php if ($title || $text_before_title) { ?>
                <div class="title-block">
                    <?php if ($title) { ?>
                        <h2>
                            <?php echo $title; ?>
                        </h2>
                    <?php } ?>
                    <?php if ($text_before_title) { ?>
                        <div class="text">
                            <?php echo $text_before_title; ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php if ($tabs_cards) { ?>
                <div class="tabs">
                    <ul class="tab-list">
                        <?php $n = 0;
                        foreach ($tabs_cards as $tab) {
                            $n++;
                            $tab_name = $tab['tab_name'];
                            if ($tab_name) { ?>
                                <li class="tab-item" data-tab="<?php echo $n; ?>"><?php echo $tab_name; ?></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                    <?php $n = 0;
                    foreach ($tabs_cards as $tab) {
                        $n++;
                        $tab_content = $tab['tab_content'];
                        if ($tab_content) { ?>
                            <div class="tab-content" id="tab-<?php echo $n; ?>">
                                <?php foreach ($tab_content as $content) {
                                    $title_acc = $content['title_acc'];
                                    $content_acc = $content['content_acc'];
                                    if ($title_acc || $content_acc) { ?>
                                        <div class="accordion">
                                            <?php if ($title_acc) { ?>
                                                <h3 class="accordion-title">
                                                    <span class="title">
                                                        <?php echo $title_acc; ?>
                                                    </span>
                                                    <span class="sign"></span>
                                                </h3>
                                            <?php } ?>
                                            <?php if ($content_acc) { ?>
                                                <div class="accordion-content">
                                                    <div class="text-content_acc">
                                                        <?php echo $content_acc; ?>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>
