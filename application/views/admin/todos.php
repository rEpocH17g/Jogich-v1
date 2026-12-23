<?php defined('BASEPATH') OR exit; ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Kullanici</th><th>Baslik</th><th>Proje</th><th>Vade</th><th>Tamamlandi</th><th>Paylasildi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($todos as $t): ?>
            <tr>
                <td><?= (int)$t->id ?></td>
                <td><?= htmlspecialchars($t->user_email ?? '-') ?></td>
                <td><?= htmlspecialchars($t->title) ?></td>
                <td><?= htmlspecialchars($t->work_title ?? '-') ?></td>
                <td><?= htmlspecialchars($t->due_date) ?></td>
                <td><?= $t->is_completed ? '<span class="badge-role user">Evet</span>' : '<span class="badge-role admin">Hayir</span>' ?></td>
                <td><?= $t->is_shared ? '<span class="badge-role user">Evet</span>' : '-' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
