<!doctype html>
<html <?php language_attributes(); ?> >
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <title><?php wpa_title(); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php /* favicon */ ?>
    <link rel="apple-touch-icon" sizes="60x60" href="<?php echo theme(); ?>/assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="<?php echo theme(); ?>/assets/img/favicon/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="<?php echo theme(); ?>/assets/img/favicon/favicon-16x16.png" sizes="16x16">
    <link rel="mask-icon" href="<?php echo theme(); ?>/assets/img/favicon/safari-pinned-tab.svg" color="#5bbad5">
    <link rel="icon" type="image/png" href="<?php echo theme(); ?>/assets/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo theme(); ?>/assets/img/favicon/favicon.svg" />
    <link rel="shortcut icon" href="<?php echo theme(); ?>/assets/img/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo theme(); ?>/assets/img/favicon/apple-touch-icon.png" />
    <link rel="manifest" href="<?php echo theme(); ?>/assets/img/favicon/site.webmanifest" />
    <meta name="theme-color" content="#181818">
    <?php /* end favicon */ ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
<?php wp_body_open(); ?>

<div id="wrap">
