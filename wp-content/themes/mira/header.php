<!doctype html>
<html <?php language_attributes(); ?> >
<head>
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
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
<?php wp_body_open();
$logo_image = get_field( 'logo_image', 'options' );
$logo_text = get_field( 'logo_text', 'options' );
?>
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
                <div class="show-number">
                    <span class="text">Call Now</span>
                    <a class="num" href="#">801 - 505 5860</a>
                </div>
                <a href="#" class="burger desctop_hide">
                    <span class="burger-icon "></span>
                    <span class="burger-icon "></span>
                </a>
            </div>
        </div>
    </header>
