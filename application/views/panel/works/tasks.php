<?php defined('BASEPATH') OR exit('No direct script access allowed');
$isSoft = ($theme ?? '') === 'soft';

// Theme variables for Tasks & Kanban
$bgPanel     = $isSoft ? 'bg-white/80 shadow-lg border-gray-200' : 'bg-black/40 border-white/10 backdrop-blur-xl';
$bgList      = $isSoft ? 'bg-gray-50' : 'bg-black/40';
$bgCol       = $isSoft ? 'bg-gray-50 border-gray-200 shadow-inner' : 'bg-black/50 border-white/5';
$bgCard      = $isSoft ? 'bg-white shadow-sm border-gray-200 hover:border-cyan-300' : 'bg-white/5 border-white/5 hover:border-cyan-500/30';
$bgCardHover = $isSoft ? 'rgba(255,255,255,1)' : 'rgba(255,255,255,0.05)';
$textTitle   = $isSoft ? 'text-slate-800' : 'text-white';
$textMuted   = $isSoft ? 'text-slate-500' : 'text-white/40';
$textMuted2  = $isSoft ? 'text-slate-400' : 'text-white/30';
$bgHeader    = $isSoft ? 'bg-white border-gray-200' : 'bg-white/5 border-white/5';
$bgModal     = $isSoft ? 'bg-white' : 'bg-gray-900';
$bgInput     = $isSoft ? 'bg-gray-50 border-gray-200 text-slate-800' : 'bg-black/50 border-white/10 text-white';
$btnAction   = $isSoft ? 'bg-white border-gray-200 text-slate-500 hover:bg-gray-50 hover:text-slate-700 shadow-sm' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10 hover:text-white';
$kanbanCardBg= $isSoft ? 'rgba(255,255,255,1)' : 'rgba(255,255,255,0.03)';
$kanbanCardBd= $isSoft ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.05)';

$pct    = $progress['percent'] ?? 0;
$done   = $progress['completed'] ?? 0;
$total  = $progress['total'] ?? 0;
$r = 28; $circ = round(2 * M_PI * $r, 2);
$dashOff = round($circ * (1 - $pct / 100), 2);
$endTs   = $work->planned_end_date ? strtotime($work->planned_end_date) : null;
$daysLeft = $endTs ? floor(($endTs - time()) / 86400) : null;
$overdue  = $endTs && $endTs < time() && $work->status !== 'completed';
?>

<!-- Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-4">
        <a href="<?= site_url('works') ?>" class="w-10 h-10 flex items-center justify-center rounded-xl <?= $btnAction ?> transition-all">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold <?= $textTitle ?> flex items-center gap-3">
                <?= htmlspecialchars($work->title, ENT_QUOTES) ?>
                <span class="text-xs px-2 py-0.5 rounded-lg border bg-<?= $work->status === 'completed' ? 'blue' : ($work->status === 'ongoing' ? 'emerald' : 'gray') ?>-<?= $isSoft ? '100' : '500/20' ?> text-<?= $work->status === 'completed' ? 'blue' : ($work->status === 'ongoing' ? 'emerald' : 'gray') ?>-<?= $isSoft ? '700' : '300' ?> border-<?= $work->status === 'completed' ? 'blue' : ($work->status === 'ongoing' ? 'emerald' : 'gray') ?>-<?= $isSoft ? '300' : '500/50' ?>">
                    <?= ['pending'=>'Bekliyor','ongoing'=>'Devam','completed'=>'Tamam','cancelled'=>'İptal'][$work->status] ?? $work->status ?>
                </span>
            </h2>
        </div>
    </div>
    <div class="flex items-center gap-4 <?= $bgPanel ?> p-3 rounded-2xl border <?= $isSoft ? 'border-gray-200' : 'border-white/10 backdrop-blur-md' ?>">
        <div class="relative w-12 h-12 shrink-0">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 64 64">
                <circle cx="32" cy="32" r="<?= $r ?>" fill="none" stroke="<?= $isSoft ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)' ?>" stroke-width="4"/>
                <circle cx="32" cy="32" r="<?= $r ?>" fill="none"
                    stroke="#10b981"
                    stroke-width="4"
                    stroke-dasharray="<?= $circ ?>"
                    stroke-dashoffset="<?= $dashOff ?>"
                    stroke-linecap="round"
                    class="ring-progress transition-all duration-1000 ease-out"/>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center text-xs font-bold <?= $isSoft ? 'text-emerald-600' : 'text-emerald-400' ?>">
                <span id="ring-pct-text"><?= $pct ?>%</span>
            </div>
        </div>
        <div>
            <div class="text-sm font-bold <?= $textTitle ?>"><span class="proj-bar-label"><?= $done ?>/<?= $total ?> görev</span></div>
            <?php if ($daysLeft !== null): ?>
            <div class="text-xs font-semibold <?= $overdue ? ($isSoft ? 'text-red-600' : 'text-red-400') : ($daysLeft<=3 ? ($isSoft ? 'text-orange-600' : 'text-orange-400') : $textMuted) ?>">
                <?= $overdue ? abs($daysLeft).' gün gecikti' : ($daysLeft==0?'Bugün!':$daysLeft.' gün kaldı') ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DUAL PANEL LAYOUT -->
