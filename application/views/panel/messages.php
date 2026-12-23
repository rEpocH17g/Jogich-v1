<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="chat-layout">
    <!-- Left Sidebar: DM List -->
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <h3>Mesajlar</h3>
        </div>
        <div class="chat-user-list">
            <?php if(empty($chat_users)): ?>
                <div style="padding: 1rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">Mesajlaşılabilecek kullanıcı yok.</div>
            <?php else: ?>
                <?php foreach($chat_users as $u): ?>
                    <a href="<?= site_url('messages/index/' . $u->id) ?>" class="chat-user-item <?= ($partner && $partner->id == $u->id) ? 'active' : '' ?>">
                        <div class="chat-user-avatar">
                            <?= strtoupper(substr($u->email, 0, 1)) ?>
                        </div>
                        <div class="chat-user-info">
                            <div class="chat-user-name"><?= htmlspecialchars($u->email) ?></div>
                        </div>
                        <?php if (isset($unread_data['by_conv']) && count($unread_data['by_conv']) > 0): ?>
                            <!-- Unread badge logic can go here if needed -->
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Side: Chat Window -->
    <div class="chat-main">
        <?php if (!$partner): ?>
            <div class="chat-empty-state">
                <i class="fas fa-comments"></i>
                <p>Mesajlaşmaya başlamak için sol taraftan bir kullanıcı seçin.</p>
            </div>
        <?php else: ?>
            <div class="chat-header">
                <div class="chat-user-avatar">
                    <?= strtoupper(substr($partner->email, 0, 1)) ?>
                </div>
                <div class="chat-header-info">
                    <h4><?= htmlspecialchars($partner->email) ?></h4>
                </div>
            </div>

            <div class="chat-box" id="chatBox">
                <?php if (empty($messages)): ?>
                    <p class="chat-empty" id="chatEmpty">Henüz mesaj yok. İlk mesajı gönder!</p>
                <?php else: ?>
                    <?php
                    $prev_date = '';
                    foreach ($messages as $m):
                        $is_mine   = ((int)$m->sender_id === (int)$current_user_id);
                        $is_admin  = ($m->sender_role === 'admin');
                        $msg_date  = date('d.m.Y', strtotime($m->created_at));
                        $msg_time  = date('H:i', strtotime($m->created_at));
                        
                        $sender_name = $is_mine ? 'Sen' : ($is_admin ? 'Admin' : htmlspecialchars($partner->email));
                        $bubble_class = $is_mine ? 'sent' : ($is_admin ? 'received admin-msg' : 'received');
                    ?>
                        <?php if ($msg_date !== $prev_date): $prev_date = $msg_date; ?>
                        <div class="chat-date-divider"><span><?= $msg_date ?></span></div>
                        <?php endif; ?>

                        <div class="chat-msg <?= $bubble_class ?>" data-id="<?= (int)$m->id ?>">
                            <div class="msg-bubble">
                                <div class="msg-sender"><?= $sender_name ?></div>
                                <div class="msg-text"><?= nl2br(htmlspecialchars($m->body, ENT_QUOTES)) ?></div>
                                <div class="msg-meta">
                                    <span class="msg-time"><?= $msg_time ?></span>
                                    <?php if ($is_mine): ?>
                                    <span class="msg-status"><i class="fas <?= $m->is_read ? 'fa-check-double read' : 'fa-check' ?>"></i></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form id="chatForm" class="chat-input-area" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" id="csrf_token">
                <input type="hidden" name="partner_id" value="<?= $partner->id ?>" id="partner_id">
                <textarea id="chatInput" name="body" rows="1" placeholder="Bir mesaj yazın..." required></textarea>
                <button type="submit" class="chat-send-btn" id="sendBtn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- Notification Sound -->
<audio id="notifSound" preload="auto">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdH2LjIiAd3N3f4aLioV/eHV3fYSIiIR+d3R2fIOHiIV/eHR2" type="audio/wav">
</audio>

<style>
/* Theme Variables Mapping for Chat */
body.theme-hacker {
    --bg-card: var(--hk-bg-card);
    --border-default: var(--hk-border);
    --accent: var(--hk-green);
    --text-primary: var(--hk-text);
    --text-heading: var(--hk-text-bright);
    --text-muted: var(--hk-text-3);
    --bg-body: var(--hk-bg);
}
body.theme-soft {
    --bg-card: var(--bg-card);
    --border-default: var(--blush-border);
    --accent: var(--blush);
    --text-primary: var(--text);
    --text-heading: var(--text);
    --text-muted: var(--text-muted);
    --bg-body: var(--bg2);
}
body.theme-modern {
    --bg-card: var(--bg-white);
    --border-default: var(--border);
    --accent: var(--primary);
    --text-primary: var(--text);
    --text-heading: var(--text);
    --text-muted: var(--text-muted);
    --bg-body: var(--bg2);
}
/* Fallback for any other */
body:not(.theme-hacker):not(.theme-soft):not(.theme-modern) {
    --bg-card: #ffffff;
    --border-default: #e2e8f0;
    --accent: #4f46e5;
    --text-primary: #0f172a;
    --text-heading: #0f172a;
    --text-muted: #64748b;
    --bg-body: #f1f5f9;
}

