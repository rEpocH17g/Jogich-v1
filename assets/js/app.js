/**
 * app.js
 * General utilities for panel views.
 * Requires BASE_URL and CSRF_NAME / CSRF_HASH in window scope (set in panel/layout.php).
 */

// ---- CSRF injection for jQuery AJAX (if jQuery is loaded) ----
if (typeof jQuery !== 'undefined') {
    jQuery.ajaxSetup({
        data: (function () {
            var d = {};
            if (typeof CSRF_NAME !== 'undefined' && typeof CSRF_HASH !== 'undefined') {
                d[CSRF_NAME] = CSRF_HASH;
            }
            return d;
        })()
    });
}

// ---- Confirm delete links ----
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.getAttribute('data-confirm') || 'Emin misiniz?')) {
                e.preventDefault();
            }
        });
    });
});

// ---- Exchange rate utility ----
// Used by accounting/form and debts/form.
// Exposed globally so inline scripts can call it.
window.calcExchangeAmount = function (amtId, rateId, resultId) {
    var amt  = parseFloat(document.getElementById(amtId)  ? document.getElementById(amtId).value  : 0) || 0;
    var rate = parseFloat(document.getElementById(rateId) ? document.getElementById(rateId).value : 1) || 1;
    var res  = document.getElementById(resultId);
    if (res && rate > 0) {
        res.value = (amt / rate).toFixed(4);
    }
};

// ---- Theme toggle button (mobile sidebar) ----
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('sidebar-toggle');
    var sidebar = document.querySelector('.panel-sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }
});
