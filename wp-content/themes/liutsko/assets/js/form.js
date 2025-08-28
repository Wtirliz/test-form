(function () {

    const TTL_MS = 30 * 24 * 60 * 60 * 1000;
    const UTM_KEYS = ["utm_source", "utm_medium", "utm_campaign", "utm_term", "utm_content"];
    const EXTRA = ["gclid", "fbclid", "ttclid"];

    function lsGet(k) {
        try {
            return localStorage.getItem(k);
        } catch (e) {
            return null;
        }
    }

    function lsSet(k, v) {
        try {
            localStorage.setItem(k, v);
        } catch (e) {
        }
    }

    function saveUtms(obj) {
        lsSet("utms", JSON.stringify({data: obj, exp: Date.now() + TTL_MS}));
    }

    function loadUtms() {
        try {
            const raw = lsGet("utms");
            if (!raw) return {};
            const obj = JSON.parse(raw);
            if (!obj || !obj.exp || obj.exp < Date.now()) return {};
            return obj.data || {};
        } catch (e) {
            return {};
        }
    }

    function getFromUrl(keys) {
        const qp = new URLSearchParams(window.location.search);
        const out = {};
        keys.forEach(k => {
            if (qp.has(k)) out[k] = qp.get(k) || "";
        });
        return out;
    }

    function inferFromReferrer(ref) {
        if (!ref) return {utm_source: "direct", utm_medium: "none"};
        try {
            const u = new URL(ref);
            const h = u.hostname.toLowerCase();
            if (/google\./.test(h)) return {utm_source: "google", utm_medium: "organic"};
            if (/bing\.com/.test(h)) return {utm_source: "bing", utm_medium: "organic"};
            if (/yahoo\.com/.test(h)) return {utm_source: "yahoo", utm_medium: "organic"};
            if (/(facebook|instagram)\.com/.test(h)) return {utm_source: "facebook", utm_medium: "social"};
            if (/t\.co|twitter\.com/.test(h)) return {utm_source: "twitter", utm_medium: "social"};
            if (/linkedin\.com/.test(h)) return {utm_source: "linkedin", utm_medium: "social"};
            return {utm_source: h, utm_medium: "referral"};
        } catch (e) {
            return {utm_source: "direct", utm_medium: "none"};
        }
    }

    function getAttribution() {
        const fromUrl = getFromUrl([...UTM_KEYS, ...EXTRA]);
        const stored = loadUtms();

        let utms = Object.assign({}, stored, fromUrl);

        const hasAnyUtm = UTM_KEYS.some(k => utms[k]);
        if (!hasAnyUtm) {
            utms = Object.assign({}, inferFromReferrer(document.referrer), utms);
        }

        if (Object.keys(fromUrl).length || !Object.keys(stored).length) {
            saveUtms(utms);
        }

        utms.utm_referrer = document.referrer || (utms.utm_referrer || "");
        return utms;
    }

    function fillHiddenFields(form) {
        const utms = getAttribution();

        UTM_KEYS.forEach(k => {
            const el = form.querySelector('[name="' + k + '"]');
            if (el) el.value = utms[k] || "";
        });

        const ref = form.querySelector('[name="utm_referrer"]');
        if (ref) ref.value = utms.utm_referrer || "";

        EXTRA.forEach(k => {
            const el = form.querySelector('[name="' + k + '"]');
            if (el) el.value = utms[k] || "";
        });

        const dt = form.querySelector('[name="current_datetime"]');
        if (dt) {
            const now = new Date();
            dt.value = now.toLocaleString('uk-UA', {
                year: 'numeric', month: '2-digit', day: '2-digit',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const urlUtms = getFromUrl([...UTM_KEYS, ...EXTRA]);
        if (Object.keys(urlUtms).length) {
            saveUtms(Object.assign(loadUtms(), urlUtms));
        }

        document.querySelectorAll("form.wpcf7-form").forEach(fillHiddenFields);
    });

    document.addEventListener("wpcf7init", function (e) {
        if (e && e.target) fillHiddenFields(e.target);
    });


    document.addEventListener("wpcf7mailsent", function (e) {
        if (e && e.target && typeof e.target.reset === "function") {
            e.target.reset();
            if (typeof fillHiddenFields === "function") fillHiddenFields(e.target);
        }

        if (window.Fancybox && typeof Fancybox.show === "function") {
            Fancybox.show([{src: "#thankyou", type: "inline"}], {
                dragToClose: false,
                backdropClick: false,
                on: {
                    // коли контент показано
                    done: (fancybox, slide) => {
                        // 1) ховаємо стандартний хрестик
                        const closeBtn = fancybox?.$container?.querySelector?.('.fancybox__button--close');
                        if (closeBtn) closeBtn.style.display = 'none';

                        // 2) під’єднуємо твою кнопку
                        const root = slide?.$content || document.querySelector('#thankyou');
                        const custom = root?.querySelector?.('.close-sticky-modal');
                        if (custom) {
                            const close = () => fancybox.close();
                            custom.addEventListener('click', close);
                            custom.addEventListener('keydown', (ev) => {
                                if (ev.key === 'Enter' || ev.key === ' ') {
                                    ev.preventDefault();
                                    close();
                                }
                            });
                            // при закритті — зняти слухачі (щоб не множились)
                            fancybox.on('destroy', () => {
                                custom.removeEventListener('click', close);
                            });
                        }
                    }
                }
            });
        } else {
            alert("Дякуємо! Ми з вами зв’яжемося.");
        }
    }, false);
})();

(function () {
    function enforceNameRules(input) {
        input.addEventListener('keydown', function (e) {
            if (e.key === ' ' && input.selectionStart === 0) e.preventDefault();
        });

        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const t = (e.clipboardData || window.clipboardData).getData('text') || '';
            const cleaned = t.replace(/[^\p{L}\s]+/gu, ' ').replace(/\s{2,}/g, ' ').trimStart();
            document.execCommand('insertText', false, cleaned);
        });

        input.addEventListener('input', function () {
            let v = input.value.replace(/[^\p{L}\s]+/gu, '');
            v = v.replace(/\s{2,}/g, ' ');
            v = v.replace(/^\s+/, '');
            if (v !== input.value) input.value = v;
        });
    }

    function initNames(root = document) {
        root.querySelectorAll('input.js-name[name="your-name"]').forEach(enforceNameRules);
    }

    document.addEventListener('DOMContentLoaded', () => initNames());
    document.addEventListener('wpcf7init', e => {
        if (e && e.target) initNames(e.target);
    });
})();

