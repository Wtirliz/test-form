<?php
/**
 * Block Name: Two images section
 *
 * This is the template that displays the Two images section.
 */
$gallery = get_field('gallery');
$selectMedia = get_field('select_video_or_image');
?>
<?php if ($gallery) { ?>
    <div class="two-images-section">
        <div class="row1548">
           <div class="flex-wrapper">
               <?php foreach ($gallery as $image_item) {
                   $image = $image_item['image'];
                   $video = $image_item['video'];
                   $description = $image_item['description'];
                   $selectMedia = $image_item['select_video_or_image'];
                   if ($image || $description || $video) { ?>
                       <div class="media-block">
                           <?php if ($selectMedia === 'video') { ?>
                               <?php if (!empty($video)) { ?>
                                   <video class="video" autoplay muted playsinline loop>
                                       <source type="video/mp4" src="<?php echo esc_url($video['url']); ?>">
                                       <source src="<?php echo esc_url($video['url']); ?>" type="video/webm">
                                   </video>
                               <?php } ?>
                           <?php } elseif ($selectMedia === 'image') { ?>
                               <?php if (!empty($image)) { ?>
                                   <img class="image"
                                        srcset="<?php echo esc_url($image['url']); ?> 2x"
                                        src="<?php echo esc_url($image['url']); ?>"
                                        alt="<?php echo esc_attr($image['alt']); ?>"
                                        title="<?php echo esc_attr($image['title']); ?>">
                               <?php } ?>
                           <?php } ?>
                           <?php if ($description) { ?>
                               <span class="description">
                                   <?php echo $description; ?>
                               </span>
                           <?php } ?>
                       </div>
                   <?php } ?>
               <?php } ?>
           </div>
        </div>
    </div>
<?php } ?>