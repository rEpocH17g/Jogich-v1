<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= htmlspecialchars($list->name, ENT_QUOTES) ?></h2>
    <a href="<?= site_url('shopping') ?>" class="btn-back">← Listeler</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url("shopping/add_item/{$list->id}") ?>" class="inline-add-form">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <input type="text" name="name" placeholder="Ürün adı" required>
    <input type="number" step="1" name="quantity" placeholder="Adet" value="1" min="1" style="width:70px">
    <input type="text" name="unit" placeholder="Birim" style="width:70px">
    <input type="number" step="0.01" name="estimated_price" placeholder="Fiyat">
    <button type="submit" class="btn-primary-sm">Ekle</button>
</form>

<div class="shopping-items">
<?php if (empty($items)): ?>
    <p class="empty-msg">Ürün yok.</p>
<?php else: ?>
    <?php foreach ($items as $item): ?>
    <div class="item-row <?= $item->is_purchased ? 'purchased' : '' ?>">
        <a href="<?= site_url("shopping/toggle_item/{$item->id}") ?>" class="toggle-btn" title="Alındı/Bekliyor">
            <?= $item->is_purchased ? '☑' : '☐' ?>
        </a>
        <span class="item-name"><?= htmlspecialchars($item->name, ENT_QUOTES) ?></span>
        <span class="item-qty"><?= $item->quantity ?> <?= htmlspecialchars($item->unit ?? '', ENT_QUOTES) ?></span>
        <?php if ($item->estimated_price): ?>
        <span class="item-price"><?= number_format($item->estimated_price, 2) ?> ₺</span>
        <?php endif; ?>
        <a href="<?= site_url("shopping/delete_item/{$item->id}") ?>" onclick="return confirm('Sil?')" class="danger-link" title="Sil">✕</a>
    </div>
    <?php endforeach; ?>

    <?php
        $total = array_sum(array_map(function($i){ return $i->is_purchased ? 0 : ($i->estimated_price * $i->quantity); }, $items));
    ?>
    <div class="items-total">Tahmini Toplam: <strong><?= number_format($total, 2) ?> ₺</strong></div>
<?php endif; ?>
</div>

<style>
.shopping-items { display: flex; flex-direction: column; gap: .3rem; margin-top: .5rem; }
.item-row { display: flex; align-items: center; gap: .6rem; padding: .5rem .7rem; background: var(--card-bg, #fff); border: 1px solid var(--border-color, #ddd); border-radius: 6px; }
.item-row.purchased { opacity: .5; }
.item-row.purchased .item-name { text-decoration: line-through; }
.toggle-btn { font-size: 1.2rem; text-decoration: none; cursor: pointer; }
.item-name { flex: 1; }
.item-qty, .item-price { font-size: .85rem; opacity: .7; }
.items-total { text-align: right; margin-top: .5rem; font-size: .9rem; }
</style>
