/**
 * notifications.js
 * Variable-interval notification poller.
 * Requires BASE_URL to be set in window scope (done in panel/layout.php).
 */
(function scheduleNotif() {
    var defaultInterval = 300000; // 5 min fallback

    fetch(BASE_URL + 'panel/get_notifications', { method: 'GET', credentials: 'same-origin' })
        .then(function(r) {
            if (!r.ok) throw new Error('Network response was not ok');
            return r.json();
        })
        .then(function(msg) {
            var delay = defaultInterval;
            if (msg && msg.message) {
                showNotifToast(msg.message);
                var min = parseInt(msg.min_interval_seconds, 10) || 60;
                var max = parseInt(msg.max_interval_seconds, 10) || 600;
                delay = (Math.floor(Math.random() * (max - min + 1)) + min) * 1000;
            }
            setTimeout(scheduleNotif, delay);
        })
        .catch(function() {
            // Silently retry after default interval on error
            setTimeout(scheduleNotif, defaultInterval);
        });
})();

function showNotifToast(message) {
    var container = document.getElementById('notif-container');
    if (!container) return;

    var toast = document.createElement('div');
    toast.className = 'notif-toast';
    toast.textContent = message;
    container.appendChild(toast);

    // Auto-remove after 8 seconds
    setTimeout(function() {
        if (toast.parentNode) toast.parentNode.removeChild(toast);
    }, 8000);
}
