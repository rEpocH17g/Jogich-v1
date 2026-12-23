<?php defined('BASEPATH') OR exit; ?>

<div class="admin-stat-row">
    <div class="admin-stat-card">
        <div class="admin-stat-label">Kullanıcılar</div>
        <div class="admin-stat-value blue"><?= count($users) ?></div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-label">İşlemler</div>
        <div class="admin-stat-value green"><?= $total_transactions ?></div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-label">Borç/Alacak</div>
        <div class="admin-stat-value red"><?= $total_debts ?></div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-label">Projeler</div>
        <div class="admin-stat-value blue"><?= $total_works ?></div>
    </div>
</div>

<div class="admin-card">
    <h3 style="font-size:1rem;font-weight:600;margin-bottom:.8rem;">Kullanıcılar</h3>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>E-posta</th><th>Rol</th><th>Kayıt</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u->id ?></td>
                <td><?= htmlspecialchars($u->email) ?></td>
                <td><span class="badge-role <?= $u->role === 'admin' ? 'admin' : 'user' ?>"><?= htmlspecialchars($u->role) ?></span></td>
                <td><?= htmlspecialchars($u->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
