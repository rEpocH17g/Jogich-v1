<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Alışveriş Listeleri</h2>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('shopping/create_list') ?>" class="inline-add-form">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <input type="text" name="name" placeholder="Liste adı" required>
    <button type="submit" class="btn-primary-sm">Oluştur</button>
</form>

<div class="shopping-lists">
<?php if (empty($lists)): ?>
    <p class="empty-msg">Liste yok.</p>
<?php else: ?>
    <?php foreach ($lists as $l): ?>
    <div class="list-card">
        <div class="list-header">
            <a href="<?= site_url("shopping/view_list/{$l->id}") ?>" class="list-name"><?= htmlspecialchars($l->name, ENT_QUOTES) ?></a>
            <span class="list-meta"><?= $l->item_count ?? 0 ?> ürün</span>
        </div>
        <div class="list-actions">
            <a href="<?= site_url("shopping/view_list/{$l->id}") ?>">Aç</a>
            <a href="<?= site_url("shopping/delete_list/{$l->id}") ?>" onclick="return confirm('Sil?')" class="danger-link">Sil</a>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<style>
.shopping-lists { display: flex; flex-direction: column; gap: .5rem; margin-top: 1rem; }
.list-card { background: var(--card-bg, #fff); border: 1px solid var(--border-color, #ddd); border-radius: 8px; padding: .75rem 1rem; display: flex; justify-content: space-between; align-items: center; }
.list-header { display: flex; gap: 1rem; align-items: center; }
.list-name { font-weight: bold; color: var(--accent-color, #00ff41); text-decoration: none; }
.list-meta { font-size: .8rem; opacity: .6; }
.list-actions { display: flex; gap: .5rem; }
.list-actions a { font-size: .82rem; color: var(--accent-color, #00ff41); text-decoration: none; }
</style>
