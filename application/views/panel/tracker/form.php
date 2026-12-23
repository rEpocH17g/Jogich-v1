<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($tracker) && $tracker;
$action  = $is_edit ? site_url("tracker/edit/{$tracker->id}") : site_url('tracker/create');
?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= $is_edit ? 'Takip Düzenle' : 'Yeni Takip Kaydı' ?></h2>
    <a href="<?= site_url('tracker') ?>" class="btn-back">← Geri</a>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-group">
        <label>Ad *</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($is_edit ? $tracker->title : '', ENT_QUOTES) ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tür *</label>
            <select name="type" required>
                <option value="subscription" <?= ($is_edit && $tracker->type=='subscription')?'selected':'' ?>>Abonelik</option>
                <option value="insurance"    <?= ($is_edit && $tracker->type=='insurance')?'selected':'' ?>>Sigorta</option>
                <option value="license"      <?= ($is_edit && $tracker->type=='license')?'selected':'' ?>>Lisans</option>
                <option value="warranty"     <?= ($is_edit && $tracker->type=='warranty')?'selected':'' ?>>Garanti</option>
                <option value="other"        <?= ($is_edit && $tracker->type=='other')?'selected':'' ?>>Diğer</option>
            </select>
        </div>
        <div class="form-group">
            <label>Durum</label>
            <select name="status">
                <option value="active"    <?= ($is_edit && ($tracker->status??'')=='active')?'selected':'' ?>>Aktif</option>
                <option value="expired"   <?= ($is_edit && ($tracker->status??'')=='expired')?'selected':'' ?>>Sona Erdi</option>
                <option value="cancelled" <?= ($is_edit && ($tracker->status??'')=='cancelled')?'selected':'' ?>>İptal</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tutar</label>
            <input type="number" step="0.01" name="cost" value="<?= $is_edit ? ($tracker->cost ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Döviz</label>
            <select name="currency">
                <option value="TRY" <?= ($is_edit && ($tracker->currency??'TRY')=='TRY')?'selected':'' ?>>TRY (₺)</option>
                <option value="USD" <?= ($is_edit && ($tracker->currency??'')=='USD')?'selected':'' ?>>USD ($)</option>
                <option value="EUR" <?= ($is_edit && ($tracker->currency??'')=='EUR')?'selected':'' ?>>EUR (€)</option>
                <option value="GBP" <?= ($is_edit && ($tracker->currency??'')=='GBP')?'selected':'' ?>>GBP (£)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Hatırlatma (gün önce)</label>
            <input type="number" name="reminder_days_before" value="<?= $is_edit ? ($tracker->reminder_days_before ?? 7) : 7 ?>" min="1">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Başlangıç Tarihi</label>
            <input type="date" name="start_date" value="<?= $is_edit ? ($tracker->start_date ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Bitiş / Son Tarih</label>
            <input type="date" name="expiry_date" value="<?= $is_edit ? ($tracker->expiry_date ?? '') : '' ?>">
        </div>
    </div>

    <div class="form-group">
        <label>Not</label>
        <textarea name="notes" rows="2"><?= htmlspecialchars($is_edit && isset($tracker->notes) && $tracker->notes ? $tracker->notes : '', ENT_QUOTES) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('tracker') ?>" class="btn-cancel">İptal</a>
    </div>
</form>
