(function() {
    const messages = [
        'seni seviyorum',
        'iyi ki varsın',
        'güzel günlerin hep benimle olsun'
    ];

    function showFloatingMessage(text) {
        const msg = document.createElement('div');
        msg.className = 'floating-message';
        msg.textContent = text;
        document.body.appendChild(msg);

        setTimeout(() => {
            msg.remove();
        }, 9000);
    }

    function scheduleNext() {
        const delay = 8_000 + Math.floor(Math.random() * 12_000);
        setTimeout(() => {
            const idx = Math.floor(Math.random() * messages.length);
            showFloatingMessage(messages[idx]);
            scheduleNext();
        }, delay);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const body = document.body;
        if (body.classList.contains('theme-user1')) {
            scheduleNext();
        }
    });
})();
