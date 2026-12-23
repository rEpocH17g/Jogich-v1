<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı</th>
                    <th>İkon</th>
                    <th>Başlık</th>
                    <th>Renk</th>
                    <th>Sabitlenmiş</th>
                    <th>Güncelleme</th>
                    <th>İçerik</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($notes)): ?>
                <tr><td colspan="8" style="text-align:center;padding:2rem;color:#94a3b8;">Henüz not yok.</td></tr>
                <?php else: ?>
                <?php foreach ($notes as $n): ?>
                <tr>
                    <td><?= (int)$n->id ?></td>
                    <td><?= htmlspecialchars($n->user_email ?? '') ?></td>
                    <td><i class="fas <?= htmlspecialchars($n->icon) ?>"></i></td>
                    <td><strong><?= htmlspecialchars($n->title) ?></strong></td>
                    <td><span class="badge-role" style="background:<?= $n->color === 'default' ? '#f1f5f9' : '' ?>;"><?= htmlspecialchars($n->color) ?></span></td>
                    <td><?= $n->is_pinned ? '<i class="fas fa-thumbtack" style="color:#6366f1;"></i>' : '—' ?></td>
                    <td style="font-size:.78rem;white-space:nowrap;"><?= date('d.m.Y H:i', strtotime($n->updated_at)) ?></td>
                    <td>
                        <button class="admin-btn-sm" onclick="this.nextElementSibling.classList.toggle('show')">
                            <i class="fas fa-eye"></i> Görüntüle
                        </button>
                        <div class="note-preview-popup">
                            <div class="note-preview-content"><?= $n->content ?></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.admin-btn-sm {
    padding: 0.3rem 0.7rem;
    font-size: 0.72rem; font-weight: 600;
    border: 1px solid rgba(99,102,241,0.2);
    background: rgba(99,102,241,0.06);
    color: #6366f1; border-radius: 8px;
    cursor: pointer; transition: all 0.2s;
}
.admin-btn-sm:hover {
    background: rgba(99,102,241,0.12);
}

.note-preview-popup {
    display: none; margin-top: 0.5rem;
    background: #f8fafc; border: 1px solid #e2e8f0;
    border-radius: 12px; padding: 1rem 1.2rem;
    max-height: 300px; overflow-y: auto;
    font-size: 0.82rem; line-height: 1.6;
    color: #334155;
}
.note-preview-popup.show { display: block; }

.note-preview-content h1 { font-size: 1.4rem; font-weight: 700; margin: 0.8rem 0 0.4rem; }
.note-preview-content h2 { font-size: 1.15rem; font-weight: 700; margin: 0.6rem 0 0.3rem; }
.note-preview-content h3 { font-size: 1rem; font-weight: 600; margin: 0.5rem 0 0.3rem; }
.note-preview-content pre {
    background: #1e1e2e; color: #cdd6f4;
    border-radius: 8px; padding: 0.8rem 1rem;
    font-family: monospace; font-size: 0.78rem;
    overflow-x: auto; white-space: pre-wrap;
}
.note-preview-content blockquote {
    border-left: 3px solid #6366f1; padding-left: 1rem;
    color: #64748b; font-style: italic; margin: 0.5rem 0;
}
</style>
