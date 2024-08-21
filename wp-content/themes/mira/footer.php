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
?>
<div class="mobile_menu_container desctop_hide cfx">
    <div class="row1670">
        <div class="left-content">
            <a href="#">New Customer?</a>
            <a href="#">Returning Customer?</a>
        </div>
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
                <div class="privacy-links">
                    <a href="#">Support</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms and Conditions</a>
                </div>
                <div class="image_with_input">
                    <?php if  ($image_menu) { ?>
                        <img src="<?php echo $image_menu?>" alt="logo">
                    <?php }?>
                    <span><b>Get Updates.</b> Submit your email to learn what’s next.</span>
                    <div class="form-subscribe">
                        <?php echo do_shortcode('[mc4wp_form id=36]');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>