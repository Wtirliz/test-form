(function ($) {
    $(document).ready(function () {
        "use strict";

        // scroll Body Menu
        function scrollBodyMenu() {
            let windowHeight = $(window).height();
            let documentHeight = $(document).height();
            let isContentFit = documentHeight <= windowHeight;
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                $('body').removeClass('padding-scroll');
            } else {
                if (!isContentFit) {
                    $('body').addClass('padding-scroll');
                }
            }
        }
        scrollBodyMenu();
        // End scroll Body Menu

        //show hidden contact information single pet
        $('.show-number').on('click', function() {
            $(this).find('.text').hide();
            $(this).find('.num').show();
        });

        //form
        function contactFormEmptySpace() {
            $('.wpcf7-form-control').each(function (index) {
                $(this).on("input", function () {
                    if ($(this).val().charAt(0) === ' ') {
                        $(this).val('');
                    }
                });
            });
        }
        contactFormEmptySpace();

        document.addEventListener( 'wpcf7submit', function( event ) {
            $(".wpcf7-not-valid-tip").remove();
        }, false );

        document.addEventListener( 'wpcf7mailsent', function( event ) {
            $('.wpcf7-response-output').show();
        }, false );
    });
}(jQuery));

