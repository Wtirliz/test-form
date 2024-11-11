<!doctype html>
<html <?php language_attributes(); ?> >
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-98CRLJLBV3"></script>
    <script> window.dataLayer = window.dataLayer || [];
        function gtag() {dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-98CRLJLBV3');
    </script>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <title><?php wpa_title(); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php /* favicon */ ?>
    <link rel="apple-touch-icon" sizes="60x60" href="<?php echo theme(); ?>/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="<?php echo theme(); ?>/img/favicon/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="<?php echo theme(); ?>/img/favicon/favicon-16x16.png" sizes="16x16">
    <link rel="mask-icon" href="<?php echo theme(); ?>/img/favicon/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="theme-color" content="#181818">
	<?php /* end favicon */ ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
<?php wp_body_open();
$logo_image = get_field( 'logo_image', 'options' );
$logo_text = get_field( 'logo_text', 'options' );
$text_number_phone = get_field( 'text_number_phone', 'options' );
$number_phone = get_field( 'number_phone', 'options' );
?>
<script>
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
    } else {
        $(window).on('resize', function() {
            location.reload();
        });
    }
</script>
<div id="wrap">
    <header class="header">
        <div class="row1670 flex v-center">
            <a href="<?php echo site_url(); ?>/" class="logo_image">
                <?php if  ($logo_image) { ?>
                    <img src="<?php echo $logo_image?>" alt="logo">
                <?php }?>
            </a>
            <a href="<?php echo site_url(); ?>/" class="logo_text">
                <?php if  ($logo_text) { ?>
                    <img src="<?php echo $logo_text?>" alt="logo">
                <?php }?>
            </a>
            <div class="wrapper">
                <?php if ($text_number_phone || $number_phone) { ?>
                    <div class="show-number">
                        <?php if( $number_phone ) {
                            $link_url = $number_phone['url'];
                            $link_title = $number_phone['title'];
                            $link_target = $number_phone['target'] ? $number_phone['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" class="btn-global small btn-num"  data-text="<?php echo $text_number_phone; ?>"
                               data-hover="<?php echo esc_html( $link_title ); ?>"
                               target="<?php echo esc_attr( $link_target ); ?>"
                               rel="nofollow"></a>
                        <?php } ?>
                    </div>
                <?php }?>
                <a href="#" class="burger desctop_hide">
                    <span class="burger-icon "></span>
                    <span class="burger-icon "></span>
                </a>
            </div>
        </div>
    </header>
