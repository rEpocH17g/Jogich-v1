<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="chat-layout admin-chat-layout">
    <!-- Left Sidebar: Conversations List -->
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <h3 style="color:var(--accent);">Sohbet Odaları</h3>
        </div>
        <div class="chat-user-list">
            <?php if(empty($conversations)): ?>
                <div style="padding: 1rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">Aktif sohbet bulunmuyor.</div>
            <?php else: ?>
                <?php foreach($conversations as $c): ?>
                    <a href="<?= site_url('admin/messages/' . $c->id) ?>" class="chat-user-item <?= ($conversation_id == $c->id) ? 'active' : '' ?>">
                        <div class="chat-user-avatar" style="background:#333;">
                            <i class="fas fa-users" style="font-size:12px;"></i>
                        </div>
                        <div class="chat-user-info" style="flex:1; min-width:0;">
                            <div class="chat-user-name" style="font-size:0.85rem;"><?= htmlspecialchars($c->u1_email) ?></div>
                            <div class="chat-user-name" style="font-size:0.85rem; color:var(--text-muted);"><?= htmlspecialchars($c->u2_email) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Side: Chat Window -->
    <div class="chat-main">
        <?php if (!$conversation_id): ?>
            <div class="chat-empty-state">
                <i class="fas fa-satellite-dish" style="color:var(--accent);"></i>
                <p>Müdahale edilecek bir sohbet odası seçin.</p>
            </div>
        <?php else: ?>
            <div class="chat-header">
                <div class="chat-header-info">
                    <h4>Sohbet: <span style="color:var(--accent);"><?= htmlspecialchars($partner_name) ?></span></h4>
                </div>
            </div>

            <div class="chat-box" id="chatBox">
                <?php if (empty($messages)): ?>
                    <p class="chat-empty" id="chatEmpty">Sohbette henüz mesaj yok.</p>
                <?php else: ?>
                    <?php
                    $prev_date = '';
                    foreach ($messages as $m):
                        $is_mine   = ((int)$m->sender_id === (int)$current_user_id);
                        $msg_date  = date('d.m.Y', strtotime($m->created_at));
                        $msg_time  = date('H:i', strtotime($m->created_at));
                        
                        $sender_name = $is_mine ? 'Admin' : htmlspecialchars($m->sender_email);
                        $bubble_class = $is_mine ? 'sent admin-sent' : 'received';
                    ?>
                        <?php if ($msg_date !== $prev_date): $prev_date = $msg_date; ?>
                        <div class="chat-date-divider"><span><?= $msg_date ?></span></div>
                        <?php endif; ?>

                        <div class="chat-msg <?= $bubble_class ?>" data-id="<?= (int)$m->id ?>">
                            <div class="msg-bubble">
                                <div class="msg-sender" style="color: <?= $is_mine ? '#fff' : 'var(--accent)' ?>"><?= $sender_name ?></div>
                                <div class="msg-text"><?= nl2br(htmlspecialchars($m->body, ENT_QUOTES)) ?></div>
                                <div class="msg-meta">
                                    <span class="msg-time"><?= $msg_time ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form id="chatForm" class="chat-input-area" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" id="csrf_token">
                <input type="hidden" name="conversation_id" value="<?= $conversation_id ?>" id="conversation_id">
                <textarea id="chatInput" name="body" rows="1" placeholder="Admin olarak sohbete müdahale et..." required></textarea>
                <button type="submit" class="chat-send-btn" id="sendBtn" style="background:#ef4444;">
                    <i class="fas fa-bolt"></i>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<style>
.admin-chat-layout {
    display: flex;
    height: calc(100vh - 120px);
    background: #111; /* Admin theme */
    border: 1px solid #333;
    border-radius: 8px;
    overflow: hidden;
    color: #eee;
}

.chat-sidebar {
    width: 280px;
    border-right: 1px solid #333;
    display: flex;
    flex-direction: column;
    background: #0a0a0a;
}
.chat-sidebar-header {
    padding: 1.25rem;
    border-bottom: 1px solid #333;
}
.chat-sidebar-header h3 { margin: 0; font-size: 1.1rem; }
.chat-user-list { flex: 1; overflow-y: auto; }
.chat-user-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #222;
    text-decoration: none;
    color: #ccc;
    transition: background 0.2s;
}
.chat-user-item:hover { background: #222; }
.chat-user-item.active {
    background: #1a1a1a;
    border-left: 3px solid var(--accent);
}
.chat-user-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin-right: 1rem; flex-shrink: 0;
}

