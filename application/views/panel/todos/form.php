<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($todo) && $todo;
$action  = $is_edit ? site_url("todos/edit/{$todo->id}") : site_url('todos/create');
?>
<div class="module-header">
    <h2><?= $is_edit ? 'Todo Düzenle' : 'Yeni Todo' ?></h2>
</div>

<form method="post" action="<?= $action ?>" class="form-box">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

    <div class="form-group">
        <label>Başlık *</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($is_edit ? $todo->title : '', ENT_QUOTES) ?>">
    </div>
    <div class="form-group">
        <label>Açıklama</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($is_edit && $todo->description ? $todo->description : '', ENT_QUOTES) ?></textarea>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Son Tarih</label>
            <input type="date" name="due_date" value="<?= $is_edit && $todo->due_date ? $todo->due_date : '' ?>">
        </div>
        <div class="form-group">
            <label>Proje</label>
            <select name="work_id">
                <option value="">— Seç —</option>
                <?php foreach ($works as $w): ?>
                <option value="<?= $w->id ?>" <?= ($is_edit && $todo->work_id == $w->id)?'selected':'' ?>><?= htmlspecialchars($w->name, ENT_QUOTES) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Kaydet</button>
        <a href="<?= site_url('todos') ?>" class="btn-cancel">İptal</a>
    </div>
</form>
