<?php
/**
 * Block Name: Steps section
 *
 * This is the template that displays the Steps section.
 */
$selectImageSide = get_field('select_image_side');
$selectMedia = get_field('select_video_or_image');
$image = get_field('image');
$video = get_field('video');
$title = get_field('title');
$subHeading = get_field('sub_heading');
$info = get_field('info_section');
$link = get_field('link');
?>
<?php if ($image || $video || $title || $info || $link) { ?>
    <div class="image-and-info-section steps-section">
        <div class="row1548">
            <div class="image-and-info-wrapper <?php echo $selectImageSide; ?>">
                <?php if ($image || $video) { ?>
                    <div class="media-block">
                        <?php if ($selectMedia === 'video') { ?>
                            <?php if (!empty($video)) { ?>
                                <video class="video-bg" autoplay muted playsinline loop>
                                    <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                                </video>
                            <?php } ?>
                        <?php } elseif ($selectMedia === 'image') { ?>
                            <?php if (!empty($image)) { ?>
                                <img class="image-bg"
                                     srcset="<?php echo esc_url($image['url']); ?> 2x"
                                     src="<?php echo esc_url($image['url']); ?>"
                                     alt="<?php echo esc_attr($image['alt']); ?>"
                                     title="<?php echo esc_attr($image['title']); ?>">
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
                <?php if ($title || $info || $link) { ?>
                    <div class="info-block">
                        <?php if ($subHeading) { ?>
                            <div class="sub-heading">
                                <?php echo $subHeading; ?>
                            </div>
                        <?php } ?>
                        <?php if ($title) { ?>
                            <h3>
                                <?php echo $title; ?>
                            </h3>
                        <?php } ?>
                        <?php if ($info) { ?>
                            <div class="wys">
                                <p><?php echo $info; ?></p>
                            </div>
                        <?php } ?>
                        <?php if( $link ) {
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a class="btn-arrow" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
