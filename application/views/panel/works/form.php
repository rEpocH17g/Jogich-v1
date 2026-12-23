<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($work) && $work;
$action  = $is_edit ? site_url("works/edit/{$work->id}") : site_url('works/create');
?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2><?= $is_edit ? 'Proje Düzenle' : 'Yeni Proje' ?></h2>
    <a href="<?= site_url('works') ?>" class="btn-back">← Projeler</a>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-group">
        <label>Ad *</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($is_edit ? $work->title : '', ENT_QUOTES) ?>">
    </div>
    <div class="form-group">
        <label>Açıklama</label>
        <textarea name="description" rows="2"><?= htmlspecialchars($is_edit && $work->description ? $work->description : '', ENT_QUOTES) ?></textarea>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Tür</label>
            <select name="type">
                <option value="github"    <?= ($is_edit && $work->type=='github')?'selected':''    ?>>GitHub</option>
                <option value="website"   <?= ($is_edit && $work->type=='website')?'selected':''   ?>>Website</option>
                <option value="freelance" <?= ($is_edit && $work->type=='freelance')?'selected':'' ?>>Freelance</option>
                <option value="other"     <?= ($is_edit && $work->type=='other')?'selected':''     ?>>Diğer</option>
            </select>
        </div>
        <div class="form-group">
            <label>Durum</label>
            <select name="status">
                <option value="pending"   <?= ($is_edit && $work->status=='pending')?'selected':''   ?>>Bekliyor</option>
                <option value="ongoing"   <?= ($is_edit && $work->status=='ongoing')?'selected':''   ?>>Devam Ediyor</option>
                <option value="completed" <?= ($is_edit && $work->status=='completed')?'selected':'' ?>>Tamamlandı</option>
                <option value="cancelled" <?= ($is_edit && $work->status=='cancelled')?'selected':'' ?>>İptal</option>
            </select>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Başlangıç Tarihi</label>
            <input type="date" name="start_date" value="<?= $is_edit ? ($work->start_date ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Planlanan Bitiş (Deadline)</label>
            <input type="date" name="planned_end_date" value="<?= $is_edit ? ($work->planned_end_date ?? '') : '' ?>">
        </div>
        <div class="form-group">
            <label>Gerçek Bitiş</label>
            <input type="date" name="end_date" value="<?= $is_edit ? ($work->end_date ?? '') : '' ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('works') ?>" class="btn-cancel">İptal</a>
    </div>
</form>

<?php if ($is_edit): ?>
<!-- Task progress summary -->
<?php $prog = $progress ?? ['total'=>0,'completed'=>0,'percent'=>0]; ?>
<?php if ($prog['total'] > 0): ?>
<div class="section-divider"></div>
<div class="subsection-header d-flex justify-content-between align-items-center">
    <h3>Görev Özeti</h3>
    <a href="<?= site_url("works/tasks/{$work->id}") ?>" class="btn-primary-sm"><i class="fas fa-tasks"></i> Görevleri Yönet</a>
</div>
<div class="task-progress-summary">
    <div class="goal-bar-track"><div class="goal-bar-fill" style="width:<?= $prog['percent'] ?>%"></div></div>
    <span><?= $prog['completed'] ?>/<?= $prog['total'] ?> görev tamamlandı (<?= $prog['percent'] ?>%)</span>
</div>
<?php else: ?>
<div class="section-divider"></div>
<div class="subsection-header">
    <a href="<?= site_url("works/tasks/{$work->id}") ?>" class="btn-primary-sm"><i class="fas fa-tasks"></i> Görev Ekle & Yönet</a>
</div>
<?php endif; ?>
<?php endif; ?>