(function () {
    const UTILS_URL = 'https://cdn.jsdelivr.net/npm/intl-tel-input@17/build/js/utils.js';

    function enforceDigitsOnly(input) {

        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('pattern', '[0-9]{7,15}');
        input.setAttribute('minlength', '7');
        input.setAttribute('maxlength', '15');

        input.addEventListener('keydown', function (e) {
            const k = e.key;
            const ctrl = e.ctrlKey || e.metaKey;
            const allowedCtrl = ['a', 'c', 'v', 'x'].includes(k.toLowerCase()) && ctrl;
            const nav = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(k);
            if (allowedCtrl || nav) return;
            if (/^[0-9]$/.test(k)) return;
            // все інше — стоп
            e.preventDefault();
        });

        function sanitize() {
            const pos = input.selectionStart;
            const before = input.value;
            const after = before.replace(/\D+/g, '');
            if (before !== after) {
                input.value = after;
                try {
                    input.setSelectionRange(pos - (before.length - after.length), pos - (before.length - after.length));
                } catch (e) {
                }
            }
        }

        input.addEventListener('input', sanitize);

        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const t = (e.clipboardData || window.clipboardData).getData('text') || '';
            const digits = t.replace(/\D+/g, '');
            document.execCommand('insertText', false, digits);
        });
    }

    function buildWithDial(input) {
        const wrap = input.closest('.iti');
        const codeEl = wrap && wrap.querySelector('.iti__selected-dial-code');
        const dial = codeEl ? codeEl.textContent.replace(/\s+/g, '') : '';
        const raw = (input.value || '').trim();
        if (!raw) return '';
        if (/^\+|^00/.test(raw)) return raw;
        return (dial ? dial : '+') + raw.replace(/^0+/, '');
    }

    function setHiddenE164(input, iti) {
        const form = input.closest('form');
        if (!form) return;
        const hidden = form.querySelector('[name="phone_e164"]');
        if (!hidden) return;

        let e164 = '';
        try {
            if (window.intlTelInputUtils && iti) {
                e164 = iti.getNumber(window.intlTelInputUtils.numberFormat.E164);
            }
        } catch (e) {
            e164 = '';
        }
        if (!e164) e164 = buildWithDial(input);
        hidden.value = e164 || '';
    }

    function initTelInputs(root = document) {
        if (!window.intlTelInput) return;

        root.querySelectorAll('input.js-intl-tel[name="user-phone"]:not([data-intl-inited])')
            .forEach(function (input) {
                const iti = window.intlTelInput(input, {
                    initialCountry: 'ua',
                    separateDialCode: true,
                    nationalMode: true,
                    formatOnDisplay: false,
                    useFullscreenPopup: false,
                    utilsScript: UTILS_URL
                });

                enforceDigitsOnly(input);

                input.dataset.intlInited = '1';
                input._iti = iti;

                // оновлюємо hidden при зміні
                ['countrychange', 'blur', 'keyup', 'change', 'input'].forEach(ev => {
                    input.addEventListener(ev, () => setHiddenE164(input, iti));
                });

                const form = input.closest('form');
                if (form && !form.dataset.itiBound) {
                    form.addEventListener('submit', function () {
                        setHiddenE164(input, iti);
                    }, {capture: true});
                    form.dataset.itiBound = '1';
                }

                setHiddenE164(input, iti);
            });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTelInputs();
    });
    document.addEventListener('wpcf7init', function (e) {
        if (e && e.target) initTelInputs(e.target);
    });
})();


