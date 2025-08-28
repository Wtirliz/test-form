$ = jQuery;
$(document).ready(function () {
    "use strict";
//Cookie -----------------------------------------------------------------------------------
    /* ---------- настройки ---------- */
    const BODY_CLASS   = 'cky-consent-given';   // показывает модалку
    const STORAGE_SHOWN = 'stickyModalShown';   // флажок «уже показывали»
    const BREAKPOINT   = 768;                   // ширина, ниже которой bottom = 0
    const BASE         = 20;                    // базовый отступ на десктопах

    const $body      = $('body');
    const $modal     = $('#sticky_modal');      // сам поп-ап
    const $footer    = $('footer');             // футер, от которого «прыгаем»
    const $freeGuide = $('.free-guide').first();// блок-триггер

    /* ---------- 0.  модалка уже показывалась в этой вкладке? ---------- */
    if (sessionStorage.getItem(STORAGE_SHOWN) === '1') {
        $body.addClass(BODY_CLASS);
        repositionModal();
        bindReposition();
        bindClose();
        return;                                 // остальной код не нужен
    }

    /* ---------- 1.  вспомогалки ---------- */
    function isPastFreeGuide() {
        if (!$freeGuide.length) return true;
        const guideBot = $freeGuide.offset().top + $freeGuide.outerHeight();
        return $(window).scrollTop() + $(window).height() > guideBot;
    }

    function repositionModal() {
        /* 1.  Проверяем, есть ли модалка */
        if (!$modal.length) return;

        /* 2.  Основной отступ:
              – 0  на мобильных (<=768)
              – 20 на десктопах                        */
        const mobile  = window.innerWidth <= BREAKPOINT;
        let   bottom  = mobile ? 0 : BASE;            // BASE = 20

        /* 3.  Есть ли футер, и влез ли он в окно?    */
        if ($footer.length) {
            const footerTop    = $footer.offset().top;            // число (px)
            const viewportBot  = $(window).scrollTop() + $(window).height();
            const overlap      = Math.max(0, viewportBot - footerTop);

            bottom += overlap;   // добавляем «перекрытие» футера
        }

        /* 4.  Применяем значение: обязательно строкой с 'px' */
        $modal.css('bottom', bottom + 'px');
    }

    function bindReposition() {
        $(window).on('scroll.repos resize.repos orientationchange.repos', repositionModal);
    }

    function showModal() {
        $body.addClass(BODY_CLASS);
        repositionModal();
        bindReposition();
        sessionStorage.setItem(STORAGE_SHOWN, '1'); // запоминаем, что модалка уже была
    }

    /* ---------- 2.  show free-guide ---------- */
    function waitForScroll() {
        if (isPastFreeGuide()) { showModal(); return; }

        $(window).on('scroll.ckyOnce resize.ckyOnce', () => {
            if (isPastFreeGuide()) {
                showModal();
                $(window).off('.ckyOnce');
            }
        });
    }

    /* ---------- 3.  CookieYes ---------- */
    function handleConsent(detail) {
        const ok = detail && Array.isArray(detail.accepted) && detail.accepted.length;
        if (ok) waitForScroll();
    }

    document.addEventListener('cookieyes_consent_update', e => handleConsent(e.detail));

    if (typeof getCkyConsent === 'function') {
        try { handleConsent(getCkyConsent()); } catch (err) { console.warn(err); }
    }

    $(document).on('click', '#cky-btn-accept, .cky-btn-accept', waitForScroll);

    /* ---------- btn close ---------- */
    function bindClose() {
        $(document).on('click', '.close-sticky-modal', function (e) {
            e.preventDefault();
            $body.removeClass(BODY_CLASS);
            $(window).off('.repos');

            sessionStorage.removeItem(STORAGE_SHOWN);
        });
        document.addEventListener('wpcf7mailsent', function() {
            $body.removeClass(BODY_CLASS);
            $(window).off('.repos');

            sessionStorage.removeItem(STORAGE_SHOWN);
            console.log(1);
        }, false);
    }
    bindClose();




    //Cookie -----------------------------------------------------------------------------------

    //anchor
    let GAP;
if ($(window).width() > 768) {
    GAP = 140;
} else {
    GAP = 100;
}                     // отступ над заголовком

    const HOME_URL = ScrollData.homeUrl; // 'https://example.com/'

    $(document).on(
        'click',
        '.menu-item a[href^="#"]:not([href="#"])',
        function (e) {
            const hash = this.getAttribute('href');   // например '#services'

            // Не на главной → сразу переходим на /#services
            if (location.href.indexOf(HOME_URL) !== 0 ||
                location.pathname !== new URL(HOME_URL).pathname) {
                location.href = HOME_URL + hash;
                return;
            }

            // ---- Мы уже на главной ----
            const $target = $(hash);
            if (!$target.length) return;

            e.preventDefault();

            const top = ($target.find('h2:first').offset() || $target.offset()).top;
            $('html, body')
                .stop(true)
                .animate({ scrollTop: top - GAP }, 500);
        }
    );
    //end anchor
});