<div class="flex flex-col xl:flex-row gap-6 h-[calc(100vh-180px)] min-h-[600px]">

    <!-- LEFT: List View -->
    <div class="w-full xl:w-[400px] flex flex-col <?= $bgPanel ?> border rounded-2xl p-4">
        <div class="flex items-center justify-between mb-4 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> pb-3">
            <h3 class="text-lg font-bold <?= $textTitle ?> flex items-center gap-2">
                <i class="fas fa-list text-cyan-500"></i> Görev Listesi
            </h3>
            <button onclick="openModal('modalAddTask')" class="px-3 py-1.5 <?= $isSoft ? 'bg-cyan-50 text-cyan-700 border-cyan-200 hover:bg-cyan-100' : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/50 hover:bg-cyan-500/40 shadow-[0_0_10px_rgba(6,182,212,0.3)]' ?> text-sm border rounded-lg transition-all">
                + Görev
            </button>
        </div>

        <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar flex flex-col gap-2" id="taskList">
        <?php if (empty($tasks)): ?>
            <p class="<?= $textMuted ?> italic p-4 text-center">Henüz görev eklenmemiş.</p>
        <?php else: ?>
            <?php foreach ($tasks as $t): ?>
            <?php $tdOverdue = $t->due_date && strtotime($t->due_date) < time() && !$t->is_completed; ?>
            <div class="group flex items-center gap-3 p-3 <?= $bgCard ?> border <?= $tdOverdue ? ($isSoft ? 'border-red-300 bg-red-50' : 'border-red-500/40 shadow-[0_0_10px_rgba(239,68,68,0.1)]') : '' ?> rounded-xl transition-all <?= $t->is_completed ? 'opacity-50' : '' ?>" data-id="<?= $t->id ?>">
                
                <form method="post" action="<?= site_url("works/toggle_task/{$t->id}") ?>" class="shrink-0">
                    <input type="hidden" name="work_id" value="<?= $work->id ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <button type="submit" class="text-xl transition-colors <?= $t->is_completed ? 'text-emerald-500' : ($isSoft ? 'text-gray-300 hover:text-cyan-500' : 'text-white/30 hover:text-cyan-400') ?>">
                        <i class="<?= $t->is_completed ? 'fas fa-check-circle' : 'far fa-circle' ?>"></i>
                    </button>
                </form>

                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium <?= $textTitle ?> truncate <?= $t->is_completed ? 'line-through opacity-60' : '' ?>">
                        <?= htmlspecialchars($t->title, ENT_QUOTES) ?>
                    </div>
                    <?php if ($t->due_date): ?>
                    <div class="text-[10px] mt-1 flex items-center gap-1 font-semibold <?= $tdOverdue ? ($isSoft ? 'text-red-600' : 'text-red-400') : $textMuted ?>">
                        <i class="fas fa-calendar-check"></i> <?= date('d.m.Y', strtotime($t->due_date)) ?>
                    </div>
                    <?php endif; ?>
                </div>

                <form method="post" action="<?= site_url("works/delete_task/{$t->id}") ?>" onsubmit="return confirm('Bu görevi silmek istediğinizden emin misiniz?')" class="shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                    <input type="hidden" name="work_id" value="<?= $work->id ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <button type="submit" class="w-7 h-7 flex items-center justify-center rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500/30 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
    </div>

    <!-- RIGHT: Kanban Board -->
    <div class="flex-1 flex flex-col <?= $bgPanel ?> border rounded-2xl p-4 overflow-hidden">
        <div class="flex items-center justify-between mb-4 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> pb-3">
            <h3 class="text-lg font-bold <?= $textTitle ?> flex items-center gap-2">
                <i class="fas fa-columns text-purple-500"></i> Kanban Tablosu
            </h3>
            <span class="text-xs <?= $textMuted ?> italic">Sürükle & bırak ile ilerletin</span>
        </div>

        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4 overflow-hidden">

            <!-- YAPILACAK -->
            <div class="flex flex-col <?= $bgCol ?> border rounded-xl overflow-hidden kanban-col transition-colors" id="col-todo" data-status="0" ondragover="event.preventDefault()" ondrop="window.onDrop(event,'todo')">
                <div class="flex items-center gap-2 p-3 <?= $bgHeader ?> border-b text-gray-500 text-xs font-bold uppercase tracking-wider sticky top-0 z-10">
                    <span class="w-2 h-2 rounded-full bg-gray-400"></span> Yapılacak
                    <span class="ml-auto <?= $isSoft ? 'bg-gray-100 border border-gray-200 text-gray-600' : 'bg-black/50 text-gray-400' ?> px-2 py-0.5 rounded-lg" id="cnt-todo">0</span>
                </div>
                <div class="flex-1 overflow-y-auto p-3 flex flex-col gap-3 custom-scrollbar" id="cards-todo"></div>
            </div>

            <!-- DEVAM EDİYOR -->
            <div class="flex flex-col <?= $bgCol ?> border rounded-xl overflow-hidden kanban-col transition-colors" id="col-doing" data-status="inprogress" ondragover="event.preventDefault()" ondrop="window.onDrop(event,'doing')">
                <div class="flex items-center gap-2 p-3 <?= $bgHeader ?> border-b text-orange-500 text-xs font-bold uppercase tracking-wider sticky top-0 z-10 <?= $isSoft ? 'shadow-sm' : 'shadow-[0_4px_20px_rgba(249,115,22,0.05)]' ?>">
                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Devam Ediyor
                    <span class="ml-auto <?= $isSoft ? 'bg-orange-50 border border-orange-200 text-orange-600' : 'bg-black/50 text-orange-500' ?> px-2 py-0.5 rounded-lg" id="cnt-doing">0</span>
                </div>
                <div class="flex-1 overflow-y-auto p-3 flex flex-col gap-3 custom-scrollbar" id="cards-doing"></div>
            </div>

            <!-- TAMAMLANDI -->
            <div class="flex flex-col <?= $bgCol ?> border rounded-xl overflow-hidden kanban-col transition-colors" id="col-done" data-status="1" ondragover="event.preventDefault()" ondrop="window.onDrop(event,'done')">
                <div class="flex items-center gap-2 p-3 <?= $bgHeader ?> border-b text-emerald-500 text-xs font-bold uppercase tracking-wider sticky top-0 z-10 <?= $isSoft ? 'shadow-sm' : 'shadow-[0_4px_20px_rgba(16,185,129,0.05)]' ?>">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tamamlandı
                    <span class="ml-auto <?= $isSoft ? 'bg-emerald-50 border border-emerald-200 text-emerald-600' : 'bg-black/50 text-emerald-500' ?> px-2 py-0.5 rounded-lg" id="cnt-done">0</span>
                </div>
                <div class="flex-1 overflow-y-auto p-3 flex flex-col gap-3 custom-scrollbar" id="cards-done"></div>
            </div>

        </div>
    </div>
