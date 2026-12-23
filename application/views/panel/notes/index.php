<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <h2><i class="fas fa-book"></i> Notlarım</h2>
    <a href="<?= site_url('notes/create') ?>" class="btn-note-new">
        <i class="fas fa-plus"></i> Yeni Not
    </a>
</div>

<?php
$pinned   = array_filter($notes, function($n) { return $n->is_pinned; });
$unpinned = array_filter($notes, function($n) { return !$n->is_pinned; });

$color_map = [
    'default' => ['bg' => 'var(--bg-card, #fff)',       'border' => 'var(--border, #e2e8f0)'],
    'pink'    => ['bg' => '#fdf2f8', 'border' => '#fbcfe8'],
    'purple'  => ['bg' => '#faf5ff', 'border' => '#e9d5ff'],
    'blue'    => ['bg' => '#eff6ff', 'border' => '#bfdbfe'],
    'green'   => ['bg' => '#f0fdf4', 'border' => '#bbf7d0'],
    'yellow'  => ['bg' => '#fefce8', 'border' => '#fde68a'],
    'orange'  => ['bg' => '#fff7ed', 'border' => '#fed7aa'],
    'red'     => ['bg' => '#fef2f2', 'border' => '#fecaca'],
    'cyan'    => ['bg' => '#ecfeff', 'border' => '#a5f3fc'],
];
?>

<?php if (!empty($pinned)): ?>
<div class="notes-section-label"><i class="fas fa-thumbtack"></i> Sabitlenmiş</div>
<div class="notes-grid">
    <?php foreach ($pinned as $n):
        $c = $color_map[$n->color] ?? $color_map['default'];
        $preview = strip_tags($n->content);
        $preview = mb_substr($preview, 0, 160);
    ?>
    <a href="<?= site_url('notes/edit/' . $n->id) ?>" class="note-card pinned" style="background:<?= $c['bg'] ?>;border-color:<?= $c['border'] ?>;">
        <div class="note-card-head">
            <span class="note-icon"><i class="fas <?= htmlspecialchars($n->icon) ?>"></i></span>
            <span class="note-pin"><i class="fas fa-thumbtack"></i></span>
        </div>
        <div class="note-card-title"><?= htmlspecialchars($n->title) ?></div>
        <div class="note-card-preview"><?= htmlspecialchars($preview) ?></div>
        <div class="note-card-date"><?= date('d.m.Y H:i', strtotime($n->updated_at)) ?></div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (!empty($unpinned)): ?>
<?php if (!empty($pinned)): ?>
<div class="notes-section-label" style="margin-top:1.5rem;"><i class="fas fa-sticky-note"></i> Diğer Notlar</div>
<?php endif; ?>
<div class="notes-grid">
    <?php foreach ($unpinned as $n):
        $c = $color_map[$n->color] ?? $color_map['default'];
        $preview = strip_tags($n->content);
        $preview = mb_substr($preview, 0, 160);
    ?>
    <a href="<?= site_url('notes/edit/' . $n->id) ?>" class="note-card" style="background:<?= $c['bg'] ?>;border-color:<?= $c['border'] ?>;">
        <div class="note-card-head">
            <span class="note-icon"><i class="fas <?= htmlspecialchars($n->icon) ?>"></i></span>
        </div>
        <div class="note-card-title"><?= htmlspecialchars($n->title) ?></div>
        <div class="note-card-preview"><?= htmlspecialchars($preview) ?></div>
        <div class="note-card-date"><?= date('d.m.Y H:i', strtotime($n->updated_at)) ?></div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (empty($notes)): ?>
<div class="notes-empty">
    <i class="fas fa-feather-alt"></i>
    <p>Henüz not yok. İlk notunu oluştur!</p>
    <a href="<?= site_url('notes/create') ?>" class="btn-note-new">
        <i class="fas fa-plus"></i> Yeni Not
    </a>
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

.notes-section-label {
    font-size: 0.75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-muted, #94a3b8);
    margin-bottom: 0.8rem;
    display: flex; align-items: center; gap: 0.5rem;
}

.notes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1rem;
}

.note-card {
    display: flex; flex-direction: column;
    padding: 1.1rem 1.2rem;
    border: 1.5px solid var(--border, #e2e8f0);
    border-radius: var(--radius-lg, 16px);
    text-decoration: none; color: var(--text, #1e1b4b);
    transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
    min-height: 140px;
    position: relative;
    overflow: hidden;
}
.note-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}
.note-card.pinned { box-shadow: 0 2px 12px rgba(124,92,252,0.1); }

.note-card-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 0.5rem;
}
.note-icon {
    font-size: 1.1rem; opacity: 0.6;
    color: var(--primary, var(--accent, #7c5cfc));
}
.note-pin {
    font-size: 0.7rem;
    color: var(--primary, var(--accent, #7c5cfc));
    transform: rotate(30deg);
}

.note-card-title {
    font-size: 0.95rem; font-weight: 700;
    margin-bottom: 0.4rem;
    line-height: 1.3;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}

.note-card-preview {
    font-size: 0.78rem; line-height: 1.5;
    color: var(--text-muted, #64748b);
    flex: 1;
    display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;
}

.note-card-date {
    font-size: 0.65rem;
    color: var(--text-muted, #94a3b8);
    margin-top: 0.6rem;
    opacity: 0.7;
}

.notes-empty {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-muted, #94a3b8);
}
.notes-empty i {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    opacity: 0.3;
    display: block;
}
.notes-empty p { margin-bottom: 1.5rem; font-size: 0.9rem; }

@media (max-width: 600px) {
    .notes-grid {
        grid-template-columns: 1fr;
    }
}
</style>
