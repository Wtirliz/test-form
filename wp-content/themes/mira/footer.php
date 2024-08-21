</div>
<footer>
<div class="wrap">
	<?php if ( get_field( 'copyright', 'options' ) ): ?>
	<div class="copyright">
		Copyright &copy; <?php echo date( "Y" ); ?> <?php the_field( 'copyright', 'options' ); ?>
	</div>
	<?php endif; ?>
	<div class="s-link">
		<?php get_template_part( 'components/social', 'icons' ); ?>
	</div>
</div>
</footer>
<?php
$image_menu = get_field( 'image_menu', 'options' );
$additional_links = get_field( 'additional_links', 'options' );
$privacy_links = get_field( 'privacy_links', 'options' );
$text_after_the_picture = get_field( 'text_after_the_picture', 'options' );
$form_subscribe = get_field( 'form_subscribe', 'options' );
?>
<div class="mobile_menu_container desctop_hide cfx">
    <div class="row1670">
        <?php if ($additional_links) { ?>
            <div class="left-content additional_link">
                <?php foreach ($additional_links as $item) {
                    $link = $item['link_item'];?>
                    <?php if( $link ) {
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                        <a href="<?php echo esc_url( $link_url ); ?>"
                           target="<?php echo esc_attr( $link_target ); ?>">
                            <?php echo esc_html( $link_title ); ?>
                        </a>
                    <?php } ?>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="center-content">
            <nav class="mobile_nav">
                <?php
                $mobile_nav = array(
                    'theme_location' => 'main_menu',
                    'menu'           => '',
                    'container'      => false,
                    'menu_class'     => 'level_a'
                );
                wp_nav_menu( $mobile_nav );
                ?>
            </nav>
            <div class="bottom-content">
                <div class="wrapper-links">
                    <?php if ($additional_links) { ?>
                        <div class="additional_link">
                            <?php foreach ($additional_links as $item) {
                                $link = $item['link_item'];?>
                                <?php if( $link ) {
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url( $link_url ); ?>"
                                       target="<?php echo esc_attr( $link_target ); ?>">
                                        <?php echo esc_html( $link_title ); ?>
                                    </a>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if ($privacy_links) { ?>
                        <div class="privacy-links">
                            <?php foreach ($privacy_links as $item) {
                                $link = $item['link_item'];?>
                                <?php if( $link ) {
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url( $link_url ); ?>"
                                       target="<?php echo esc_attr( $link_target ); ?>">
                                        <?php echo esc_html( $link_title ); ?>
                                    </a>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="image_with_input">
                    <?php if  ($image_menu) { ?>
                        <img src="<?php echo $image_menu?>" alt="logo">
                    <?php }?>
                    <?php if ($text_after_the_picture) { ?>
                        <span class="text">
                            <?php echo $text_after_the_picture; ?>
                        </span>
                    <?php } ?>
                    <?php if ($form_subscribe) { ?>
                        <div class="form-subscribe">
                            <?php echo do_shortcode($form_subscribe); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>