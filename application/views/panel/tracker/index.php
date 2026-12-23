<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Takip Listesi</h2>
    <button type="button" class="btn-primary-sm" onclick="openTrackerModal()">+ Yeni</button>
</div>

<?php if (!empty($expiring)): ?>
<div class="alert-warn-bar">⚠ Yakında sona erecek: <?= count($expiring) ?> kayıt (7 gün içinde)</div>
<?php endif; ?>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ad</th>
                <th>Tür</th>
                <th>Başlangıç</th>
                <th>Bitiş</th>
                <th>Kalan</th>
                <th>Tutar</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($trackers)): ?>
            <tr><td colspan="8" class="empty-msg">Kayıt yok.</td></tr>
        <?php else: ?>
            <?php foreach ($trackers as $t): ?>
            <?php
                $today     = time();
                $end       = $t->expiry_date ? strtotime($t->expiry_date) : null;
                $days_left = $end ? floor(($end - $today) / 86400) : null;
                $cls       = '';
                if ($days_left !== null) {
                    if ($days_left < 0) $cls = 'row-danger';
                    elseif ($days_left <= 7) $cls = 'row-warn';
                }
            ?>
            <tr class="<?= $cls ?>">
                <td><?= htmlspecialchars($t->title, ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($t->type ?? '', ENT_QUOTES) ?></td>
                <td><?= $t->start_date ? date('d.m.Y', strtotime($t->start_date)) : '—' ?></td>
                <td><?= $t->expiry_date ? date('d.m.Y', strtotime($t->expiry_date)) : '—' ?></td>
                <td>
                    <?php if ($days_left !== null): ?>
                        <?php if ($days_left < 0): ?><span class="badge-danger">Süresi Geçmiş</span>
                        <?php elseif ($days_left == 0): ?><span class="badge-warn">Bugün</span>
                        <?php else: ?><span><?= $days_left ?> gün</span><?php endif; ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td><?= $t->cost ? number_format($t->cost, 2) . ' ' . ($t->currency ?? '₺') : '—' ?></td>
                <td>
                    <?php
                    $statusMap = ['active' => 'Aktif', 'expired' => 'Sona Erdi', 'cancelled' => 'İptal'];
                    $statusClass = ['active' => 'badge-active', 'expired' => 'badge-danger', 'cancelled' => 'badge-closed'];
                    $st = $t->status ?? 'active';
                    ?>
                    <span class="<?= $statusClass[$st] ?? 'badge-active' ?>"><?= $statusMap[$st] ?? $st ?></span>
                </td>
                <td class="action-btns">
                    <button type="button" class="btn-icon-edit" title="Düzenle"
                        onclick="openEditTracker(
                            <?= $t->id ?>,
                            '<?= htmlspecialchars($t->title, ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($t->type ?? '', ENT_QUOTES) ?>',
                            '<?= $t->start_date ?? '' ?>',
                            '<?= $t->expiry_date ?? '' ?>',
                            <?= $t->reminder_days_before ?? 7 ?>,
                            <?= $t->cost ?? 0 ?>,
                            '<?= htmlspecialchars($t->currency ?? 'TRY', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($t->status ?? 'active', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($t->notes ?? '', ENT_QUOTES) ?>'
                        )">✏</button>
                    <button type="button" class="btn-icon-delete danger-link" title="Sil"
                        onclick="confirmDelete('<?= site_url("tracker/delete/{$t->id}") ?>', 'Bu takip kaydını silmek istediğinizden emin misiniz?')">✕</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ========== MODAL: Takip Ekle / Düzenle ========== -->