.chat-layout {
    display: flex;
    height: calc(100vh - 120px);
    background: var(--bg-card);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.chat-sidebar {
    width: 300px;
    border-right: 1px solid var(--border-default);
    display: flex;
    flex-direction: column;
    background: var(--bg-panel);
}
.chat-sidebar-header {
    padding: 1.25rem;
    border-bottom: 1px solid var(--border-default);
}
.chat-sidebar-header h3 {
    margin: 0;
    font-size: 1.1rem;
    color: var(--text-heading);
}
.chat-user-list {
    flex: 1;
    overflow-y: auto;
}
.chat-user-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid var(--border-default);
    text-decoration: none;
    color: var(--text-primary);
    transition: background 0.2s;
}
.chat-user-item:hover {
    background: var(--bg-hover);
}
.chat-user-item.active {
    background: var(--bg-hover);
    border-left: 3px solid var(--accent);
}
.chat-user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--accent);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-right: 1rem;
    flex-shrink: 0;
}
.chat-user-name {
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chat-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: var(--bg-body);
}
.chat-empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
}
.chat-empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}
.chat-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border-default);
    display: flex;
    align-items: center;
    background: var(--bg-card);
}
.chat-header-info h4 {
    margin: 0;
    font-size: 1rem;
    color: var(--text-heading);
}
.chat-box {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.chat-msg {
    display: flex;
    margin-bottom: 0.5rem;
}
.chat-msg.sent {
    justify-content: flex-end;
}
.chat-msg.received {
    justify-content: flex-start;
}
.msg-bubble {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    position: relative;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.chat-msg.sent .msg-bubble {
    background: var(--accent);
    color: #fff;
    border-bottom-right-radius: 4px;
}
.chat-msg.received .msg-bubble {
    background: var(--bg-card);
    color: var(--text-primary);
    border: 1px solid var(--border-default);
    border-bottom-left-radius: 4px;
}
.chat-msg.received.admin-msg .msg-bubble {
    background: rgba(239, 68, 68, 0.1);
    border-color: rgba(239, 68, 68, 0.3);
    color: #ef4444; 
}

.msg-sender {
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    opacity: 0.8;
}
.msg-text {
    font-size: 0.95rem;
    line-height: 1.4;
    word-break: break-word;
}
.msg-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.4rem;
    margin-top: 0.3rem;
    font-size: 0.7rem;
    opacity: 0.7;
}
.msg-status i {
    font-size: 0.7rem;
}
.msg-status i.read {
    color: #38bdf8; 
}
.chat-msg.sent .msg-status i.read {
    color: #fff; 
    text-shadow: 0 0 2px rgba(255,255,255,0.5);
}

.chat-input-area {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border-default);
    background: var(--bg-card);
    display: flex;
    align-items: flex-end;
    gap: 1rem;
}
.chat-input-area textarea {
    flex: 1;
    background: var(--bg-body);
    border: 1px solid var(--border-default);
    border-radius: 20px;
    padding: 0.75rem 1.25rem;
    color: var(--text-primary);
    font-family: inherit;
    resize: none;
    max-height: 100px;
    outline: none;
    transition: border-color 0.2s;
}
.chat-input-area textarea:focus {
    border-color: var(--accent);
}
.chat-send-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: var(--accent);
    color: white;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s, background 0.2s;
    flex-shrink: 0;
}
.chat-send-btn:hover {
    transform: scale(1.05);
}

.chat-date-divider {
    text-align: center;
    margin: 1rem 0;
    position: relative;
}
.chat-date-divider span {
    background: var(--bg-card);
    padding: 0.2rem 0.8rem;
    border-radius: 12px;
    font-size: 0.75rem;
    color: var(--text-muted);
    border: 1px solid var(--border-default);
}
.error-msg {
    color: #ef4444;
    font-size: 0.7rem;
    margin-top: 2px;
}
</style>

