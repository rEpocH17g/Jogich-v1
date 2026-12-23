<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="module-header d-flex justify-content-between align-items-center">
    <h2>✅ Todo Listesi</h2>
    <button class="px-5 py-2 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 hover:from-pink-500 hover:to-purple-500' : 'bg-green-600 hover:bg-green-500'; ?> text-white font-bold rounded-full shadow hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300" onclick="openModal('modalAddTodo')">+ Yeni Todo</button>
</div>

<!-- Filter Bar -->
<form method="get" class="filter-form" style="margin-bottom:.75rem">
    <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES) ?>">
    <input type="date" name="date_to"   value="<?= htmlspecialchars($filters['date_to']   ?? '', ENT_QUOTES) ?>">
    <select name="is_completed">
        <option value="">Durum</option>
        <option value="0" <?= ($filters['is_completed']??'')==='0'?'selected':'' ?>>Bekleyen</option>
        <option value="1" <?= ($filters['is_completed']??'')==='1'?'selected':'' ?>>Tamamlanan</option>
    </select>
    <select name="work_id" class="<?php echo $theme === 'hacker' ? 'bg-black text-green-400 border border-green-700' : ''; ?>">
        <option value="">Tüm Projeler</option>
        <?php foreach ($works as $w): ?>
        <option value="<?= $w->id ?>" <?= ($filters['work_id']??'')==$w->id?'selected':'' ?>><?= htmlspecialchars($w->title, ENT_QUOTES) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="px-5 py-2 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 hover:from-pink-500 hover:to-purple-500' : 'bg-green-600 hover:bg-green-500'; ?> text-white font-bold rounded-full shadow hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">Filtrele</button>
    <a href="<?= site_url('todos') ?>" class="px-5 py-2 <?php echo $theme === 'soft' ? 'bg-white/80 border-purple-200 text-purple-600 hover:bg-pink-50 hover:text-pink-500 hover:border-pink-300' : 'bg-black border-green-600 text-green-400 hover:bg-green-900/50 hover:text-green-300 hover:border-green-400'; ?> border font-bold rounded-full shadow-sm hover:shadow-md transition-all duration-300 backdrop-blur-md">Temizle</a>
</form>

