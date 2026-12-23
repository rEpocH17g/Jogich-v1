<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Kasalar</h2>
    <a href="<?= site_url('accounting') ?>" class="btn-back">← Muhasebe</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('accounting/add_cashbox') ?>" class="inline-add-form" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <input type="text" name="name" placeholder="Kasa adı" required style="flex: 1;">
    <input type="text" name="currency" placeholder="Para birimi (ör: TRY)" maxlength="5" value="TRY" style="width: 150px;">
    
    <label class="custom-checkbox" style="display: flex; align-items: center; margin: 0; padding-left: 30px;">
        <input type="checkbox" name="is_shared" value="1" onchange="document.getElementById('sharedUserSelect').style.display = this.checked ? 'block' : 'none'">
        <span class="checkmark"></span>
        Ortak Kasa
    </label>
    
    <select name="shared_with_user_id" id="sharedUserSelect" style="display:none; height: 40px; padding: 0 10px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-panel); color: var(--text-color);">
        <option value="">— Kullanıcı Seç —</option>
        <?php if(!empty($system_users)): foreach($system_users as $su): ?>
            <option value="<?= $su->id ?>"><?= htmlspecialchars($su->email) ?></option>
        <?php endforeach; endif; ?>
    </select>
    
    <button type="submit" class="btn-primary-sm">Ekle</button>
</form>

<div class="table-wrap" style="margin-top: 20px;">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ad</th>
                <th>Para Birimi</th>
                <th>Bakiye</th>
                <th>Ortak Kasa</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($cashboxes)): ?>
            <tr><td colspan="5" class="empty-msg">Kasa yok.</td></tr>
        <?php else: ?>
            <?php foreach ($cashboxes as $b): ?>
            <tr>
                <td>
                    <a href="<?= site_url('accounting/cashbox_detail/' . $b->id) ?>" class="text-blue-500 font-bold hover:underline" style="color: var(--primary-color);">
                        <?= htmlspecialchars($b->name, ENT_QUOTES) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($b->currency, ENT_QUOTES) ?></td>
                <td class="<?= ($b->balance >= 0) ? 'green' : 'red' ?>"><?= number_format($b->balance ?? 0, 2) ?></td>
                <td>
                    <?php if ($b->is_shared): ?>
                        <span style="color: #60a5fa;">Evet (Paylaşımlı)</span>
                    <?php else: ?>
                        <span style="color: #94a3b8;">Hayır</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($b->user_id == $this->session->userdata('user_id')): ?>
                        <a href="<?= site_url("accounting/delete_cashbox/{$b->id}") ?>" onclick="return confirm('Sil?')" class="danger-link">Sil</a>
                    <?php else: ?>
                        <span style="color: #94a3b8; font-size: 0.85em;">(Sadece Okunabilir)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
