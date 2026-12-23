<?php defined('BASEPATH') OR exit; ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Kullanici</th><th>Baslik</th><th>Tur</th><th>Durum</th><th>Baslangic</th><th>Planlanan Bitis</th><th>URL</th></tr>
            </thead>
            <tbody>
            <?php foreach ($works as $w): ?>
            <tr>
                <td><?= (int)$w->id ?></td>
                <td><?= htmlspecialchars($w->user_email ?? '-') ?></td>
                <td><?= htmlspecialchars($w->title) ?></td>
                <td><?= htmlspecialchars($w->type) ?></td>
                <td><span class="badge-role <?= $w->status === 'completed' ? 'user' : 'admin' ?>"><?= htmlspecialchars($w->status) ?></span></td>
                <td><?= htmlspecialchars($w->start_date) ?></td>
                <td><?= htmlspecialchars($w->planned_end_date) ?></td>
                <td><?php if ($w->url): ?><a href="<?= htmlspecialchars($w->url) ?>" target="_blank" rel="noopener noreferrer">Link</a><?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
