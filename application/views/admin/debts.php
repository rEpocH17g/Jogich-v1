<?php defined('BASEPATH') OR exit; ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Kullanici</th><th>Tur</th><th>Karsi Taraf</th><th>Ana Para</th><th>Kalan</th><th>Para Birimi</th><th>Faiz%</th><th>Vade</th><th>Kapali</th></tr>
            </thead>
            <tbody>
            <?php foreach ($debts as $d): ?>
            <tr>
                <td><?= (int)$d->id ?></td>
                <td><?= htmlspecialchars($d->user_email ?? '-') ?></td>
                <td><span class="badge-role <?= $d->type === 'debt' ? 'admin' : 'user' ?>"><?= htmlspecialchars($d->type) ?></span></td>
                <td><?= htmlspecialchars($d->counterparty) ?></td>
                <td><?= number_format($d->principal, 2) ?></td>
                <td><?= number_format($d->remaining_principal, 2) ?></td>
                <td><?= htmlspecialchars($d->currency) ?></td>
                <td><?= $d->interest_rate ?>%</td>
                <td><?= htmlspecialchars($d->due_date) ?></td>
                <td><?= $d->is_closed ? 'Evet' : 'Hayir' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