<div id="modalTracker" class="modal-overlay" style="display:none;">
    <div class="modal-box modal-lg">
        <div class="modal-header">
            <h3 id="modalTrackerTitle">Yeni Takip Kaydı</h3>
            <button class="modal-close" onclick="closeModal('modalTracker')">✕</button>
        </div>
        <form method="post" id="formTracker" action="<?= site_url('tracker/create') ?>" class="modal-form">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

            <div class="form-group">
                <label>Ad *</label>
                <input type="text" name="title" id="trackerTitle" required placeholder="Abonelik, sigorta, vb.">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tür *</label>
                    <select name="type" id="trackerType" required>
                        <option value="subscription">Abonelik</option>
                        <option value="insurance">Sigorta</option>
                        <option value="license">Lisans</option>
                        <option value="warranty">Garanti</option>
                        <option value="other">Diğer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Durum</label>
                    <select name="status" id="trackerStatus">
                        <option value="active">Aktif</option>
                        <option value="expired">Sona Erdi</option>
                        <option value="cancelled">İptal</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tutar</label>
                    <input type="number" step="0.01" name="cost" id="trackerCost">
                </div>
                <div class="form-group">
                    <label>Döviz</label>
                    <select name="currency" id="trackerCurrency">
                        <option value="TRY">TRY (₺)</option>
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="GBP">GBP (£)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Hatırlatma (gün önce)</label>
                    <input type="number" name="reminder_days_before" id="trackerReminder" value="7" min="1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Başlangıç Tarihi</label>
                    <input type="date" name="start_date" id="trackerStartDate">
                </div>
                <div class="form-group">
                    <label>Bitiş / Son Tarih</label>
                    <input type="date" name="expiry_date" id="trackerExpiryDate">
                </div>
            </div>

            <div class="form-group">
                <label>Not</label>
                <textarea name="notes" id="trackerNotes" rows="2"></textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-submit">Kaydet</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalTracker')">İptal</button>
            </div>
        </form>
    </div>
</div>

<!-- ========== MODAL: Silme Onayı ========== -->
<div id="modalDeleteConfirm" class="modal-overlay" style="display:none;">
    <div class="modal-box modal-sm">
        <div class="modal-header">
            <h3>Silme Onayı</h3>
            <button class="modal-close" onclick="closeModal('modalDeleteConfirm')">✕</button>
        </div>
        <div class="modal-body">
            <p id="deleteConfirmMsg">Bu kaydı silmek istediğinizden emin misiniz?</p>
        </div>
        <div class="modal-actions">
            <a href="#" id="deleteConfirmBtn" class="btn-submit btn-danger">Sil</a>
            <button type="button" class="btn-cancel" onclick="closeModal('modalDeleteConfirm')">İptal</button>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.body.style.overflow = '';
}

function openTrackerModal() {
    document.getElementById('modalTrackerTitle').textContent = 'Yeni Takip Kaydı';
    document.getElementById('formTracker').action = '<?= site_url("tracker/create") ?>';
    document.getElementById('formTracker').reset();
    document.getElementById('trackerReminder').value = 7;
    openModal('modalTracker');
}

function openEditTracker(id, title, type, startDate, expiryDate, reminder, cost, currency, status, notes) {
    document.getElementById('modalTrackerTitle').textContent = 'Takip Düzenle';
    document.getElementById('formTracker').action = '<?= site_url("tracker/edit/") ?>' + id;
    document.getElementById('trackerTitle').value = title;
    document.getElementById('trackerType').value = type;
    document.getElementById('trackerStartDate').value = startDate;
    document.getElementById('trackerExpiryDate').value = expiryDate;
    document.getElementById('trackerReminder').value = reminder;
    document.getElementById('trackerCost').value = cost;
    document.getElementById('trackerCurrency').value = currency;
    document.getElementById('trackerStatus').value = status;
    document.getElementById('trackerNotes').value = notes;
    openModal('modalTracker');
}

function confirmDelete(url, msg) {
    document.getElementById('deleteConfirmMsg').textContent = msg || 'Bu kaydı silmek istediğinizden emin misiniz?';
    document.getElementById('deleteConfirmBtn').href = url;
    openModal('modalDeleteConfirm');
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal(overlay.id);
    });
});
</script>
