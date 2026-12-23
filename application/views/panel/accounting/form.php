<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($transaction) && $transaction;
$action  = $is_edit ? site_url("accounting/edit/{$transaction->id}") : site_url('accounting/create');
?>
<div class="module-header">
    <h2><?= $is_edit ? 'İşlem Düzenle' : 'Yeni İşlem' ?></h2>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-row">
        <div class="form-group">
            <label>Tür *</label>
            <select name="type" id="txType" required onchange="toggleTypeElements()">
                <option value="income" <?= ($is_edit && $transaction->type=='income')?'selected':'' ?>>Gelir</option>
                <option value="expense" <?= ($is_edit && $transaction->type=='expense')?'selected':'' ?>>Gider</option>
                <option value="transfer" <?= ($is_edit && $transaction->type=='transfer')?'selected':'' ?>>Transfer</option>
            </select>
        </div>
        <div class="form-group">
            <label>Tarih *</label>
            <input type="date" name="transaction_date" required value="<?= $is_edit ? $transaction->transaction_date : date('Y-m-d') ?>">
        </div>
    </div>

    <div class="form-group">
        <label>Açıklama</label>
        <input type="text" name="description" value="<?= htmlspecialchars($is_edit ? ($transaction->description ?? '') : '', ENT_QUOTES) ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tutar (₺) *</label>
            <input type="number" step="0.01" name="amount_try" id="amtTry" required value="<?= $is_edit ? ($transaction->amount_try ?? $transaction->amount ?? '') : '' ?>" oninput="calcForeign()">
        </div>
        <div class="form-group">
            <label>Döviz</label>
            <select name="currency" id="currency" onchange="calcForeign()">
                <option value="TRY" <?= ($is_edit && ($transaction->currency??'TRY')=='TRY')?'selected':'' ?>>TRY</option>
                <option value="USD" <?= ($is_edit && ($transaction->currency??'')=='USD')?'selected':'' ?>>USD</option>
                <option value="EUR" <?= ($is_edit && ($transaction->currency??'')=='EUR')?'selected':'' ?>>EUR</option>
                <option value="GBP" <?= ($is_edit && ($transaction->currency??'')=='GBP')?'selected':'' ?>>GBP</option>
            </select>
        </div>
        <div class="form-group" id="fxRateGroup" style="display:none">
            <label>Kur</label>
            <input type="number" step="0.0001" name="exchange_rate" id="fxRate" value="<?= $is_edit ? ($transaction->exchange_rate ?? 1) : 1 ?>" oninput="calcForeign()">
        </div>
        <div class="form-group" id="fxAmtGroup" style="display:none">
            <label>Döviz Tutarı</label>
            <input type="number" step="0.0001" name="amount_foreign" id="amtForeign" value="<?= $is_edit && $transaction->currency != 'TRY' ? $transaction->amount : '' ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group" id="groupCategory">
            <label>Kategori</label>
            <select name="category_id" id="selCategory">
                <option value="">— Seç —</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= $c->id ?>" <?= ($is_edit && ($transaction->category_id??'')==$c->id)?'selected':'' ?>><?= htmlspecialchars($c->name, ENT_QUOTES) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" id="transferGroup" style="display:none">
            <label>Alıcı Kasa *</label>
            <select name="to_cashbox_id" id="selToCashbox">
                <option value="">— Seç —</option>
                <?php if (isset($all_cashboxes)): foreach ($all_cashboxes as $b): ?>
                <option value="<?= $b->id ?>" <?= ($is_edit && ($transaction->to_cashbox_id??'')==$b->id)?'selected':'' ?>>
                    <?= htmlspecialchars($b->name, ENT_QUOTES) ?> 
                    <?= $b->user_email ? ' ('.htmlspecialchars($b->user_email, ENT_QUOTES).')' : '' ?>
                </option>
                <?php endforeach; endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label id="lblCashbox">Kasa *</label>
            <select name="cashbox_id" id="selCashbox" required>
                <option value="">— Seç —</option>
                <?php foreach ($cashboxes as $b): ?>
                <option value="<?= $b->id ?>" <?= ($is_edit && ($transaction->cashbox_id??'')==$b->id)?'selected':'' ?>><?= htmlspecialchars($b->name, ENT_QUOTES) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    


    <div class="form-group">
        <label>Not</label>
        <textarea name="notes" rows="2"><?= htmlspecialchars($is_edit && isset($transaction->notes) && $transaction->notes ? $transaction->notes : '', ENT_QUOTES) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('accounting') ?>" class="btn-cancel">İptal</a>
    </div>
</form>

<script>
function toggleTypeElements() {
    const type = document.getElementById('txType').value;
    const catGroup = document.getElementById('groupCategory');
    const transferGroup = document.getElementById('transferGroup');
    const toCashbox = document.getElementById('selToCashbox');
    const lblCashbox = document.getElementById('lblCashbox');
    const selCategory = document.getElementById('selCategory');
    
    if (type === 'transfer') {
        catGroup.style.display = 'none';
        selCategory.required = false;
        transferGroup.style.display = 'block';
        toCashbox.required = true;
        lblCashbox.innerText = 'Gönderici Kasa *';
    } else {
        catGroup.style.display = 'block';
        transferGroup.style.display = 'none';
        toCashbox.required = false;
        lblCashbox.innerText = 'Kasa *';
    }
    
    toggleForeign();
}

function toggleForeign() {
    const cur = document.getElementById('currency').value;
    const hidden = cur === 'TRY';
    document.getElementById('fxRateGroup').style.display = hidden ? 'none' : 'flex';
    document.getElementById('fxAmtGroup').style.display  = hidden ? 'none' : 'flex';
}
function calcForeign() {
    const amt  = parseFloat(document.getElementById('amtTry').value) || 0;
    const rate = parseFloat(document.getElementById('fxRate').value) || 1;
    const cur  = document.getElementById('currency').value;
    if (cur !== 'TRY' && rate > 0) {
        document.getElementById('amtForeign').value = (amt / rate).toFixed(4);
    }
}
document.addEventListener('DOMContentLoaded', toggleTypeElements);
</script>
