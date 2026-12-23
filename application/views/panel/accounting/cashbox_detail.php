<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

$total_inc = 0;
$total_exp = 0;
$labels = [];
$inc_data = [];
$exp_data = [];

foreach ($daily_chart as $d) {
    $total_inc += $d->income;
    $total_exp += $d->expense;
    $labels[] = "G. " . $d->day;
    $inc_data[] = $d->income;
    $exp_data[] = $d->expense;
}
?>

<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= htmlspecialchars($cashbox->name) ?> Detayı</h2>
    <a href="<?= site_url('accounting/cashboxes') ?>" class="btn-back">← Kasalara Dön</a>
</div>

<!-- Ozet Kartlari -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 mt-4">
    <div class="dashboard-card" style="padding: 20px; border-radius: 12px; background: var(--bg-panel); border: 1px solid var(--border-color);">
        <h4 style="color: var(--text-color); font-size: 14px; margin-bottom: 10px; opacity: 0.8;">Mevcut Bakiye</h4>
        <div style="font-size: 28px; font-weight: bold; color: <?= ($cashbox->balance >= 0) ? 'var(--green-color)' : 'var(--red-color)' ?>;">
            <?= number_format($cashbox->balance, 2) ?> <?= htmlspecialchars($cashbox->currency) ?>
        </div>
    </div>
    <div class="dashboard-card" style="padding: 20px; border-radius: 12px; background: var(--bg-panel); border: 1px solid var(--border-color);">
        <h4 style="color: var(--text-color); font-size: 14px; margin-bottom: 10px; opacity: 0.8;">Aylık Toplam Giren (<?= date('M') ?>)</h4>
        <div style="font-size: 24px; font-weight: 600; color: var(--green-color);">
            +<?= number_format($total_inc, 2) ?> <?= htmlspecialchars($cashbox->currency) ?>
        </div>
    </div>
    <div class="dashboard-card" style="padding: 20px; border-radius: 12px; background: var(--bg-panel); border: 1px solid var(--border-color);">
        <h4 style="color: var(--text-color); font-size: 14px; margin-bottom: 10px; opacity: 0.8;">Aylık Toplam Çıkan (<?= date('M') ?>)</h4>
        <div style="font-size: 24px; font-weight: 600; color: var(--red-color);">
            -<?= number_format($total_exp, 2) ?> <?= htmlspecialchars($cashbox->currency) ?>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="dashboard-card mb-8" style="padding: 20px; border-radius: 12px; background: var(--bg-panel); border: 1px solid var(--border-color);">
    <h3 style="margin-bottom: 15px; color: var(--text-color);">Aylık Hareket Grafiği (Para Birimi İtibariyle)</h3>
    <canvas id="cashboxChart" height="80"></canvas>
</div>

<!-- Islemler Tablosu -->
<h3 style="margin-bottom: 10px;">Son İşlemler</h3>
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Tarih</th>
                <th>Türü</th>
                <th>Kategori</th>
                <th>Tutar</th>
                <th>Açıklama</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($transactions)): ?>
            <tr><td colspan="5" class="empty-msg">Bu kasada henüz işlem yok.</td></tr>
        <?php else: ?>
            <?php foreach ($transactions as $t): 
                // Determine display type and amount based on whether this cashbox is source or destination in transfer
                $display_type = $t->type;
                $display_amount = $t->amount;
                $color_class = '';
                
                if ($t->type == 'income') {
                    $color_class = 'green';
                } elseif ($t->type == 'expense') {
                    $color_class = 'red';
                } elseif ($t->type == 'transfer') {
                    if ($t->to_cashbox_id == $cashbox->id) {
                        $display_type = 'Transfer (Gelen)';
                        $display_amount = $t->to_amount ?: $t->amount;
                        $color_class = 'green';
                    } else {
                        $display_type = 'Transfer (Giden)';
                        $color_class = 'red';
                    }
                }
            ?>
            <tr>
                <td style="white-space:nowrap;"><?= date('d.m.Y H:i', strtotime($t->transaction_date)) ?></td>
                <td>
                    <?php if ($display_type === 'income'): ?>
                        <span style="color:var(--green-color);"><i class="fas fa-arrow-down"></i> Gelir</span>
                    <?php elseif ($display_type === 'expense'): ?>
                        <span style="color:var(--red-color);"><i class="fas fa-arrow-up"></i> Gider</span>
                    <?php else: ?>
                        <span style="color:#60a5fa;"><i class="fas fa-exchange-alt"></i> <?= htmlspecialchars($display_type) ?></span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($t->category_name ?? '-') ?></td>
                <td class="<?= $color_class ?>">
                    <?= number_format($display_amount, 2) ?> <?= htmlspecialchars($t->currency) ?>
                </td>
                <td><?= htmlspecialchars($t->description ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('cashboxChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [
                {
                    label: 'Gelir / Gelen',
                    data: <?= json_encode($inc_data) ?>,
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Gider / Çıkan',
                    data: <?= json_encode($exp_data) ?>,
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(150, 150, 150, 0.1)' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { labels: { color: 'var(--text-color)' } }
            }
        }
    });
});
</script>
