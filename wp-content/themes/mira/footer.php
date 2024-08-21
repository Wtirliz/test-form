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
    ?>
    <div class="row1664">
        <div class="footer-wrapper">
            <?php if ($navSite || $customerLinks || $hoursWorks) { ?>
                <div class="left-content">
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
                                        <a class="link-foot" href="<?php echo esc_url($link_url); ?>"
                                           target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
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
                            <div class="form-short">
                                <?php echo $formShort; ?>
                            </div>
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
<a href="#" class="burger desctop_hide"><span class="burger-icon "></span></a>
<div class="mobile_menu_container desctop_hide cfx">
    <nav class="mobile_nav">
        <?php
        $mobile_nav = array(
            'theme_location' => 'main_menu',
            'menu' => '',
            'container' => false,
            'menu_class' => 'level_a'
        );
        wp_nav_menu($mobile_nav);
        ?>
    </nav>
</div>

<?php wp_footer(); ?>
</body>
</html>