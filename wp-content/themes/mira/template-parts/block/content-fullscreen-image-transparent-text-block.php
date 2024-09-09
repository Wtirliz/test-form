<?php
/**
 * Block Name: Fullscreen image transparent text block
 *
 * This is the template that displays the Fullscreen image transparent text block.
 */

$title = get_field('title_block');
$text = get_field('text_block');
$link = get_field('link_block');
$image = get_field('image');
$video = get_field('video');
$select = get_field('select_video_or_image');
?>

<?php if ($image || $video) { ?>
    <div class="big-image-section">
        <div class="row-full">
            <div class="big-image-wrapper">
                <?php if ($select === 'video') { ?>
                    <?php if (!empty($video)) { ?>
                        <video class="video-bg" autoplay muted playsinline loop>
                            <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                        </video>
                    <?php } ?>
                <?php } elseif ($select === 'image') { ?>
                    <?php if (!empty($image)) { ?>
                        <img class="image-bg"
                             srcset="<?php echo esc_url($image['url']); ?> 2x"
                             src="<?php echo esc_url($image['url']); ?>"
                             alt="<?php echo esc_attr($image['alt']); ?>"
                             title="<?php echo esc_attr($image['title']); ?>">
                    <?php } ?>
                <?php } ?>
                <?php if ($title || $text || $link) { ?>
                    <div class="row1548">
                        <div class="info-block">
                            <?php if ($title) { ?>
                                <h3>
                                    <?php echo $title; ?>
                                </h3>
                            <?php } ?>
                            <?php if ($text) { ?>
                                <div class="wys">
                                    <?php echo $text; ?>
                                </div>
                            <?php } ?>
                        </div>
                        <?php if( $link ) {
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn-global small" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                        <?php } ?>
                    </div>

                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>