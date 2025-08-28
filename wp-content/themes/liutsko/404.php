<?php get_header();
$bg_image = get_field('background_image_404', 'options');
?>

<div class="wrapper-404">
    <div class="bg-image-wrap">
        <?php if (!empty($bg_image)){ ?>
            <img class="bg-image"
                srcset="<?php echo esc_url($bg_image['url']); ?> 2x"
                src="<?php echo esc_url($bg_image['url']); ?>"
                alt="<?php echo esc_attr($bg_image['alt']); ?>"
                title="<?php echo esc_attr($bg_image['title']); ?>">
        <?php } ?>
    </div>
    <div class="container">
        <div class="wrapper">
            <svg width="722" height="296" viewBox="0 0 722 296" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M499.6 217.326V180.33L627.289 4.22812H679.718V178.216H721.999V217.114H679.718V291.529H635.957V217.326H499.6ZM635.957 58.9824L551.183 178.216H635.957V58.9824Z" fill="#36E28C" />
                <path d="M363.236 295.546C293.26 295.546 248.653 237.832 248.653 147.773C248.653 57.9254 293.26 0 363.236 0C433.211 0 477.606 57.9254 477.606 147.773C477.606 237.832 433.211 295.546 363.236 295.546ZM363.236 41.8585C321.166 41.8585 293.049 82.8713 293.049 147.773C293.049 212.886 321.166 253.476 363.236 253.476C405.094 253.476 433.211 212.886 433.211 147.773C433.211 82.8713 405.094 41.8585 363.236 41.8585Z" fill="#36E28C" />
                <path d="M0.241211 217.326V180.33L127.931 4.22812H180.359V178.216H222.641V217.114H180.359V291.529H136.598V217.326H0.241211ZM136.598 58.9824L51.8244 178.216H136.598V58.9824Z" fill="#36E28C" />
            </svg>
        </div>
        <h1 class="page-title">
            <?php echo __("Page not found", "wpwp") ?>
        </h1>
        <a class="btn-transparent" href="/">
            <span class="text">
                <?php echo __("Go to Homepage", "inquatro") ?>
            </span>
        </a>
    </div>
</div>

<?php get_footer(); ?>
