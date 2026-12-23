<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2>Amortisman</h2>
    <a href="<?= site_url('amortization/create') ?>" class="btn-primary-sm">+ Yeni Varlık</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<!-- Balance Sheet Summary -->
<div class="stat-row">
    <div class="stat-card">
        <span class="stat-label">Toplam Maliyet</span>
        <span class="stat-value"><?= number_format($totals['total_cost'] ?? 0, 2) ?> ₺</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Birikmiş Amortisman</span>
        <span class="stat-value red"><?= number_format($totals['total_accumulated'] ?? 0, 2) ?> ₺</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Net Defter Değeri</span>
        <span class="stat-value green"><?= number_format($totals['total_net'] ?? 0, 2) ?> ₺</span>
    </div>
</div>

<?php if (empty($assets)): ?>
    <p class="empty-msg">Varlık yok.</p>
<?php else: ?>
    <?php foreach ($assets as $a): ?>
    <div class="asset-card">
        <div class="asset-header">
            <div>
                <span class="asset-name"><?= htmlspecialchars($a['asset']->name, ENT_QUOTES) ?></span>
                <span class="asset-meta"><?= ucfirst(str_replace('_', ' ', $a['asset']->method)) ?> — <?= $a['asset']->useful_life_years ?> yıl</span>
            </div>
            <div class="card-actions">
                <a href="<?= site_url("amortization/edit/{$a['asset']->id}") ?>">✏ Düzenle</a>
                <a href="<?= site_url("amortization/delete/{$a['asset']->id}") ?>" onclick="return confirm('Sil?')" class="danger-link">✕ Sil</a>
                <button class="btn-toggle" onclick="toggleSchedule(<?= $a['asset']->id ?>)">Tablo ▾</button>
            </div>
        </div>
        <div class="asset-values">
            <span>Maliyet: <?= number_format($a['asset']->cost, 2) ?> ₺</span>
            <span>Birikim: <?= number_format($a['accumulated'], 2) ?> ₺</span>
            <span>Net: <?= number_format($a['net_value'], 2) ?> ₺</span>
        </div>
        <div class="amort-schedule" id="sched-<?= $a['asset']->id ?>" style="display:none">
            <table class="data-table">
                <thead><tr><th>Yıl</th><th>Başlangıç</th><th>Amortisman</th><th>Birikmiş</th><th>Kapanış</th></tr></thead>
                <tbody>
                <?php foreach ($a['schedule'] as $row): ?>
                <tr>
                    <td><?= $row['year'] ?></td>
                    <td><?= number_format($row['opening'], 2) ?></td>
                    <td><?= number_format($row['depreciation'], 2) ?></td>
                    <td><?= number_format($row['accumulated'], 2) ?></td>
                    <td><?= number_format($row['closing'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<style>
.asset-card { background: var(--card-bg, #fff); border: 1px solid var(--border-color, #ddd); border-radius: 10px; padding: 1rem; margin-bottom: .7rem; }
.asset-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: .5rem; }
.asset-name { font-weight: bold; margin-right: .5rem; }
.asset-meta { font-size: .82rem; opacity: .6; }
.asset-values { display: flex; gap: 1.5rem; font-size: .85rem; }
.amort-schedule { margin-top: .7rem; }
.btn-toggle { background: none; border: 1px solid var(--accent-color, #00ff41); color: var(--accent-color, #00ff41); padding: 2px 8px; border-radius: 4px; cursor: pointer; font-size: .8rem; }
</style>
<script>
function toggleSchedule(id) {
    const el = document.getElementById('sched-' + id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
