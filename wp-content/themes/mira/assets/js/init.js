(function ($) {
    $(document).ready(function () {
        "use strict";

        // scroll Body Menu
        function scrollBodyMenu() {
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                $('body').removeClass('padding-scroll');
            } else {
                $('body').addClass('padding-scroll');
            }
        }
        scrollBodyMenu();
        // End scroll Body Menu

        //show hidden contact information single pet
        $('.show-number').on('click', function() {
            $(this).find('.text').hide();
            $(this).find('.num').show();
        });
    });
}(jQuery));

