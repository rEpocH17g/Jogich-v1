<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Kişiler / Firmalar</h2>
    <div class="header-actions">
        <a href="<?= site_url('debts/index') ?>" class="btn-secondary-sm">Geri Dön</a>
        <button type="button" class="btn-primary-sm" onclick="openContactModal()">+ Yeni Ekle</button>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Tür</th>
                <th>Ad / Unvan</th>
                <th>Telefon</th>
                <th>E-Posta</th>
                <th>Vergi/TC No</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($contacts)): ?>
            <tr><td colspan="6" class="empty-msg">Kayıt bulunamadı.</td></tr>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
            <tr>
                <td><span class="badge-type <?= $c->type == 'company' ? 'income' : 'expense' ?>"><?= $c->type == 'company' ? 'Firma' : 'Kişi' ?></span></td>
                <td><strong><?= htmlspecialchars($c->name, ENT_QUOTES) ?></strong></td>
                <td><?= htmlspecialchars($c->phone ?? '-', ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($c->email ?? '-', ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($c->tax_id ?? '-', ENT_QUOTES) ?></td>
                <td class="action-btns">
                    <button type="button" class="btn-icon-edit" title="Düzenle"
                        onclick="openEditContact(
                            <?= $c->id ?>,
                            '<?= htmlspecialchars($c->type, ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->name, ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->phone ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->email ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->address ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->tax_id ?? '', ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($c->iban ?? '', ENT_QUOTES) ?>'
                        )">✏</button>
                    <button type="button" class="btn-icon-delete danger-link" title="Sil"
                        onclick="confirmDelete('<?= site_url("debts/delete_contact/{$c->id}") ?>', 'Bu kişiyi silmek istediğinizden emin misiniz? (Bağlı borç kayıtları anonim kalabilir)')">✕</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ========== MODAL: Contact Ekle/Düzenle ========== -->
<div id="modalContact" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalContactTitle">Yeni Kişi / Firma</h3>
            <button class="modal-close" onclick="closeModal('modalContact')">✕</button>
        </div>
        <form method="post" id="formContact" action="<?= site_url('debts/create_contact') ?>" class="modal-form">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Tür *</label>
                    <select name="type" id="contactType" required>
                        <option value="person">Kişi</option>
                        <option value="company">Firma</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ad / Unvan *</label>
                    <input type="text" name="name" id="contactName" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Telefon</label>
                    <input type="text" name="phone" id="contactPhone">
                </div>
                <div class="form-group">
                    <label>E-Posta</label>
                    <input type="email" name="email" id="contactEmail">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Vergi/TC No</label>
                    <input type="text" name="tax_id" id="contactTax">
                </div>
                <div class="form-group">
                    <label>IBAN</label>
                    <input type="text" name="iban" id="contactIban">
                </div>
            </div>

            <div class="form-group">
                <label>Adres</label>
                <textarea name="address" id="contactAddress" rows="2"></textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-submit">Kaydet</button>
                <button type="button" class="btn-cancel" onclick="closeModal('modalContact')">İptal</button>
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
            <p id="deleteConfirmMsg">Emin misiniz?</p>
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

function openContactModal() {
    document.getElementById('modalContactTitle').textContent = 'Yeni Kişi / Firma';
    document.getElementById('formContact').action = '<?= site_url("debts/create_contact") ?>';
    document.getElementById('formContact').reset();
    openModal('modalContact');
}

function openEditContact(id, type, name, phone, email, address, taxId, iban) {
    document.getElementById('modalContactTitle').textContent = 'Düzenle';
    document.getElementById('formContact').action = '<?= site_url("debts/edit_contact/") ?>' + id;
    document.getElementById('contactType').value = type;
    document.getElementById('contactName').value = name;
    document.getElementById('contactPhone').value = phone;
    document.getElementById('contactEmail').value = email;
    document.getElementById('contactAddress').value = address;
    document.getElementById('contactTax').value = taxId;
    document.getElementById('contactIban').value = iban;
    openModal('modalContact');
}

function confirmDelete(url, msg) {
    document.getElementById('deleteConfirmMsg').textContent = msg;
    document.getElementById('deleteConfirmBtn').href = url;
    openModal('modalDeleteConfirm');
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal(overlay.id);
    });
});
</script>