<!-- ═══ DUAL PANEL ═══ -->
<div class="todo-dual-panel">

    <!-- ══ LEFT: List ══ -->
    <div class="todo-panel-left">
        <div class="panel-section-head">
            <h3><i class="fas fa-list-ul"></i> Liste</h3>
            <span style="font-size:.75rem;color:var(--text-muted)"><?= count($todos) ?> kayıt</span>
        </div>

        <form method="post" action="<?= site_url('todos/share_multiple') ?>" id="bulkForm">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

        <div class="todo-list-items">
        <?php if (empty($todos)): ?>
            <p class="empty-msg" style="padding:1rem">Todo yok.</p>
        <?php else: ?>
            <?php foreach ($todos as $t): ?>
            <?php
                $shared   = isset($t->shared_by) && $t->shared_by && $t->shared_by != $this->session->userdata('user_id');
                $tdOverdue = $t->due_date && strtotime($t->due_date) < time() && !$t->is_completed;
            ?>
            <div class="todo-list-item <?= $t->is_completed ? 'todo-done' : '' ?> <?= $tdOverdue ? 'todo-overdue' : '' ?>" data-id="<?= $t->id ?>">
                <input type="checkbox" name="todo_ids[]" value="<?= $t->id ?>" class="bulk-check">
                <a href="<?= site_url("todos/toggle/{$t->id}") ?>" class="todo-toggle" title="Tamamlandı">
                    <?= $t->is_completed ? '<i class="fas fa-check-circle" style="color:#10b981"></i>' : '<i class="far fa-circle" style="color:#64748b"></i>' ?>
                </a>
                <div class="todo-content">
                    <span class="todo-title"><?= htmlspecialchars($t->title, ENT_QUOTES) ?></span>
                    <?php if ($t->description): ?>
                    <span class="todo-desc"><?= htmlspecialchars($t->description, ENT_QUOTES) ?></span>
                    <?php endif; ?>
                    <div class="todo-meta">
                        <?php if ($t->due_date): ?>
                        <span class="todo-due <?= $tdOverdue ? 'due-overdue' : '' ?>">
                            <i class="fas fa-calendar-check"></i> <?= date('d.m.Y', strtotime($t->due_date)) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($t->work_title)): ?>
                        <span class="todo-project"><i class="fas fa-folder"></i> <?= htmlspecialchars($t->work_title, ENT_QUOTES) ?></span>
                        <?php endif; ?>
                        <?php if ($shared): ?>
                        <span class="badge-shared">Paylaşıldı</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="todo-actions-row">
                    <a href="<?= site_url("todos/edit/{$t->id}") ?>" class="btn-icon-edit" title="Düzenle"><i class="fas fa-pen"></i></a>
                    <a href="<?= site_url("todos/share/{$t->id}") ?>" class="btn-icon-share" title="Paylaş"><i class="fas fa-share-alt"></i></a>
                    <button type="button" class="btn-icon-delete" onclick="confirmTodoDel('<?= site_url("todos/delete/{$t->id}") ?>')" title="Sil"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>

        <?php if (!empty($todos)): ?>
        <div class="bulk-actions flex items-center gap-3 mt-3 pt-3 border-t <?php echo $theme === 'soft' ? 'border-purple-200/50' : 'border-green-800/50'; ?>">
            <button type="button" class="px-4 py-2 <?php echo $theme === 'soft' ? 'bg-white/80 border-purple-200 text-purple-600 hover:bg-pink-50 hover:text-pink-500 hover:border-pink-300' : 'bg-black border-green-600 text-green-400 hover:bg-green-900/50 hover:text-green-300 hover:border-green-400'; ?> border font-bold rounded-full shadow-sm hover:shadow-md transition-all duration-300 text-sm" onclick="document.querySelectorAll('.bulk-check').forEach(c=>c.checked=true)">Tümünü Seç</button>
            <button type="submit" class="px-4 py-2 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-blue-400 to-cyan-400 hover:from-blue-500 hover:to-cyan-500' : 'bg-green-600 hover:bg-green-500'; ?> text-white font-bold rounded-full shadow hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 text-sm">Seçilileri Paylaş</button>
        </div>
        <?php endif; ?>
        </form>
    </div>

    <!-- ══ RIGHT: Kanban ══ -->
    <div class="todo-panel-right">
        <div class="panel-section-head">
            <h3><i class="fas fa-columns"></i> Kanban Board</h3>
            <span class="kanban-hint">Sürükle & bırak</span>
        </div>

        <div class="kanban-board">
            <div class="kanban-col" id="col-todo" ondragover="event.preventDefault()" ondrop="onTodoDrop(event,'todo')">
                <div class="kanban-col-head col-todo-head">
                    <span class="col-dot dot-todo"></span><span>Yapılacak</span>
                    <span class="col-count" id="cnt-todo">0</span>
                </div>
                <div class="kanban-cards" id="cards-todo"></div>
            </div>
            <div class="kanban-col" id="col-doing" ondragover="event.preventDefault()" ondrop="onTodoDrop(event,'doing')">
                <div class="kanban-col-head col-doing-head">
                    <span class="col-dot dot-doing"></span><span>Devam Ediyor</span>
                    <span class="col-count" id="cnt-doing">0</span>
                </div>
                <div class="kanban-cards" id="cards-doing"></div>
            </div>
            <div class="kanban-col" id="col-done" ondragover="event.preventDefault()" ondrop="onTodoDrop(event,'done')">
                <div class="kanban-col-head col-done-head">
                    <span class="col-dot dot-done"></span><span>Tamamlandı</span>
                    <span class="col-count" id="cnt-done">0</span>
                </div>
                <div class="kanban-cards" id="cards-done"></div>
            </div>
        </div>
    </div>

