
<div class="thank-you-modal" id="thankyou">
    <div class="container">
        <span class="close-sticky-modal">
            <?php esc_html_e('Закрити', 'liutsko');?>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                 <path d="M1.21851 2L13.4999 14.2814" stroke="#6F6F72" stroke-linecap="round" />
                <path d="M13.272 2L0.990552 14.2814" stroke="#6F6F72" stroke-linecap="round" />
            </svg>
    </span>
        <div class="content">
            <div class="icon">
                <img src="/wp-content/themes/liutsko/assets/img/Rocket.svg" alt="" width="34" height="34" />
            </div>
            <span class="text"><?php esc_html_e('Ваш запит надіслано', 'liutsko');?></span>
            <h2><?php esc_html_e('Дякуємо, що довіряєте!', 'liutsko');?></h2>
        </div>



    </div>
</div>
<div class="ajax-loader">
    <div class="loader"></div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide-renderer.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<?php wp_footer(); ?>
</body>
</html>