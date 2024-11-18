</div>
<footer>
    <?php
    $navSiteTitle = get_field('nav_site_title_footer', 'options');
    $navSite = get_field('nav_site_footer', 'options');
    $hoursWorksTitle = get_field('hours_works_title', 'options');
    $hoursWorks = get_field('hours_works', 'options');
    $customerTitle = get_field('customer_title_footer', 'options');
    $customerLinks = get_field('customer_links_footer', 'options');
    $logoFooter = get_field('logo_footer', 'options');
    $siteName = get_field('copyright', 'options');
    $formTitle = get_field('form_title_footer', 'options');
    $formSubTitle = get_field('form_subtitle_footer', 'options');
    $formShort = get_field('form_short', 'options');
    $pop_up_show = get_field('pop_up_show', 'options');
    ?>
    <div class="row1674">
        <div class="footer-wrapper">
            <?php if ($navSite || $customerLinks || $hoursWorks) { ?>
                <div class="left-content">
                    <?php if ($customerLinks) { ?>
                        <div class="column">
                            <?php if ($customerTitle) { ?>
                                <h3 class="column-title">
                                    <?php echo $customerTitle; ?>
                                </h3>
                            <?php } ?>
                            <div class="nav-footer">
                                <?php foreach ($customerLinks as $customerLinks_item) {
                                    $link = $customerLinks_item['link']; ?>
                                    <?php if ($link) {
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <a class="link-foot" href="<?php echo esc_url($link_url); ?>"
                                           target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($hoursWorks) { ?>
                        <div class="column">
                            <?php if ($hoursWorksTitle) { ?>
                                <h3 class="column-title">
                                    <?php echo $hoursWorksTitle; ?>
                                </h3>
                            <?php } ?>
                            <ul class="hours-work">
                                <?php foreach ($hoursWorks as $hoursWorks_item) {
                                    $dayWork = $hoursWorks_item['day_work'];
                                    $hoursWork = $hoursWorks_item['hours_work']; ?>
                                    <?php if ($dayWork || $hoursWork) { ?>
                                        <li>
                                            <?php if ($dayWork) { ?>
                                                <span><?php echo $dayWork; ?></span>
                                            <?php } ?>
                                            <?php if ($hoursWork) { ?>
                                                <span><?php echo $hoursWork; ?></span>
                                            <?php } ?>
                                        </li>
                                    <?php } ?>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>
                    <?php if ($navSite) { ?>
                        <div class="column">
                            <?php if ($navSiteTitle) { ?>
                                <h3 class="column-title">
                                    <?php echo $navSiteTitle; ?>
                                </h3>
                            <?php } ?>
                            <div class="nav-footer">
                                <?php foreach ($navSite as $navSite_item) {
                                    $link = $navSite_item['link']; ?>
                                    <?php if ($link) {
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <a class="link-foot" href="<?php echo esc_url($link_url); ?>" rel="nofollow"
                                           target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <?php if ($logoFooter || $siteName || $formShort) { ?>
                <div class="right-content">
                    <?php if ($formShort) { ?>
                        <div class="form-block">
                            <?php if ($formTitle) { ?>
                                <h3>
                                    <?php echo $formTitle; ?>
                                </h3>
                            <?php } ?>
                            <?php if ($formSubTitle) { ?>
                                <div class="sub-title">
                                    <?php echo $formSubTitle; ?>
                                </div>
                            <?php } ?>
                            <?php if ($formShort) { ?>
                                <div class="form-short">
                                    <?php echo do_shortcode($formShort); ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if ($logoFooter || $siteName) { ?>
                        <div class="logo-block">
                            <div class="copyright">
                                Copyright <?php echo date("Y"); ?> <?php echo $siteName; ?>
                            </div>
                            <a href="<?php echo site_url(); ?>/" id="logo-footer">
                                <?php if ($logoFooter): ?>
                                    <img src="<?php echo esc_url($logoFooter['url']); ?>"
                                         title="logo-footer"/>
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</footer>
<?php
$image_menu = get_field( 'image_menu', 'options' );
$additional_links = get_field( 'additional_links', 'options' );
$privacy_links = get_field( 'privacy_links', 'options' );
$text_after_the_picture = get_field( 'text_after_the_picture', 'options' );
$number_phone = get_field( 'number_phone', 'options' );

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
                <div class="hide"></div>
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
                    <?php if ($privacy_links || $number_phone) { ?>
                        <div class="privacy-links">
                            <?php if( $number_phone ) {
                                $link_url = $number_phone['url'];
                                $link_title = $number_phone['title'];
                                $link_target = $number_phone['target'] ? $number_phone['target'] : '_self';
                                ?>
                                <a href="<?php echo esc_url( $link_url ); ?>"
                                   target="<?php echo esc_attr( $link_target ); ?>"
                                   rel="nofollow">
                                    <?php echo esc_html( $link_title ); ?>
                                </a>
                            <?php } ?>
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
                    <?php if ($text_after_the_picture) { ?>
                        <span class="text">
                            <?php echo $text_after_the_picture; ?>
                        </span>
                    <?php } ?>
                    <?php if ($formShort) { ?>
                        <div class="form-subscribe">
                            <?php echo do_shortcode($formShort); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_template_part('/template-parts/pop-up-form');?>
<?php if ($pop_up_show) { ?>
<script>
    function openPopUp() {
        if (!sessionStorage.getItem('popupClosed')) {
            setTimeout(function() {
                $('.pop-up-form').addClass('active');
            }, 20000);
        }

        $('.close-button-form').click(function() {
            $('.pop-up-form').removeClass('active');
            sessionStorage.setItem('popupClosed', 'true');
        });


        document.addEventListener('wpcf7mailsent', function(event) {
            setTimeout(function() {
                $('.pop-up-form').removeClass('active');
                localStorage.setItem('popupClosed', 'true');
                sessionStorage.setItem('popupClosed', 'true');
            }, 5000);
            setTimeout(function() {
                localStorage.removeItem('popupClosed');
            }, 86400000)
        }, false);
    }
    openPopUp();
</script>
<?php } ?>
<?php wp_footer(); ?>
</body>
</html>