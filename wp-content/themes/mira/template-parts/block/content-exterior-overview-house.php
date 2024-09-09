<?php
/**
 * Block Name: Exterior overview house block
 *
 * This is the template that displays the Exterior overview house block.
 */
$title = get_field('title');
$image = get_field('image');
$mobile_image = get_field('mobile_image');
$tabs = get_field('tabs');
?>

<div class="exterior-overview-house">
    <div class="row-full">
        <div class="wrapper">
            <?php if (($image || $mobile_image)) { ?>
                <div class="image-wrapper">
                    <div class="img-wrap">
                        <img class="img-desktop" src="<?php echo esc_url($image['url']); ?>"
                             srcset="<?php echo esc_url($image['url']); ?> 2x"
                             alt="<?php echo esc_attr($image['alt']); ?>"/>
                        <img class="img-mobile" src="<?php echo esc_url($mobile_image['url']); ?>"
                             srcset="<?php echo esc_url($mobile_image['url']); ?> 2x"
                             alt="<?php echo esc_attr($mobile_image['alt']); ?>"/>
                    </div>
                    <?php if ($title) { ?>
                        <h2>
                            <?php echo $title ?>
                        </h2>
                    <?php } ?>
                    <?php if ($tabs) { ?>
                        <div class="absolute-wrap">
                            <div class="item-circle">
                                <svg class="svg-desktop" width="140" height="139" viewBox="0 0 140 139" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="69.8047" cy="69.5156" r="68.5125" stroke="white" stroke-width="1.6"
                                            stroke-dasharray="6 6"/>
                                </svg>
                                <svg class="svg-mobile" width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="33.5" cy="33.5" r="32.7" stroke="white" stroke-width="1.6" stroke-dasharray="6 6" />
                                </svg>
                            </div>
                            <div class="info-wrap">
                                <?php foreach ($tabs as $tab) {
                                    $circle_title = $tab['circle_title'];
                                    $circle_description = $tab['circle_description'];
                                    $element_direction = $tab['element_direction'];
                                    $element_direction_mobile = $tab['element_direction_mobile'];
                                    ?>
                                    <div class="info-item
                                    <?php if ($element_direction === 'reverse') { echo 'reverse'; } ?>
                                    <?php if ($element_direction_mobile === 'reverse') { echo 'reverse-mobile'; } ?>">
                                        <?php echo $element_direction_mobile === 'reverse_mobile ' ?>
                                        <?php if ($circle_title) { ?>
                                            <div class="circle-title">
                                                <?php echo $circle_title ?>
                                            </div>
                                        <?php } ?>
                                        <?php if ($circle_description) { ?>
                                            <div class="circle-description">
                                                <?php echo $circle_description ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($tabs) { ?>
                        <div class="tabs">
                            <?php foreach ($tabs as $tab) {
                                $tab_title = $tab['tab_title'];
                                $circle_position_x = $tab['circle_position_x'];
                                $circle_position_y = $tab['circle_position_y'];
                                $circle_position_x_mobile = $tab['circle_position_x_mobile'];
                                $circle_position_y_mobile = $tab['circle_position_y_mobile'];
                                ?>
                                <div class="item"
                                     data-position-x="<?php echo $circle_position_x ?>"
                                     data-position-y="<?php echo $circle_position_y ?>"
                                     data-position-x-mobile="<?php echo $circle_position_x_mobile ?>"
                                     data-position-y-mobile="<?php echo $circle_position_y_mobile ?>">
                                    <?php if ($tab_title) { ?>
                                        <div class="item-title">
                                            <?php echo $tab_title ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if ($tabs) { ?>
                        <div class="points points_mobile">
                            <?php foreach ($tabs as $tab) {
                                $circle_position_x_mobile = $tab['circle_position_x_mobile'];
                                $circle_position_y_mobile = $tab['circle_position_y_mobile'];
                                ?>
                                <div class="item" style="left: <?php echo $circle_position_x_mobile ?>%; top: <?php echo $circle_position_y_mobile ?>%;"
                                     data-position-x-mobile="<?php echo $circle_position_x_mobile ?>"
                                     data-position-y-mobile="<?php echo $circle_position_y_mobile ?>">
                                    <?php if ($tab_title) { ?>
                                        <div class="item-title">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="3.77051" cy="3.99561" r="3.5" fill="white"/>
                                            </svg>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if ($tabs) { ?>
                        <div class="points points_desk">
                            <?php foreach ($tabs as $tab) {
                                $circle_position_x = $tab['circle_position_x'];
                                $circle_position_y = $tab['circle_position_y'];
                                ?>
                                <div class="item" style="left: <?php echo $circle_position_x ?>%; top: <?php echo $circle_position_y ?>%;"
                                     data-position-x="<?php echo $circle_position_x ?>"
                                     data-position-y="<?php echo $circle_position_y ?>">
                                    <?php if ($tab_title) { ?>
                                        <div class="item-title">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="3.77051" cy="3.99561" r="3.5" fill="white"/>
                                            </svg>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>