<?php
/**
 * Block Name: Start default section
 *
 * This is the template that displays the Start default section block.
 */

?>

<section class="start-default-section">
    <div class="banner-block-default">
        <div class="row868">
            <div class="title-page">
                <h1><?php the_title();?></h1>
                <?php
                    if (get_the_modified_time() != get_the_time()) {
                        echo '<div class="last-update">Last update: ' . get_the_modified_date('F Y') . '</div>';
                    }
                ?>
            </div>
        </div>
    </div>
