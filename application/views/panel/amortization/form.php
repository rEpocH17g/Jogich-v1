<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($asset) && $asset;
$action  = $is_edit ? site_url("amortization/edit/{$asset->id}") : site_url('amortization/create');
?>
<div class="module-header">
    <h2><?= $is_edit ? 'Varlık Düzenle' : 'Yeni Varlık' ?></h2>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-group">
        <label>Varlık Adı *</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($is_edit ? $asset->name : '', ENT_QUOTES) ?>">
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Maliyet (₺) *</label>
            <input type="number" step="0.01" name="cost" required value="<?= $is_edit ? $asset->cost : '' ?>">
        </div>
        <div class="form-group">
            <label>Hurda Değer (₺)</label>
            <input type="number" step="0.01" name="salvage_value" value="<?= $is_edit ? $asset->salvage_value : 0 ?>">
        </div>
        <div class="form-group">
            <label>Faydalı Ömür (Yıl) *</label>
            <input type="number" name="useful_life_years" min="1" required value="<?= $is_edit ? $asset->useful_life_years : '' ?>">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Yöntem *</label>
            <select name="method" required>
                <option value="straight_line" <?= ($is_edit && $asset->method=='straight_line')?'selected':'' ?>>Doğrusal (Eşit Pay)</option>
                <option value="declining_balance" <?= ($is_edit && $asset->method=='declining_balance')?'selected':'' ?>>Azalan Bakiye</option>
            </select>
        </div>
        <div class="form-group">
            <label>Satın Alma Tarihi *</label>
            <input type="date" name="purchase_date" required value="<?= $is_edit ? $asset->purchase_date : date('Y-m-d') ?>">
        </div>
    </div>
    <div class="form-group">
        <label>Açıklama</label>
        <textarea name="description" rows="2"><?= htmlspecialchars($is_edit && $asset->description ? $asset->description : '', ENT_QUOTES) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('amortization') ?>" class="btn-cancel">İptal</a>
    </div>
</form>
