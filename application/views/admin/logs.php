<?php defined('BASEPATH') OR exit; ?>
<style>
.admin-filter form {
    background: rgba(15, 23, 42, 0.6);
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    align-items: center;
    width: 100%;
}
.admin-filter input,
.admin-filter select {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    outline: none;
    transition: all 0.2s;
}
.admin-filter input:focus,
.admin-filter select:focus {
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.05);
}
.admin-filter select option {
    background: #0f172a;
    color: #e2e8f0;
}
.btn-filter {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-filter:hover {
    background: #2563eb;
}
.btn-reset {
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.85rem;
    margin-left: 8px;
}
.btn-reset:hover {
    color: #f1f5f9;
}
</style>
<div class="admin-filter">
    <form method="get" action="<?= site_url('admin/logs') ?>">
        <input type="date" name="date_from" placeholder="Baslangic" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
        <input type="date" name="date_to" placeholder="Bitis" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
        <select name="user_id">
            <option value="">-- Kullanici --</option>
            <?php foreach ($users as $u): ?>
            <option value="<?= $u->id ?>" <?= ($filters['user_id'] == $u->id) ? 'selected' : '' ?>><?= htmlspecialchars($u->email) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="action">
            <option value="">-- Islem --</option>
            <?php foreach (['LOGIN','LOGOUT','LOGIN_ATTEMPT','LOGIN_FAIL','LOGIN_PAGE_VISIT','PAGE_VISIT','CREATE','UPDATE','DELETE','UPDATE_PASSWORD'] as $a): ?>
            <option value="<?= $a ?>" <?= ($filters['action'] == $a) ? 'selected' : '' ?>><?= $a ?></option>
            <?php endforeach; ?>
        </select>
        <select name="severity">
            <option value="">-- Seviye --</option>
            <?php foreach (['info','warning','critical'] as $s): ?>
            <option value="<?= $s ?>" <?= (($filters['severity'] ?? '') == $s) ? 'selected' : '' ?>><?= strtoupper($s) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="module">
            <option value="">-- Modül --</option>
            <?php 
            $modules_list = ['accounting', 'admin', 'amortization', 'auth', 'borclar', 'clock', 'contacts', 'debts', 'goals', 'hareketler', 'is_gorevleri', 'isler', 'kasalar', 'mesajlar', 'messages', 'notes', 'notlar', 'panel', 'shopping', 'todos', 'tracker', 'vault', 'works', 'yapilacaklar'];
            foreach ($modules_list as $m): ?>
            <option value="<?= $m ?>" <?= (($filters['module'] ?? '') == $m) ? 'selected' : '' ?>><?= ucfirst($m) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-filter">Filtrele</button>
        <a href="<?= site_url('admin/logs') ?>" class="btn-reset">Sifirla</a>
    </form>
</div>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th><th>Zaman</th><th>Kullanici</th>
                    <th>Seviye</th><th>Islem</th><th>Modul</th>
                    <th>URL</th><th>IP</th><th>Detay</th>
                </tr>
            </thead>
            <tbody id="logsBody">
            <?php foreach ($logs as $log):
                $sev = $log->severity ?? 'info';
                $sev_class = $sev === 'critical' ? 'admin' : ($sev === 'warning' ? 'warning' : 'user');
                $details_decoded = $log->details ? json_decode($log->details, true) : [];
            ?>
            <tr>
                <td><?= (int)$log->id ?></td>
                <td style="white-space:nowrap;"><?= htmlspecialchars($log->created_at) ?></td>
                <td><?= htmlspecialchars($log->user_email ?? '-') ?></td>
                <td><span class="badge-role <?= $sev_class ?>"><?= strtoupper($sev) ?></span></td>
                <td><span class="badge-role <?= $log->action === 'LOGIN_FAIL' ? 'admin' : ($log->action === 'PAGE_VISIT' ? '' : 'user') ?>"><?= htmlspecialchars($log->action) ?></span></td>
                <td><?= htmlspecialchars($log->module) ?></td>
                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($log->url ?? '') ?>">
                    <small><?= htmlspecialchars(mb_substr($log->url ?? '', 0, 60)) ?></small>
                </td>
                <td><?= htmlspecialchars($log->ip_address) ?></td>
                <td>
                    <?php if (!empty($details_decoded)): ?>
                    <details>
                        <summary style="cursor:pointer;font-size:.75rem;">göster</summary>
                        <div style="font-size:.72rem;line-height:1.6;margin-top:.3rem;white-space:pre-wrap;">
                        <?php foreach ($details_decoded as $k => $v): ?>
                            <b><?= htmlspecialchars($k) ?>:</b> <?= htmlspecialchars((string)$v) ?><br>
                        <?php endforeach; ?>
                        </div>
                    </details>
                    <?php elseif (!empty($log->new_value)): ?>
                    <small><?= htmlspecialchars(mb_substr($log->new_value, 0, 80)) ?></small>
                    <?php else: ?>-<?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($logs)): ?>
            <tr><td colspan="9" style="text-align:center;color:#94a3b8;padding:2rem;">Kayit bulunamadi.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (count($logs) == 50): ?>
    <div id="loadMoreTrigger" style="text-align:center; padding: 20px; color: var(--text-muted); font-size: 0.85rem;">
        Aşağı kaydırdıkça yüklenecek...
    </div>
    <?php endif; ?>
</div>

<script>
let offset = <?= count($logs) ?>;
const limit = 50;
let isLoading = false;
let hasMore = <?= count($logs) == 50 ? 'true' : 'false' ?>;

const trigger = document.getElementById('loadMoreTrigger');

if (trigger) {
    const observer = new IntersectionObserver(entries => {
        if(entries[0].isIntersecting && !isLoading && hasMore) {
            loadMore();
        }
    }, { threshold: 1.0 });
    observer.observe(trigger);
}

function loadMore() {
    isLoading = true;
    trigger.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Yükleniyor...';
    
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('offset', offset);
    urlParams.set('limit', limit);
    
    fetch('<?= site_url("admin/load_more_logs") ?>?' + urlParams.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if(res.status === 'success' && res.data.length > 0) {
            const tbody = document.getElementById('logsBody');
            res.data.forEach(log => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${log.id}</td>
                    <td style="white-space:nowrap;">${log.created_at}</td>
                    <td>${log.user_email}</td>
                    <td>${log.severity_html}</td>
                    <td>${log.action_html}</td>
                    <td>${log.module}</td>
                    <td>${log.url_html}</td>
                    <td>${log.ip_address}</td>
                    <td>${log.details_html}</td>
                `;
                tbody.appendChild(tr);
            });
            offset += res.data.length;
            if(res.data.length < limit) {
                hasMore = false;
                trigger.innerHTML = 'Tüm kayıtlar yüklendi.';
            } else {
                trigger.innerHTML = 'Aşağı kaydırdıkça yüklenecek...';
            }
        } else {
            hasMore = false;
            if (trigger) trigger.innerHTML = 'Tüm kayıtlar yüklendi.';
        }
        isLoading = false;
    })
    .catch(e => {
        console.error(e);
        if (trigger) trigger.innerHTML = 'Bir hata oluştu.';
        isLoading = false;
    });
}
</script>
