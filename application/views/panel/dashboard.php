<?php defined('BASEPATH') OR exit; ?>

<?php
// Safe defaults — controller'dan gelmezse hata vermesin
$monthly_income  = isset($monthly_income)  ? (float)$monthly_income  : 0;
$monthly_expense = isset($monthly_expense) ? (float)$monthly_expense : 0;
$net             = isset($net)             ? (float)$net             : 0;
$profit_ratio    = isset($profit_ratio)    ? (float)$profit_ratio    : 0;
$expense_ratio   = isset($expense_ratio)   ? (float)$expense_ratio   : 0;
$this_month_debt   = isset($this_month_debt)   ? (float)$this_month_debt   : 0;
$total_active_debt = isset($total_active_debt) ? (float)$total_active_debt : 0;
$total_receivable  = isset($total_receivable)  ? (float)$total_receivable  : 0;
$debt_ratio        = isset($debt_ratio)        ? (float)$debt_ratio        : 0;
$receivable_ratio  = isset($receivable_ratio)  ? (float)$receivable_ratio  : 0;
$total_balance     = isset($total_balance)     ? (float)$total_balance     : 0;
$ongoing_works     = isset($ongoing_works)     ? $ongoing_works            : [];
$nearest_work      = isset($nearest_work)      ? $nearest_work             : null;
$progress          = isset($progress)          ? $progress                 : null;
$expiring          = isset($expiring)          ? $expiring                 : [];
?>

<!-- ═══════ SYSTEM STATUS BAR ═══════ -->
<div class="hk-status-bar">
    <div class="hk-status-item">
        <span class="hk-dot hk-dot-green"></span>
        <span>SYS_ONLINE</span>
    </div>
    <div class="hk-status-item">
        <i class="fas fa-clock"></i>
        <span id="hk-clock"><?= date('H:i:s') ?></span>
    </div>
    <div class="hk-status-item">
        <i class="fas fa-calendar-alt"></i>
        <span><?= date('d.m.Y') ?></span>
    </div>
    <div class="hk-status-item">
        <span class="hk-status-label">SECTOR</span>
        <span>FINANS</span>
    </div>
</div>

<!-- ═══════ STAT CARDS — Finans Özeti ═══════ -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Toplam Kasa Bakiye</div>
        <div class="stat-value <?= $total_balance >= 0 ? 'income' : 'expense' ?>"><?= number_format($total_balance, 2) ?> ₺</div>
        <div class="hk-stat-footer">
            <i class="fas fa-wallet"></i> Tüm kasalar
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aylık Gelir</div>
        <div class="stat-value income"><?= number_format($monthly_income, 2) ?> ₺</div>
        <div class="hk-stat-footer">
            <i class="fas fa-arrow-up"></i> Bu ay
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aylık Gider</div>
        <div class="stat-value expense"><?= number_format($monthly_expense, 2) ?> ₺</div>
        <div class="hk-stat-footer">
            <span class="hk-ratio"><?= number_format($expense_ratio, 1) ?>%</span> gelire oranı
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Net Kar / Zarar</div>
        <div class="stat-value <?= $net >= 0 ? 'income' : 'expense' ?>"><?= number_format($net, 2) ?> ₺</div>
        <div class="hk-stat-footer">
            <span class="<?= $profit_ratio >= 0 ? 'green' : 'red' ?>"><?= ($profit_ratio >= 0 ? '+' : '') . number_format($profit_ratio, 1) ?>%</span> kar oranı
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktif Borç</div>
        <div class="stat-value expense"><?= number_format($total_active_debt, 2) ?> ₺</div>
        <div class="hk-stat-footer">
            <span class="hk-ratio"><?= number_format($debt_ratio, 1) ?>%</span> borç baskısı
        </div>
    </div>
</div>

