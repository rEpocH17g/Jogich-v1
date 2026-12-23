<?php defined('BASEPATH') OR exit; ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Kullanici</th><th>Site Adi</th><th>Kullanici Adi</th><th>E-posta</th><th>Verify</th><th>Dongusal</th><th>Hesap Acilis</th><th>Kapanis Talebi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($vaults as $v): ?>
            <tr>
                <td><?= (int)$v->id ?></td>
                <td><?= htmlspecialchars($v->user_email ?? '-') ?></td>
                <td><?= htmlspecialchars($v->site_name) ?></td>
                <td><?= htmlspecialchars($v->username) ?></td>
                <td><?= htmlspecialchars($v->email) ?></td>
                <td><?= $v->email_verified ? '<span class="badge-role user">Verified</span>' : '<span class="badge-role admin">Pending</span>' ?></td>
                <td><?= $v->is_rotating ? 'Evet' : 'Hayir' ?></td>
                <td><?= htmlspecialchars($v->account_opened_at) ?></td>
                <td><?= $v->close_requested ? '<span class="badge-role admin">Evet</span>' : '-' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
