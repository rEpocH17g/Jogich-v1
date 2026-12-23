<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($debt) && $debt;
$action  = $is_edit ? site_url("debts/edit/{$debt->id}") : site_url('debts/create');
?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= $is_edit ? 'Borç/Alacak Düzenle' : 'Yeni Borç/Alacak' ?></h2>
    <a href="<?= site_url('debts') ?>" class="btn-back">← Geri</a>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-row">
        <div class="form-group">
            <label>Tür *</label>
            <select name="type" required>
                <option value="debt"       <?= ($is_edit && $debt->type=='debt')?'selected':'' ?>>Borç (Ben borçluyum)</option>
                <option value="receivable" <?= ($is_edit && $debt->type=='receivable')?'selected':'' ?>>Alacak (Bende alacak var)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Karşı Taraf *</label>
            <input type="text" name="counterparty" required value="<?= htmlspecialchars($is_edit ? ($debt->counterparty ?? '') : '', ENT_QUOTES) ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Anapara (₺) *</label>
            <input type="number" step="0.01" name="principal" required value="<?= $is_edit ? $debt->principal : '' ?>">
        </div>
        <?php if ($is_edit): ?>
        <div class="form-group">
            <label>Kalan (₺)</label>
            <input type="number" step="0.01" name="remaining_principal" value="<?= $is_edit ? $debt->remaining_principal : '' ?>">
        </div>
        <?php endif; ?>
        <div class="form-group">
            <label>Faiz Oranı (%)</label>
            <input type="number" step="0.01" name="interest_rate" value="<?= $is_edit ? $debt->interest_rate : 0 ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Aylık Taksit (₺)</label>
            <input type="number" step="0.01" name="monthly_installment" value="<?= $is_edit ? ($debt->monthly_installment ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Döviz</label>
            <select name="currency">
                <option value="TRY" <?= ($is_edit && ($debt->currency??'TRY')=='TRY')?'selected':'' ?>>TRY</option>
                <option value="USD" <?= ($is_edit && ($debt->currency??'')=='USD')?'selected':'' ?>>USD</option>
                <option value="EUR" <?= ($is_edit && ($debt->currency??'')=='EUR')?'selected':'' ?>>EUR</option>
                <option value="GBP" <?= ($is_edit && ($debt->currency??'')=='GBP')?'selected':'' ?>>GBP</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Alınma Tarihi</label>
            <input type="date" name="taken_at" value="<?= $is_edit ? ($debt->taken_at ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Son Ödeme Tarihi</label>
            <input type="date" name="due_date" value="<?= $is_edit ? ($debt->due_date ?? '') : '' ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id">
                <option value="">— Seç —</option>
                <?php if (!empty($categories)): foreach ($categories as $c): ?>
                <option value="<?= $c->id ?>" <?= ($is_edit && ($debt->category_id??'')==$c->id)?'selected':'' ?>><?= htmlspecialchars($c->name, ENT_QUOTES) ?></option>
                <?php endforeach; endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Kasa</label>
            <select name="cashbox_id">
                <option value="">— Seç —</option>
                <?php if (!empty($cashboxes)): foreach ($cashboxes as $b): ?>
                <option value="<?= $b->id ?>" <?= ($is_edit && ($debt->cashbox_id??'')==$b->id)?'selected':'' ?>><?= htmlspecialchars($b->name, ENT_QUOTES) ?></option>
                <?php endforeach; endif; ?>
            </select>
        </div>
    </div>

    <?php if ($is_edit): ?>
    <div class="form-group">
        <label class="checkbox-label">
            <input type="checkbox" name="is_closed" value="1" <?= ($debt->is_closed ?? 0) ? 'checked' : '' ?>>
            Kapalı / Ödendi
        </label>
    </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Açıklama</label>
        <textarea name="description" rows="2"><?= htmlspecialchars($is_edit && isset($debt->description) && $debt->description ? $debt->description : '', ENT_QUOTES) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('debts') ?>" class="btn-cancel">İptal</a>
    </div>
</form>

<?php if ($is_edit): ?>
<!-- Payments Section -->
<div class="section-divider"></div>
<div class="subsection-header d-flex justify-content-between align-items-center">
    <h3>Ödemeler</h3>
    <button type="button" class="btn-primary-sm" onclick="openPaymentModal(<?= $debt->id ?>)">+ Ödeme Ekle</button>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Tarih</th><th>Tutar</th><th>Not</th></tr></thead>
        <tbody>
        <?php if (empty($payments)): ?>
            <tr><td colspan="3" class="empty-msg">Ödeme yok.</td></tr>
        <?php else: ?>
            <?php foreach ($payments as $p): ?>
            <tr>
                <td><?= date('d.m.Y', strtotime($p->payment_date)) ?></td>
                <td><?= number_format($p->payment_amount, 2) ?> ₺</td>
                <td><?= htmlspecialchars($p->note ?? '', ENT_QUOTES) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- MODAL: Ödeme Ekle -->
<div id="modalPayment" class="modal-overlay" style="display:none;">
    <div class="modal-box modal-sm">
        <div class="modal-header">
            <h3>Ödeme Ekle</h3>
            <button class="modal-close" onclick="closeModal('modalPayment')">✕</button>
        </div>
        <form method="post" id="formPayment" action="<?= site_url("debts/add_payment/{$debt->id}") ?>" class="modal-form">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="form-group">
                <label>Tarih *</label>
                <input type="date" name="payment_date" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Tutar (₺) *</label>
                <input type="number" step="0.01" name="payment_amount" required placeholder="0.00">
            </div>
            <div class="form-group">
                <label>Not</label>
                <input type="text" name="note" placeholder="Açıklama">
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn-submit">Kaydet</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalPayment')">İptal</button>
            </div>
        </form>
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
function openPaymentModal(debtId) { openModal('modalPayment'); }
document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal(overlay.id);
    });
});
</script>
<?php endif; ?>