<?php if ($partner): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatBox = document.getElementById('chatBox');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const csrfToken = document.getElementById('csrf_token');
    
    if ("Notification" in window && Notification.permission !== "granted" && Notification.permission !== "denied") {
        Notification.requestPermission();
    }

    function scrollToBottom() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
    scrollToBottom();

    function handleSend(e) {
        if(e) e.preventDefault();
        const body = chatInput.value.trim();
        if (!body) return;
        
        const tempId = 'temp_' + Date.now();
        const now = new Date();
        const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        
        const html = `
            <div class="chat-msg sent" id="${tempId}" style="opacity:0.6;">
                <div class="msg-bubble">
                    <div class="msg-sender">Sen</div>
                    <div class="msg-text">${body.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</div>
                    <div class="msg-meta">
                        <span class="msg-time">${timeStr}</span>
                        <span class="msg-status"><i class="fas fa-clock"></i></span>
                    </div>
                </div>
            </div>`;
        
        const emptyEl = document.getElementById('chatEmpty');
        if(emptyEl) emptyEl.remove();
        
        chatBox.insertAdjacentHTML('beforeend', html);
        scrollToBottom();
        
        const formData = new FormData(chatForm);
        chatInput.value = '';

        fetch('<?= site_url("messages/send") ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            const tempEl = document.getElementById(tempId);
            if (res.ok) {
                tempEl.style.opacity = '1';
                tempEl.dataset.id = res.msg.id;
                tempEl.querySelector('.msg-status').innerHTML = '<i class="fas fa-check"></i>';
                csrfToken.value = res.csrf_hash;
            } else {
                tempEl.querySelector('.msg-status').innerHTML = '<i class="fas fa-exclamation-circle" style="color:#ef4444;"></i>';
                tempEl.innerHTML += '<div class="error-msg">Gönderilemedi</div>';
            }
        })
        .catch(e => {
            const tempEl = document.getElementById(tempId);
            if(tempEl) {
                tempEl.querySelector('.msg-status').innerHTML = '<i class="fas fa-exclamation-circle" style="color:#ef4444;"></i>';
                tempEl.innerHTML += '<div class="error-msg">Bağlantı hatası</div>';
            }
        });
    }

    chatForm.addEventListener('submit', handleSend);

    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            handleSend();
        }
    });

    let pollInterval = setInterval(pollMessages, 3000);
    
    function playSound() {
        const audio = document.getElementById('notifSound');
        if(audio) audio.play().catch(e => console.log('Autoplay blocked'));
    }

    function notify(title, body) {
        if (document.hidden && "Notification" in window && Notification.permission === "granted") {
            new Notification(title, { body: body, icon: '<?= base_url("assets/img/icon.png") ?>' });
        }
        playSound();
    }

    function pollMessages() {
        const msgs = document.querySelectorAll('.chat-msg[data-id]');
        let lastId = 0;
        if(msgs.length > 0) {
            lastId = msgs[msgs.length - 1].dataset.id;
        }

        fetch(`<?= site_url("messages/poll") ?>?partner_id=<?= $partner->id ?>&last_id=${lastId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            let shouldScroll = false;
            
            if (res.msgs && res.msgs.length > 0) {
                if (chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight < 50) {
                    shouldScroll = true;
                }
                
                res.msgs.forEach(m => {
                    if(document.querySelector(`.chat-msg[data-id="${m.id}"]`)) return;
                    
                    const emptyEl = document.getElementById('chatEmpty');
                    if(emptyEl) emptyEl.remove();

                    const isMine = (m.sender_id == <?= $current_user_id ?>);
                    const isAdmin = (m.sender_role === 'admin');
                    const senderName = isMine ? 'Sen' : (isAdmin ? 'Admin' : '<?= htmlspecialchars($partner->email) ?>');
                    const bubbleClass = isMine ? 'sent' : (isAdmin ? 'received admin-msg' : 'received');
                    const timeStr = m.created_at.substring(11, 16);
                    
                    const readIcon = m.is_read ? '<i class="fas fa-check-double read"></i>' : '<i class="fas fa-check"></i>';
                    const statusHtml = isMine ? `<span class="msg-status">${readIcon}</span>` : '';

                    const html = `
                    <div class="chat-msg ${bubbleClass}" data-id="${m.id}">
                        <div class="msg-bubble">
                            <div class="msg-sender">${senderName}</div>
                            <div class="msg-text">${m.body}</div>
                            <div class="msg-meta">
                                <span class="msg-time">${timeStr}</span>
                                ${statusHtml}
                            </div>
                        </div>
                    </div>`;
                    
                    chatBox.insertAdjacentHTML('beforeend', html);
                    
                    if(!isMine && document.hidden) {
                        notify('Yeni Mesaj: ' + senderName, m.body);
                    } else if (!isMine && !document.hidden) {
                        playSound();
                    }
                });

                if (shouldScroll) scrollToBottom();
            }

            if (res.last_read_id > 0) {
                document.querySelectorAll('.chat-msg.sent').forEach(el => {
                    const id = parseInt(el.dataset.id);
                    if (id <= res.last_read_id) {
                        const statusEl = el.querySelector('.msg-status');
                        if (statusEl && !statusEl.innerHTML.includes('check-double')) {
                            statusEl.innerHTML = '<i class="fas fa-check-double read"></i>';
                        }
                    }
                });
            }
        });
    }
});
</script>
<?php endif; ?>
