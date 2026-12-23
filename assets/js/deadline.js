/**
 * deadline.js
 * Fetches nearest work deadline from panel/get_deadline_data
 * and communicates with the Deadline Animation iframe.
 *
 * Requires:
 *   DEADLINE_URL  — set in window scope by dashboard view
 *   BASE_URL      — set in window scope by panel/layout.php
 */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof DEADLINE_URL === 'undefined') return;

    fetch(DEADLINE_URL, { method: 'GET', credentials: 'same-origin' })
        .then(function (r) {
            if (!r.ok) throw new Error('Failed');
            return r.json();
        })
        .then(function (data) {
            updateDeadlineUI(data);
        })
        .catch(function () {
            // swallow errors silently
        });
});

function updateDeadlineUI(data) {
    // Update #deadline-info text block if present
    var infoEl = document.getElementById('deadline-info');
    if (infoEl && data) {
        if (data.name) {
            var daysText = data.days_left !== null
                ? (data.days_left > 0 ? data.days_left + ' gün kaldı' : (data.days_left === 0 ? 'Bugün!' : 'Geçti!'))
                : '';
            infoEl.innerHTML = '<strong>' + escHtml(data.name) + '</strong> — ' + escHtml(data.deadline_formatted || '') + (daysText ? ' <em>(' + daysText + ')</em>' : '');
        } else {
            infoEl.textContent = 'Yaklaşan deadline yok.';
        }
    }

    // Try to communicate data to Deadline Animation iframe via postMessage
    var iframe = document.getElementById('deadline-iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.postMessage({
            type: 'DEADLINE_DATA',
            payload: data
        }, '*');
    }
}

function escHtml(str) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(String(str)));
    return d.innerHTML;
}