.chat-main {
    flex: 1; display: flex; flex-direction: column; background: #111;
}
.chat-empty-state {
    flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #555;
}
.chat-empty-state i { font-size: 3rem; margin-bottom: 1rem; }
.chat-header {
    padding: 1rem 1.5rem; border-bottom: 1px solid #333; display: flex; align-items: center; background: #0a0a0a;
}
.chat-header-info h4 { margin: 0; font-size: 1rem; color: #eee; }
.chat-box {
    flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 0.75rem;
}

.chat-msg { display: flex; margin-bottom: 0.5rem; }
.chat-msg.sent { justify-content: flex-end; }
.chat-msg.received { justify-content: flex-start; }
.msg-bubble {
    max-width: 70%; padding: 0.75rem 1rem; border-radius: 8px; position: relative;
}
.chat-msg.sent .msg-bubble {
    background: #ef4444; color: #fff; border-bottom-right-radius: 2px;
}
.chat-msg.received .msg-bubble {
    background: #222; color: #ccc; border: 1px solid #333; border-bottom-left-radius: 2px;
}

.msg-sender { font-size: 0.7rem; font-weight: 600; margin-bottom: 0.25rem; opacity: 0.8; }
.msg-text { font-size: 0.95rem; line-height: 1.4; word-break: break-word; }
.msg-meta {
    display: flex; align-items: center; justify-content: flex-end; gap: 0.4rem; margin-top: 0.3rem; font-size: 0.7rem; opacity: 0.7;
}

.chat-input-area {
    padding: 1rem 1.5rem; border-top: 1px solid #333; background: #0a0a0a; display: flex; align-items: flex-end; gap: 1rem;
}
.chat-input-area textarea {
    flex: 1; background: #111; border: 1px solid #444; border-radius: 8px; padding: 0.75rem 1.25rem;
    color: #eee; font-family: inherit; resize: none; max-height: 100px; outline: none;
}
.chat-input-area textarea:focus { border-color: #ef4444; }
.chat-send-btn {
    width: 45px; height: 45px; border-radius: 8px; color: white; border: none;
    display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;
}
.chat-send-btn:hover { transform: scale(1.05); }

.chat-date-divider { text-align: center; margin: 1rem 0; }
.chat-date-divider span {
    background: #0a0a0a; padding: 0.2rem 0.8rem; border-radius: 8px; font-size: 0.75rem; color: #777; border: 1px solid #333;
}
.error-msg { color: #ef4444; font-size: 0.7rem; margin-top: 2px; }
</style>

<?php if ($conversation_id): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatBox = document.getElementById('chatBox');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const csrfToken = document.getElementById('csrf_token');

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
            <div class="chat-msg sent admin-sent" id="${tempId}" style="opacity:0.6;">
                <div class="msg-bubble">
                    <div class="msg-sender" style="color:#fff;">Admin</div>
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

        fetch('<?= site_url("admin/send_message") ?>', {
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

    setInterval(pollMessages, 3000);

    function pollMessages() {
        const msgs = document.querySelectorAll('.chat-msg[data-id]');
        let lastId = 0;
        if(msgs.length > 0) {
            lastId = msgs[msgs.length - 1].dataset.id;
        }

        fetch(`<?= site_url("admin/poll_messages") ?>?conversation_id=<?= $conversation_id ?>&last_id=${lastId}`, {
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
                    const senderName = isMine ? 'Admin' : m.sender_email;
                    const bubbleClass = isMine ? 'sent admin-sent' : 'received';
                    const timeStr = m.created_at.substring(11, 16);
                    
                    const html = `
                    <div class="chat-msg ${bubbleClass}" data-id="${m.id}">
                        <div class="msg-bubble">
                            <div class="msg-sender" style="color: ${isMine ? '#fff' : 'var(--accent)'}">${senderName}</div>
                            <div class="msg-text">${m.body}</div>
                            <div class="msg-meta">
                                <span class="msg-time">${timeStr}</span>
                            </div>
                        </div>
                    </div>`;
                    
                    chatBox.insertAdjacentHTML('beforeend', html);
                });

                if (shouldScroll) scrollToBottom();
            }
        });
    }
});
</script>
<?php endif; ?>