(function () {
    function getSubmitButtons(form) {
        return Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
    }

    function setSubmitDisabled(form, disabled) {
        getSubmitButtons(form).forEach(function (btn) {
            if (disabled) {
                if (!btn.dataset.origText) {
                    btn.dataset.origText = btn.tagName === 'INPUT' ? (btn.value || '') : (btn.textContent || '');
                }
                btn.disabled = true;
                btn.classList.add('is-loading');
                btn.setAttribute('aria-disabled', 'true');
            } else {
                btn.disabled = false;
                btn.classList.remove('is-loading');
                btn.removeAttribute('aria-disabled');
            }
        });
    }

    function bind(form) {
        if (!form || form.dataset.disableBound) return;

        form.addEventListener('submit', function () {
            setSubmitDisabled(form, true);

            clearTimeout(form.__reenableTimer);
            form.__reenableTimer = setTimeout(function () {
                setSubmitDisabled(form, false);
            }, 15000);
        }, {capture: true});

        ['wpcf7invalid', 'wpcf7mailsent', 'wpcf7mailfailed', 'wpcf7spam', 'wpcf7reset'].forEach(function (ev) {
            form.addEventListener(ev, function () {
                clearTimeout(form.__reenableTimer);

                setTimeout(function () {
                    setSubmitDisabled(form, false);
                }, 150);
            });
        });

        form.dataset.disableBound = '1';
    }


    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form.wpcf7-form').forEach(bind);
    });

    document.addEventListener('wpcf7init', function (e) {
        if (e && e.target) bind(e.target);
    });
})();