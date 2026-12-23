<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <h2><i class="fas fa-trash"></i> Çöp Kutusu</h2>
    <a href="<?= site_url('notes/index') ?>" class="btn-note-new">
        <i class="fas fa-arrow-left"></i> Notlara Dön
    </a>
</div>

<?php if (!empty($notes)): ?>
<div class="notes-grid" style="margin-top:20px;">
    <?php foreach ($notes as $n):
        $preview = strip_tags($n->content);
        $preview = mb_substr($preview, 0, 160);
    ?>
    <div class="note-card" style="background:var(--bg-card);border-color:var(--border);display:flex;flex-direction:column;">
        <div class="note-card-head">
            <span class="note-icon"><i class="fas <?= htmlspecialchars($n->icon) ?>"></i></span>
        </div>
        <div class="note-card-title" style="margin-bottom:auto;"><?= htmlspecialchars($n->title) ?></div>
        <div class="note-card-preview"><?= htmlspecialchars($preview) ?></div>
        <div class="note-card-date" style="margin-top:10px;">Silinme: <?= date('d.m.Y H:i', strtotime($n->updated_at)) ?></div>
        
        <div style="display:flex;gap:10px;margin-top:15px;border-top:1px solid var(--border);padding-top:10px;">
            <a href="<?= site_url('notes/restore/' . $n->id) ?>" class="ne-btn" style="flex:1;text-align:center;color:var(--primary);text-decoration:none;"><i class="fas fa-undo"></i> Geri Al</a>
            <a href="<?= site_url('notes/delete_permanent/' . $n->id) ?>" class="ne-btn" style="flex:1;text-align:center;color:#dc2626;text-decoration:none;" onclick="return confirm('Kalıcı olarak silinecek, emin misiniz?')"><i class="fas fa-trash-alt"></i> Tamamen Sil</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="notes-empty">
    <i class="fas fa-trash-restore-alt"></i>
    <p>Çöp kutusu boş.</p>
</div>
<?php endif; ?>

<style>
.btn-note-new {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.55rem 1.3rem;
    background: linear-gradient(135deg, var(--primary, #7c5cfc), var(--primary-dark, var(--accent, #6343e0)));
    color: #fff; text-decoration: none;
    border-radius: var(--radius-full, 50px);
    font-size: 0.82rem; font-weight: 600;
    transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
    box-shadow: 0 2px 12px rgba(124,92,252,0.2);
}
.btn-note-new:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 20px rgba(124,92,252,0.35);
}
.ne-btn {
    padding: 0.5rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s;
    background: rgba(0,0,0,0.03);
}
.ne-btn:hover { background: rgba(0,0,0,0.06); }
</style>
