<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= htmlspecialchars($vault->site_name, ENT_QUOTES) ?> — Şifre Geçmişi</h2>
    <a href="<?= site_url('vault') ?>" class="btn-back">← Geri</a>
</div>

<?php if (empty($history)): ?>
    <p class="empty-msg">Şifre değişiklik geçmişi yok.</p>
<?php else: ?>
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Eski Şifre</th>
                <th>Değiştirilme Tarihi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $i => $h): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><code><?= htmlspecialchars($h->old_password_plain, ENT_QUOTES) ?></code></td>
                <td><?= date('d.m.Y H:i', strtotime($h->changed_at)) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