</div>

<!-- Modal: Görev Ekle -->
<div id="modalAddTask" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-sm shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 to-purple-500"></div>
        
        <div class="p-5 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-between items-center">
            <h3 class="text-lg font-bold <?= $textTitle ?>">Yeni Görev</h3>
            <button onclick="closeModal('modalAddTask')" class="<?= $textMuted ?> hover:<?= $textTitle ?> transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="post" action="<?= site_url("works/add_task/{$work->id}") ?>" class="p-5">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            
            <div class="mb-4">
                <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Başlık *</label>
                <input type="text" name="title" required autofocus placeholder="Görev açıklaması..." class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
            </div>
            
            <div class="mb-6">
                <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Son Teslim Tarihi</label>
                <input type="date" name="due_date" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('modalAddTask')" class="px-4 py-2 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors text-sm">İptal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'text-black hover:shadow-[0_0_15px_rgba(6,182,212,0.4)]' : '' ?> transition-all text-sm">Ekle</button>
            </div>
        </form>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(150,150,150,0.3); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(150,150,150,0.5); }

.kanban-col.drag-over { border-color: rgba(34, 211, 238, 0.5); background-color: rgba(34, 211, 238, 0.05); }

.kanban-card {
    background: <?= $kanbanCardBg ?>;
    border: 1px solid <?= $kanbanCardBd ?>;
    border-radius: 12px;
    padding: 12px;
    cursor: grab;
    transition: all 0.2s;
    user-select: none;
    <?= $isSoft ? 'box-shadow: 0 1px 3px rgba(0,0,0,0.05);' : '' ?>
}
.kanban-card:hover { border-color: rgba(34,211,238,0.5); transform: translateY(-2px); background: <?= $bgCardHover ?>; <?= $isSoft ? 'box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);' : '' ?> }
.kanban-card.dragging { opacity: 0.5; transform: rotate(2deg) scale(0.95); cursor: grabbing; border-color: rgba(34,211,238,1); }
</style>