<!-- ═══════ ANA İÇERİK — 2 Kolon ═══════ -->
<div class="hk-grid-2">

    <!-- SOL KOLON -->
    <div class="hk-col">

        <!-- Finans Detay -->
        <div class="card-box">
            <div class="hk-card-head">
                <h3><i class="fas fa-chart-line"></i> Finans Özeti</h3>
                <span class="hk-chip">Canlı</span>
            </div>

            <div class="hk-fin-grid">
                <div class="hk-fin-item">
                    <span class="hk-fin-label">Bu Ay Borç</span>
                    <span class="hk-fin-value red"><?= number_format($this_month_debt, 2) ?> ₺</span>
                </div>
                <div class="hk-fin-item">
                    <span class="hk-fin-label">Aktif Borç</span>
                    <span class="hk-fin-value red"><?= number_format($total_active_debt, 2) ?> ₺</span>
                </div>
                <div class="hk-fin-item">
                    <span class="hk-fin-label">Toplam Alacak</span>
                    <span class="hk-fin-value green"><?= number_format($total_receivable, 2) ?> ₺</span>
                </div>
                <div class="hk-fin-item">
                    <span class="hk-fin-label">Gider Oranı</span>
                    <span class="hk-fin-value <?= $expense_ratio > 75 ? 'red' : 'green' ?>"><?= number_format($expense_ratio, 1) ?>%</span>
                </div>
            </div>

            <!-- Progress Bars -->
            <div class="hk-progress-row">
                <div class="hk-progress-item">
                    <div class="hk-progress-head">
                        <span>Borç Baskısı</span>
                        <strong class="red"><?= number_format($debt_ratio, 1) ?>%</strong>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill" style="width: <?= min($debt_ratio, 100) ?>%; background: var(--hk-red);"></div>
                    </div>
                </div>
                <div class="hk-progress-item">
                    <div class="hk-progress-head">
                        <span>Alacak Kalkanı</span>
                        <strong class="green"><?= number_format($receivable_ratio, 1) ?>%</strong>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill" style="width: <?= min($receivable_ratio, 100) ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hızlı Erişim -->
        <div class="card-box">
            <div class="hk-card-head">
                <h3><i class="fas fa-terminal"></i> Hızlı Erişim</h3>
            </div>
            <div class="hk-quick-grid">
                <a href="<?= site_url('accounting/index') ?>" class="hk-quick-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Muhasebe</span>
                </a>
                <a href="<?= site_url('debts/index') ?>" class="hk-quick-item">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Borç/Alacak</span>
                </a>
                <a href="<?= site_url('works/index') ?>" class="hk-quick-item">
                    <i class="fas fa-briefcase"></i>
                    <span>Projeler</span>
                </a>
                <a href="<?= site_url('todos/index') ?>" class="hk-quick-item">
                    <i class="fas fa-tasks"></i>
                    <span>Todos</span>
                </a>
                <a href="<?= site_url('vault/index') ?>" class="hk-quick-item">
                    <i class="fas fa-key"></i>
                    <span>Kasa</span>
                </a>
                <a href="<?= site_url('notes/index') ?>" class="hk-quick-item">
                    <i class="fas fa-book"></i>
                    <span>Notlar</span>
                </a>
            </div>
        </div>

    </div>

    <!-- SAĞ KOLON -->
    <div class="hk-col">

        <!-- Proje Durumu -->
        <div class="card-box">
            <div class="hk-card-head">
                <h3><i class="fas fa-project-diagram"></i> Aktif Proje</h3>
                <span class="hk-chip"><?= count($ongoing_works) ?> proje</span>
            </div>

            <?php if ($nearest_work && $progress): ?>
            <div class="hk-project-highlight">
                <div class="hk-project-name"><?= htmlspecialchars($nearest_work->title) ?></div>
                <?php if (isset($nearest_work->planned_end_date)): ?>
                    <?php $days_left = (int)ceil((strtotime($nearest_work->planned_end_date) - time()) / 86400); ?>
                    <div class="hk-project-deadline <?= $days_left <= 3 ? 'urgent' : '' ?>">
                        <i class="fas fa-hourglass-half"></i>
                        <?= $days_left ?> gün kaldı
                    </div>
                <?php endif; ?>
                <div class="hk-project-progress">
                    <div class="hk-progress-head">
                        <span><?= (int)$progress['completed'] ?> / <?= (int)$progress['total'] ?> görev</span>
                        <strong><?= (int)$progress['percent'] ?>%</strong>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill" style="width: <?= (int)$progress['percent'] ?>%;"></div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-msg" style="padding: 24px 0;">
                <p>Aktif proje yok</p>
            </div>
            <?php endif; ?>

            <?php if (count($ongoing_works) > 1): ?>
            <div class="hk-project-list">
                <?php foreach (array_slice($ongoing_works, 0, 4) as $w): ?>
                <div class="hk-project-list-item">
                    <span class="hk-project-list-name"><?= htmlspecialchars($w->title) ?></span>
                    <?php if (isset($w->planned_end_date)): ?>
                    <span class="hk-project-list-date"><?= date('d.m', strtotime($w->planned_end_date)) ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Yaklaşan Takipler -->
        <div class="card-box">
            <div class="hk-card-head">
                <h3><i class="fas fa-bell"></i> Yaklaşan Takipler</h3>
            </div>

            <?php if (!empty($expiring)): ?>
            <div class="hk-tracker-list">
                <?php foreach (array_slice($expiring, 0, 5) as $e): ?>
                <div class="hk-tracker-item">
                    <div class="hk-tracker-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="hk-tracker-info">
                        <span class="hk-tracker-title"><?= htmlspecialchars($e->title) ?></span>
                        <span class="hk-tracker-date"><?= htmlspecialchars($e->expiry_date) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-msg" style="padding: 24px 0;">
                <p>Yaklaşan takip kaydı yok</p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Canlı saat script -->
<script>
(function() {
    const el = document.getElementById('hk-clock');
    if (!el) return;
    setInterval(function() {
        const now = new Date();
        el.textContent = [now.getHours(), now.getMinutes(), now.getSeconds()]
            .map(v => String(v).padStart(2, '0')).join(':');
    }, 1000);
})();
</script>
