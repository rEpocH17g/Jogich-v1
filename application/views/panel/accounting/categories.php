<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Kategoriler</h2>
    <a href="<?= site_url('accounting') ?>" class="btn-back">← Muhasebe</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('accounting/add_category') ?>" class="inline-add-form">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <input type="text" name="name" placeholder="Kategori adı" required>
    <select name="type">
        <option value="income">Gelir</option>
        <option value="expense">Gider</option>
        <option value="both">Her ikisi</option>
    </select>
    <button type="submit" class="btn-primary-sm">Ekle</button>
</form>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Ad</th><th>Tür</th><th>İşlem</th></tr></thead>
        <tbody>
        <?php if (empty($categories)): ?>
            <tr><td colspan="3" class="empty-msg">Kategori yok.</td></tr>
        <?php else: ?>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c->name, ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($c->type, ENT_QUOTES) ?></td>
                <td><a href="<?= site_url("accounting/delete_category/{$c->id}") ?>" onclick="return confirm('Sil?')" class="danger-link">Sil</a></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