</div>

<!-- Modal: Yeni Todo -->
<div id="modalAddTodo" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Yeni Todo</h3>
            <button class="modal-close" onclick="closeModal('modalAddTodo')">✕</button>
        </div>
        <form method="post" action="<?= site_url('todos/create') ?>" class="modal-form">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <div class="form-group">
                <label>Başlık *</label>
                <input type="text" name="title" required autofocus>
            </div>
            <div class="form-group">
                <label>Açıklama</label>
                <textarea name="description" rows="2"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Son Tarih</label>
                    <input type="date" name="due_date">
                </div>
                <div class="form-group">
                    <label>Proje</label>
                    <select name="work_id">
                        <option value="">— Yok —</option>
                        <?php foreach ($works as $w): ?>
                        <option value="<?= $w->id ?>"><?= htmlspecialchars($w->title, ENT_QUOTES) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-actions mt-4 flex gap-3">
                <button type="submit" class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 hover:from-pink-500 hover:to-purple-500' : 'bg-green-600 hover:bg-green-500'; ?> text-white font-bold rounded-full shadow hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">Ekle</button>
                <button type="button" class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-white/80 border-purple-200 text-purple-600 hover:bg-pink-50 hover:text-pink-500 hover:border-pink-300' : 'bg-black border-green-600 text-green-400 hover:bg-green-900/50 hover:text-green-300 hover:border-green-400'; ?> border font-bold rounded-full shadow-sm hover:shadow-md transition-all duration-300" onclick="closeModal('modalAddTodo')">İptal</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div id="modalDelTodo" class="modal-overlay" style="display:none">
    <div class="modal-box modal-sm">
        <div class="modal-header">
            <h3>Silme Onayı</h3>
            <button class="modal-close" onclick="closeModal('modalDelTodo')">✕</button>
        </div>
        <div class="modal-body"><p>Bu todo'yu silmek istediğinizden emin misiniz?</p></div>
        <div class="modal-actions mt-4 flex gap-3">
            <a href="#" id="delTodoBtn" class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-red-500 to-rose-400 hover:from-red-600 hover:to-rose-500' : 'bg-red-600 hover:bg-red-500'; ?> text-white font-bold rounded-full shadow hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">Sil</a>
            <button class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-white/80 border-purple-200 text-purple-600 hover:bg-pink-50 hover:text-pink-500 hover:border-pink-300' : 'bg-black border-green-600 text-green-400 hover:bg-green-900/50 hover:text-green-300 hover:border-green-400'; ?> border font-bold rounded-full shadow-sm hover:shadow-md transition-all duration-300" onclick="closeModal('modalDelTodo')">İptal</button>
        </div>
    </div>
</div>

<style>
/* ─── Dual Panel ─── */
.todo-dual-panel {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 1.2rem;
    margin-top: .3rem;
}

/* Left list panel */
.todo-panel-left {
    background: <?php echo $theme === 'soft' ? 'var(--bg2, #fef2f6)' : 'var(--bg2, #12151f)'; ?>;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 230px);
    overflow: hidden;
}
.todo-list-items {
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: .35rem;
    padding-right: .25rem;
}
.todo-list-items::-webkit-scrollbar { width: 3px; }
.todo-list-items::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

