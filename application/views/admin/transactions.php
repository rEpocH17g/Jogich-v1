<?php defined('BASEPATH') OR exit; ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>ID</th><th>Kullanici</th><th>Tarih</th><th>Tur</th><th>Tutar</th><th>Kur</th><th>TRY</th><th>Para Birimi</th><th>Kategori</th><th>Kasa</th><th>Aciklama</th></tr>
            </thead>
            <tbody>
            <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= (int)$t->id ?></td>
                <td><?= htmlspecialchars($t->user_email ?? '-') ?></td>
                <td><?= htmlspecialchars($t->transaction_date) ?></td>
                <td><span class="badge-role <?= $t->type === 'income' ? 'user' : 'admin' ?>"><?= htmlspecialchars($t->type) ?></span></td>
                <td><?= number_format($t->amount, 2) ?></td>
                <td><?= number_format($t->exchange_rate, 4) ?></td>
                <td><?= number_format($t->amount_try, 2) ?></td>
                <td><?= htmlspecialchars($t->currency) ?></td>
                <td><?= htmlspecialchars($t->category_name ?? '-') ?></td>
                <td><?= htmlspecialchars($t->cashbox_name ?? '-') ?></td>
                <td><?= htmlspecialchars(mb_substr($t->description ?? '', 0, 40)) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