<script>
// Modal Logic
function openModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('hidden');
        el.classList.add('flex');
        void el.offsetWidth;
        el.classList.remove('opacity-0');
        el.querySelector('.transform').classList.remove('scale-95');
    }
}
function closeModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.add('opacity-0');
        el.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => {
            el.classList.remove('flex');
            el.classList.add('hidden');
        }, 300);
    }
}

// ─── Task data from PHP ───
const WORK_ID  = <?= $work->id ?>;
const BASE_URL = '<?= base_url() ?>';
const CSRF_NAME  = '<?= $this->security->get_csrf_token_name() ?>';
const CSRF_TOKEN = '<?= $this->security->get_csrf_hash() ?>';
const LS_KEY = 'kanban_doing_<?= $work->id ?>';
const isSoft = <?= $isSoft ? 'true' : 'false' ?>;

const tasks = <?= json_encode(array_map(function($t) {
    return [
        'id'           => (int)$t->id,
        'title'        => $t->title,
        'is_completed' => (int)$t->is_completed,
        'kanban_status'=> $t->kanban_status ?? 'todo',
        'due_date'     => $t->due_date ?? null,
    ];
}, $tasks)) ?>;

let dragging = null;

function buildKanban() {
    ['todo','doing','done'].forEach(col => {
        document.getElementById('cards-' + col).innerHTML = '';
    });

    tasks.forEach(t => {
        appendCard(t, t.kanban_status);
    });
    updateCounts();
}