.todo-list-item {
    display: flex;
    align-items: center;
    gap: .45rem;
    padding: .5rem .7rem;
    background: <?php echo $theme === 'soft' ? 'rgba(255, 255, 255, 0.6)' : 'rgba(0, 0, 0, 0.4)'; ?>;
    border: 1px solid <?php echo $theme === 'soft' ? 'rgba(192, 132, 252, 0.15)' : 'rgba(0, 255, 65, 0.15)'; ?>;
    border-radius: 10px;
    transition: all .2s;
    animation: slideIn .2s ease;
    color: var(--text);
}
.todo-list-item:hover { 
    border-color: <?php echo $theme === 'soft' ? 'var(--blush)' : 'var(--accent)'; ?>; 
    background: <?php echo $theme === 'soft' ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.8)'; ?>; 
    box-shadow: 0 2px 8px <?php echo $theme === 'soft' ? 'rgba(255, 143, 171, 0.1)' : 'rgba(0, 255, 65, 0.1)'; ?>; 
}
.todo-list-item.todo-done { opacity: .45; }
.todo-list-item.todo-overdue { border-color: rgba(239,68,68,.4); }

.todo-toggle { text-decoration: none; font-size: 1rem; flex-shrink: 0; }
.todo-content { flex: 1; display: flex; flex-direction: column; gap: .1rem; min-width: 0; }
.todo-title { font-size: .86rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.todo-list-item.todo-done .todo-title { text-decoration: line-through; }
.todo-desc { font-size: .72rem; opacity: .55; }
.todo-meta { display: flex; gap: .4rem; flex-wrap: wrap; margin-top: .1rem; }
.todo-due { font-size: .68rem; color: var(--text-muted); display: flex; align-items: center; gap: .2rem; }
.todo-due.due-overdue { color: #ef4444; font-weight: 700; }
.todo-project { font-size: .68rem; color: var(--accent); display: flex; align-items: center; gap: .2rem; }
.badge-shared { font-size: .65rem; background: rgba(34,211,238,.15); color: var(--accent); padding: 1px 5px; border-radius: 6px; }

.todo-actions-row { display: flex; gap: .25rem; align-items: center; flex-shrink: 0; }
.btn-icon-share { background:none;border:none;cursor:pointer;font-size:.8rem;padding:.2rem .35rem;border-radius:6px;color:var(--text-muted);transition:all .15s;text-decoration:none; }
.btn-icon-share:hover { background:rgba(34,211,238,.1);color:var(--accent); }

.bulk-check { accent-color: <?php echo $theme === 'soft' ? 'var(--blush)' : 'var(--accent)'; ?>; }

/* Right kanban panel */
.todo-panel-right {
    background: <?php echo $theme === 'soft' ? 'var(--bg2, #fef2f6)' : 'var(--bg2, #12151f)'; ?>;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 230px);
    overflow: hidden;
}

/* Re-use kanban styles from tasks.php — defined globally */
.kanban-board {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .75rem;
    flex: 1;
    overflow: hidden;
    min-height: 0;
}
.kanban-col {
    display: flex; flex-direction: column;
    background: <?php echo $theme === 'soft' ? 'rgba(255, 255, 255, 0.4)' : 'rgba(0, 0, 0, 0.3)'; ?>;
    border-radius: 12px;
    border: 1px solid <?php echo $theme === 'soft' ? 'rgba(192, 132, 252, 0.1)' : 'rgba(0, 255, 65, 0.1)'; ?>;
    transition: border-color .2s;
    overflow: hidden;
}
.kanban-col.drag-over { border-color: <?php echo $theme === 'soft' ? 'var(--blush)' : 'var(--accent)'; ?>; background: <?php echo $theme === 'soft' ? 'rgba(255, 143, 171, 0.05)' : 'rgba(0, 255, 65, 0.05)'; ?>; }
.kanban-col-head { display:flex;align-items:center;gap:.4rem;padding:.6rem .75rem;font-size:.8rem;font-weight:700;letter-spacing:.03em;text-transform:uppercase;border-bottom:1px solid var(--border);position:sticky;top:0; }
.col-todo-head { color:#94a3b8; } .col-doing-head { color:#f59e0b; } .col-done-head { color:#10b981; }
.col-dot { width:8px;height:8px;border-radius:50%;flex-shrink:0; }
.dot-todo{background:#94a3b8;}.dot-doing{background:#f59e0b;}.dot-done{background:#10b981;}
.col-count { margin-left:auto;background:<?php echo $theme === 'soft' ? 'rgba(255,255,255,.5)' : 'rgba(0,0,0,0.5)'; ?>;padding:1px 7px;border-radius:10px;font-size:.7rem; color:var(--text); }
.kanban-cards { flex:1;overflow-y:auto;padding:.5rem;display:flex;flex-direction:column;gap:.4rem;min-height:60px; }
.kanban-cards::-webkit-scrollbar { width:3px; } .kanban-cards::-webkit-scrollbar-thumb { background:var(--border);border-radius:10px; }
.kanban-card { background:<?php echo $theme === 'soft' ? 'rgba(255,255,255,0.8)' : 'rgba(0,0,0,0.8)'; ?>;border:1px solid var(--border);border-radius:10px;padding:.55rem .75rem;font-size:.82rem;cursor:grab;transition:all .2s;animation:popIn .25s cubic-bezier(.4,0,.2,1);user-select:none; color:var(--text); box-shadow: 0 2px 4px <?php echo $theme === 'soft' ? 'rgba(192, 132, 252, 0.05)' : 'rgba(0, 255, 65, 0.05)'; ?>; }
.kanban-card:hover { border-color:<?php echo $theme === 'soft' ? 'var(--blush)' : 'var(--accent)'; ?>;transform:translateY(-1px);box-shadow:0 4px 12px <?php echo $theme === 'soft' ? 'rgba(255,143,171,0.15)' : 'rgba(0,255,65,0.15)'; ?>; }
.kanban-card.dragging { opacity:.35;transform:rotate(2deg) scale(.97);cursor:grabbing; }
.kc-title{display:block;font-weight:600;}.kc-due{font-size:.68rem;color:var(--text-muted);margin-top:.2rem;display:flex;align-items:center;gap:.2rem;}.kc-due.kc-overdue{color:#ef4444;}
@keyframes popIn { from{opacity:0;transform:scale(.9);}to{opacity:1;transform:scale(1);} }
@keyframes slideIn { from{opacity:0;transform:translateX(-8px);}to{opacity:1;transform:none;} }

@media (max-width: 900px) {
    .todo-dual-panel { grid-template-columns: 1fr; }
    .todo-panel-left,.todo-panel-right { max-height: 400px; }
    .kanban-board { min-height: 280px; }
}
@media (max-width: 600px) {
    .kanban-board { grid-template-columns: 1fr; }
}
</style>

<script>
const TODO_LS_KEY   = 'todo_kanban_doing';
const TODO_BASE_URL = '<?= base_url() ?>';
const TODO_CSRF_NAME  = '<?= $this->security->get_csrf_token_name() ?>';
const TODO_CSRF_TOKEN = '<?= $this->security->get_csrf_hash() ?>';

const todos = <?= json_encode(array_map(function($t) {
    return [
        'id'           => (int)$t->id,
        'title'        => $t->title,
        'is_completed' => (int)$t->is_completed,
        'due_date'     => $t->due_date ?? null,
    ];
}, $todos)) ?>;

const doingTodoIds = JSON.parse(localStorage.getItem(TODO_LS_KEY) || '[]');
let draggingTodo = null;

function buildTodoKanban() {
    ['todo','doing','done'].forEach(c => document.getElementById('cards-'+c).innerHTML = '');
    todos.forEach(t => {
        const col = t.is_completed ? 'done' : (doingTodoIds.includes(t.id) ? 'doing' : 'todo');
        const today = new Date().toISOString().split('T')[0];
        const overdue = t.due_date && t.due_date < today && !t.is_completed;
        const card = document.createElement('div');
        card.className = 'kanban-card';
        card.draggable = true;
        card.dataset.id  = t.id;
        card.dataset.col = col;
        card.innerHTML = `<span class="kc-title">${escHtml(t.title)}</span>${t.due_date?`<span class="kc-due ${overdue?'kc-overdue':''}"><i class="fas fa-calendar-check"></i> ${fmtDate(t.due_date)}</span>`:''}`;
        card.addEventListener('dragstart', e => {
            draggingTodo = e.currentTarget;
            draggingTodo.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        });
        card.addEventListener('dragend', () => {
            if (draggingTodo) draggingTodo.classList.remove('dragging');
            document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('drag-over'));
            draggingTodo = null;
        });
        document.getElementById('cards-'+col).appendChild(card);
    });
    updateTodoCounts();
}

function updateTodoCounts() {
    ['todo','doing','done'].forEach(col => {
        document.getElementById('cnt-'+col).textContent = document.getElementById('cards-'+col).children.length;
    });
}

function updateLeftList(id, isCompleted) {
    let item = document.querySelector(`.todo-list-item[data-id="${id}"]`);
    if(item) {
        if(isCompleted) {
            item.classList.add('todo-done');
            item.querySelector('.todo-toggle').innerHTML = '<i class="fas fa-check-circle" style="color:#10b981"></i>';
            let title = item.querySelector('.todo-title');
            if(title) title.style.textDecoration = 'line-through';
        } else {
            item.classList.remove('todo-done');
            item.querySelector('.todo-toggle').innerHTML = '<i class="far fa-circle" style="color:#64748b"></i>';
            let title = item.querySelector('.todo-title');
            if(title) title.style.textDecoration = 'none';
        }
    }
}

window.onTodoDrop = function(e, targetCol) {
    e.preventDefault();
    document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('drag-over'));
    if (!draggingTodo) return;
    const taskId  = parseInt(draggingTodo.dataset.id);
    const fromCol = draggingTodo.dataset.col;
    if (fromCol === targetCol) return;

    draggingTodo.style.transition = 'all .18s';
    draggingTodo.style.opacity = '0';

    setTimeout(() => {
        const t = todos.find(x => x.id === taskId);
        if (!t) return;

        if (targetCol === 'done') {
            t.is_completed = 1;
            removeTodoDoing(taskId);
            ajaxTodoToggle(taskId);
        } else if (targetCol === 'todo') {
            if (t.is_completed) { t.is_completed = 0; ajaxTodoToggle(taskId); }
            removeTodoDoing(taskId);
        } else if (targetCol === 'doing') {
            if (t.is_completed) { t.is_completed = 0; ajaxTodoToggle(taskId); }
            if (!doingTodoIds.includes(taskId)) doingTodoIds.push(taskId);
            localStorage.setItem(TODO_LS_KEY, JSON.stringify(doingTodoIds));
        }
        buildTodoKanban();
        updateLeftList(taskId, t.is_completed);
    }, 170);
};

document.querySelectorAll('.kanban-col').forEach(col => {
    col.addEventListener('dragover',  () => col.classList.add('drag-over'));
    col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
});

function removeTodoDoing(id) {
    const idx = doingTodoIds.indexOf(id);
    if (idx > -1) doingTodoIds.splice(idx, 1);
    localStorage.setItem(TODO_LS_KEY, JSON.stringify(doingTodoIds));
}

function ajaxTodoToggle(id) {
    fetch(TODO_BASE_URL + 'todos/ajax_toggle/' + id, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `${encodeURIComponent(TODO_CSRF_NAME)}=${encodeURIComponent(TODO_CSRF_TOKEN)}`
    });
}

// Modals
function openModal(id) { document.getElementById(id).style.display='flex'; document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).style.display='none'; document.body.style.overflow=''; }
function confirmTodoDel(url) {
    document.getElementById('delTodoBtn').href = url;
    openModal('modalDelTodo');
}
document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', e => { if(e.target===el) closeModal(el.id); });
});

function escHtml(s) { return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function fmtDate(d) { const [y,m,day]=d.split('-'); return `${day}.${m}.${y}`; }

buildTodoKanban();
</script>