function appendCard(t, col) {
    const today = new Date().toISOString().split('T')[0];
    const overdue = t.due_date && t.due_date < today && !t.is_completed;
    
    const card = document.createElement('div');
    card.className = 'kanban-card';
    card.draggable = true;
    card.dataset.id  = t.id;
    card.dataset.col = col;
    
    let dueHtml = '';
    if(t.due_date) {
        dueHtml = `<div class="text-[10px] mt-2 flex items-center gap-1 font-semibold ${overdue ? (isSoft ? 'text-red-600' : 'text-red-400') : (isSoft ? 'text-slate-500' : 'text-white/40')}">
            <i class="fas fa-calendar-check"></i> ${formatDate(t.due_date)}
        </div>`;
    }

    card.innerHTML = `
        <span class="text-sm font-medium ${isSoft ? 'text-slate-800' : 'text-white/90'} leading-tight block">${escHtml(t.title)}</span>
        ${dueHtml}
    `;
    
    card.addEventListener('dragstart', onDragStart);
    card.addEventListener('dragend',   onDragEnd);
    document.getElementById('cards-' + col).appendChild(card);
}

function updateCounts() {
    ['todo','doing','done'].forEach(col => {
        document.getElementById('cnt-' + col).textContent = document.getElementById('cards-' + col).children.length;
    });
}

// ─── Drag & Drop ───
function onDragStart(e) {
    dragging = e.currentTarget;
    dragging.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', dragging.dataset.id);
}
function onDragEnd(e) {
    if (dragging) dragging.classList.remove('dragging');
    document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('drag-over'));
    dragging = null;
}

window.onDrop = function(e, targetCol) {
    e.preventDefault();
    document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('drag-over'));
    if (!dragging) return;

    const taskId   = parseInt(dragging.dataset.id);
    const fromCol  = dragging.dataset.col;
    if (fromCol === targetCol) return;

    dragging.style.transition = 'all .2s';
    dragging.style.opacity    = '0';
    dragging.style.transform  = 'scale(.9)';

    setTimeout(() => {
        const task = tasks.find(t => t.id === taskId);
        if (!task) return;

        task.kanban_status = targetCol;
        if (targetCol === 'done') {
            task.is_completed = 1;
        } else {
            task.is_completed = 0;
        }
        
        ajaxSetStatus(taskId, task.is_completed, task.kanban_status);
        buildKanban();
    }, 180);
}

document.querySelectorAll('.kanban-col').forEach(col => {
    col.addEventListener('dragover', () => col.classList.add('drag-over'));
    col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
});

function ajaxSetStatus(taskId, isCompleted, kanbanStatus) {
    fetch(BASE_URL + 'works/ajax_task_status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `${encodeURIComponent(CSRF_NAME)}=${encodeURIComponent(CSRF_TOKEN)}&task_id=${taskId}&is_completed=${isCompleted}&work_id=${WORK_ID}&kanban_status=${kanbanStatus}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok && data.progress) {
            updateProgressRing(data.progress.percent, data.progress.completed, data.progress.total);
            // Optional: visual reload
            // window.location.reload(); 
        }
    });
}

function updateProgressRing(pct, done, total) {
    const r = 28;
    const circ = 2 * Math.PI * r;
    const offset = circ * (1 - pct / 100);
    const circle = document.querySelector('.ring-progress');
    if (circle) circle.style.strokeDashoffset = offset;
    const text = document.getElementById('ring-pct-text');
    if (text) text.textContent = pct + '%';
    document.querySelectorAll('.proj-bar-label').forEach(el => {
        el.textContent = done + '/' + total + ' görev';
    });
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function formatDate(d) {
    const [y,m,day] = d.split('-');
    return `${day}.${m}.${y}`;
}

buildKanban();
</script>
