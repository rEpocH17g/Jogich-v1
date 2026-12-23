<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
$isSoft = ($theme ?? '') === 'soft';

// Theme variables
$bgCard      = $isSoft ? 'bg-white/80 shadow-xl border-gray-200 hover:shadow-2xl' : 'bg-black/40 border-white/10 backdrop-blur-xl hover:shadow-[0_0_20px_rgba(0,0,0,0.5)]';
$textTitle   = $isSoft ? 'text-slate-800' : 'text-white';
$textMuted   = $isSoft ? 'text-slate-500' : 'text-white/60';
$textMuted2  = $isSoft ? 'text-slate-400' : 'text-white/30';
$bgFilter    = $isSoft ? 'bg-white border-gray-200 text-slate-700' : 'bg-black/40 border-white/20 text-white';
$bgFilterOpt = $isSoft ? 'bg-white' : 'bg-black/40';
$bgModal     = $isSoft ? 'bg-white' : 'bg-gray-900';
$bgInput     = $isSoft ? 'bg-gray-50 border-gray-200 text-slate-800' : 'bg-black/50 border-white/10 text-white';
$btnAction   = $isSoft ? 'bg-gray-100 text-slate-500 hover:bg-gray-200' : 'bg-white/5 text-white/70 hover:bg-white/10';
$emptyBg     = $isSoft ? 'bg-white/50 border-gray-200 text-slate-500' : 'bg-white/5 border-white/10 text-white/50';
?>

<!-- Header -->
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold <?= $isSoft ? 'text-slate-800' : 'text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400' ?>">
        <i class="fas fa-project-diagram mr-2"></i>Projeler & İlerleme
    </h2>
    <button onclick="openModal('modalNewWork')" class="px-6 py-2 bg-emerald-500/20 text-emerald-600 dark:text-emerald-300 border border-emerald-500/50 rounded-xl hover:bg-emerald-500/40 hover:scale-105 transition-all <?= $isSoft ? 'shadow-sm' : 'shadow-[0_0_15px_rgba(16,185,129,0.3)]' ?>">
        + Yeni Proje
    </button>
</div>

<!-- Deadlines Section -->
<?php if (!empty($deadlines)): ?>
<div class="mb-8 p-6 <?= $isSoft ? 'bg-red-50 border-red-200' : 'bg-red-900/10 border-red-500/30 backdrop-blur-xl' ?> border rounded-2xl relative overflow-hidden">
    <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/20 rounded-full blur-3xl"></div>
    <h3 class="text-xl font-bold <?= $isSoft ? 'text-red-600' : 'text-red-400' ?> mb-4 flex items-center">
        <i class="fas fa-exclamation-triangle mr-2 animate-pulse"></i> Yaklaşan Deadline'lar
    </h3>
    <div class="flex flex-wrap gap-4 relative z-10">
        <?php foreach ($deadlines as $dl): ?>
        <?php
            $dEnd  = strtotime($dl->planned_end_date);
            $dDays = floor(($dEnd - time()) / 86400);
            $urgent = $dDays <= 2;
        ?>
        <div class="flex items-center justify-between px-5 py-3 <?= $urgent ? ($isSoft ? 'bg-red-100 border-red-300' : 'bg-red-500/20 border-red-500/50') : ($isSoft ? 'bg-orange-100 border-orange-300' : 'bg-orange-500/20 border-orange-500/50') ?> border rounded-xl <?= $isSoft ? 'shadow-sm' : 'shadow-[0_0_10px_rgba(239,68,68,0.2)]' ?>">
            <span class="font-semibold <?= $isSoft ? 'text-slate-800' : 'text-white' ?> mr-4"><?= htmlspecialchars($dl->title, ENT_QUOTES) ?></span>
            <span class="text-sm font-mono font-bold <?= $urgent ? ($isSoft ? 'text-red-600' : 'text-red-400') : ($isSoft ? 'text-orange-600' : 'text-orange-400') ?>">
                <?= $dDays < 0 ? abs($dDays).' gün geçti!' : ($dDays == 0 ? 'Bugün!' : $dDays.' gün kaldı') ?>
            </span>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="mb-8 flex items-center justify-between p-4 <?= $isSoft ? 'bg-white shadow-sm border-gray-200' : 'bg-white/5 border-white/10 backdrop-blur-md' ?> border rounded-2xl">
    <form method="get" class="flex gap-4 w-full">
        <select name="status" onchange="this.form.submit()" class="<?= $bgFilter ?> rounded-xl px-4 py-2 outline-none focus:border-cyan-500 transition-colors">
            <option value="" class="<?= $bgFilterOpt ?>">Tüm Durumlar</option>
            <option value="pending"   class="<?= $bgFilterOpt ?>" <?= ($filters['status']??'')==='pending'  ?'selected':'' ?>>Bekliyor</option>
            <option value="ongoing"   class="<?= $bgFilterOpt ?>" <?= ($filters['status']??'')==='ongoing'  ?'selected':'' ?>>Devam Ediyor</option>
            <option value="completed" class="<?= $bgFilterOpt ?>" <?= ($filters['status']??'')==='completed'?'selected':'' ?>>Tamamlandı</option>
            <option value="cancelled" class="<?= $bgFilterOpt ?>" <?= ($filters['status']??'')==='cancelled'?'selected':'' ?>>İptal</option>
        </select>
        <a href="<?= site_url('works') ?>" class="px-4 py-2 <?= $textMuted ?> hover:<?= $textTitle ?> transition-colors flex items-center">Temizle</a>
    </form>
</div>

<!-- Project Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
    <?php if (empty($works)): ?>
        <div class="col-span-full p-8 text-center rounded-2xl border <?= $emptyBg ?>">
            Hiç proje bulunamadı. Yeni bir tane oluşturarak başlayın!
        </div>
    <?php else: ?>
        <?php foreach ($works as $w): ?>
        <?php
            $pct     = $w->task_percent ?? 0;
            $today   = time();
            $endTs   = $w->planned_end_date ? strtotime($w->planned_end_date) : null;
            $daysLeft = $endTs ? floor(($endTs - $today) / 86400) : null;
            $overdue = $endTs && $endTs < $today && $w->status !== 'completed';

            // Ring progress setup
            $r = 36; $circ = round(2 * M_PI * $r, 2);
            $dashOff = round($circ * (1 - $pct / 100), 2);

            // Ring / UI colors
            $accent = 'emerald'; 
            $hexColor = '#10b981';
            if ($w->status === 'completed') {
                $accent = 'blue';
                $hexColor = '#3b82f6';
            } elseif ($overdue) {
                $accent = 'red';
                $hexColor = '#ef4444';
            } elseif ($daysLeft !== null && $daysLeft <= 7) {
                $accent = 'orange';
                $hexColor = '#f97316';
            }

            $statusLabels = [
                'pending'   => ['label' => 'Bekliyor', 'color' => $isSoft ? 'bg-gray-100 text-gray-600 border-gray-300' : 'bg-gray-500/20 text-gray-300 border-gray-500/50'],
                'ongoing'   => ['label' => 'Devam', 'color' => $isSoft ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/50'],
                'completed' => ['label' => 'Tamam', 'color' => $isSoft ? 'bg-blue-100 text-blue-700 border-blue-300' : 'bg-blue-500/20 text-blue-300 border-blue-500/50'],
                'cancelled' => ['label' => 'İptal', 'color' => $isSoft ? 'bg-red-100 text-red-700 border-red-300' : 'bg-red-500/20 text-red-300 border-red-500/50']
            ];
            $statusObj = $statusLabels[$w->status] ?? $statusLabels['pending'];
        ?>
        
        <div class="group border rounded-2xl p-6 relative overflow-hidden hover:border-<?= $accent ?>-500/50 transition-all duration-300 <?= $bgCard ?>">
            <!-- Glow Effect -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-<?= $accent ?>-500/10 rounded-full blur-3xl group-hover:bg-<?= $accent ?>-500/20 transition-all"></div>
            
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div class="flex-1 pr-4">
                    <h3 class="text-xl font-bold mb-1 <?= $textTitle ?>"><?= htmlspecialchars($w->title, ENT_QUOTES) ?></h3>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-2 py-0.5 text-xs rounded-lg border <?= $statusObj['color'] ?> shadow-sm">
                            <?= $statusObj['label'] ?>
                        </span>
                        <?php if ($w->cost > 0): ?>
                        <span class="px-2 py-0.5 text-xs rounded-lg border <?= $isSoft ? 'bg-cyan-50 border-cyan-200 text-cyan-700' : 'bg-cyan-500/10 border-cyan-500/30 text-cyan-400' ?>">
                            <?= number_format($w->cost, 2) ?> <?= $w->currency ?>
                        </span>
                        <?php endif; ?>
                        <?php if (isset($w->is_shared) && $w->is_shared): ?>
                        <span class="px-2 py-0.5 text-xs rounded-lg border <?= $isSoft ? 'bg-purple-50 border-purple-200 text-purple-700' : 'bg-purple-500/20 border-purple-500/50 text-purple-400' ?> shadow-sm" title="Ortak Proje">
                            <i class="fas fa-users"></i> Ortak
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if ($w->description): ?>
                        <p class="text-sm line-clamp-2 <?= $textMuted ?>"><?= htmlspecialchars($w->description, ENT_QUOTES) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Circular Progress -->
                <div class="relative w-20 h-20 shrink-0">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 90 90">
                        <circle cx="45" cy="45" r="<?= $r ?>" fill="none" stroke="<?= $isSoft ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)' ?>" stroke-width="6"/>
                        <circle cx="45" cy="45" r="<?= $r ?>" fill="none"
                            stroke="<?= $hexColor ?>"
                            stroke-width="6"
                            stroke-dasharray="<?= $circ ?>"
                            stroke-dashoffset="<?= $dashOff ?>"
                            stroke-linecap="round"
                            class="transition-all duration-1000 ease-out"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-sm font-bold <?= $textTitle ?>" <?= !$isSoft ? 'style="text-shadow: 0 0 10px '.$hexColor.'"' : '' ?>><?= $pct ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Task Bar -->
            <div class="mb-4">
                <div class="flex justify-between text-xs mb-1">
                    <span class="<?= $textMuted ?>">Görevler</span>
                    <span class="<?= $textTitle ?> font-mono"><?= $w->task_done ?> / <?= $w->task_total ?></span>
                </div>
                <div class="h-1.5 w-full <?= $isSoft ? 'bg-gray-200' : 'bg-white/5' ?> rounded-full overflow-hidden">
                    <div class="h-full bg-<?= $accent ?>-500 rounded-full" style="width: <?= $pct ?>%; <?= !$isSoft ? 'box-shadow: 0 0 10px '.$hexColor : '' ?>"></div>
                </div>
            </div>

            <!-- Deadline & Actions -->
            <div class="flex items-end justify-between mt-6">
                <div class="text-xs">
                    <?php if ($daysLeft !== null): ?>
                        <div class="flex items-center gap-1.5 <?= $overdue ? ($isSoft ? 'text-red-600 font-bold' : 'text-red-400 font-bold') : $textMuted ?>">
                            <i class="far fa-calendar-alt"></i>
                            <span>
                                <?php if ($overdue): ?>
                                    <?= abs($daysLeft) ?> gün gecikti
                                <?php elseif ($daysLeft == 0): ?>
                                    Bugün Teslim!
                                <?php else: ?>
                                    <?= $daysLeft ?> gün kaldı
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <span class="<?= $textMuted2 ?> italic">Deadline yok</span>
                    <?php endif; ?>
                </div>

                <div class="flex gap-2 relative z-10">
                    <a href="<?= site_url("works/tasks/{$w->id}") ?>" class="w-8 h-8 flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-emerald-500/20 hover:text-emerald-500 <?= !$isSoft ? 'hover:shadow-[0_0_10px_rgba(16,185,129,0.3)]' : '' ?> transition-all">
                        <i class="fas fa-tasks"></i>
                    </a>
                    <button onclick="openEditWork(
                        <?= $w->id ?>,
                        '<?= htmlspecialchars(addslashes($w->title), ENT_QUOTES) ?>',
                        '<?= htmlspecialchars(addslashes($w->type ?? ''), ENT_QUOTES) ?>',
                        '<?= htmlspecialchars(addslashes($w->status), ENT_QUOTES) ?>',
                        '<?= $w->planned_end_date ?? '' ?>',
                        '<?= $w->start_date ?? '' ?>',
                        '<?= htmlspecialchars(addslashes($w->description ?? ''), ENT_QUOTES) ?>',
                        '<?= $w->cost ?? 0 ?>',
                        '<?= htmlspecialchars(addslashes($w->currency ?? 'TRY'), ENT_QUOTES) ?>',
                        '<?= $w->exchange_rate_at_time ?? 1 ?>',
                        <?= $w->is_shared ?? 0 ?>
                    )" class="w-8 h-8 flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-blue-500/20 hover:text-blue-500 transition-all">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="confirmDelete('<?= site_url("works/delete/{$w->id}") ?>')" class="w-8 h-8 flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-red-500/20 hover:text-red-500 transition-all">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>

        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal: Yeni / Düzenle Proje -->
<div id="modalNewWork" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-2xl shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
        <?php if(!$isSoft): ?>
        <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>
        <?php endif; ?>
        
        <div class="p-6 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-between items-center">
            <h3 id="modalWorkTitle" class="text-xl font-bold <?= $textTitle ?>">Yeni Proje</h3>
            <button onclick="closeModal('modalNewWork')" class="<?= $textMuted ?> hover:<?= $textTitle ?> transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form method="post" id="formWork" action="<?= site_url('works/create') ?>" class="p-6">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <input type="hidden" name="exchange_rate_at_time" id="wRate" value="1">
            
            <div class="mb-4">
                <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Proje Adı *</label>
                <input type="text" name="title" id="wTitle" required class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tür</label>
                    <select name="type" id="wType" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="github">GitHub</option>
                        <option value="website">Website</option>
                        <option value="freelance">Freelance</option>
                        <option value="other">Diğer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Durum</label>
                    <select name="status" id="wStatus" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="pending">Bekliyor</option>
                        <option value="ongoing" selected>Devam Ediyor</option>
                        <option value="completed">Tamamlandı</option>
                        <option value="cancelled">İptal</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Maliyet / Bütçe</label>
                    <input type="number" step="0.01" name="cost" id="wCost" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Para Birimi</label>
                    <select name="currency" id="wCurrency" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors appearance-none">
                        <option value="TRY">TRY</option>
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Başlangıç Tarihi</label>
                    <input type="date" name="start_date" id="wStart" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Planlanan Bitiş (Deadline)</label>
                    <input type="date" name="planned_end_date" id="wDeadline" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Açıklama</label>
                <textarea name="description" id="wDesc" rows="3" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors"></textarea>
            </div>

            <div class="mb-6 flex items-center gap-3 p-4 <?= $bgInput ?> rounded-xl border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?>">
                <input type="checkbox" name="is_shared" id="wShared" class="w-5 h-5 accent-emerald-500 cursor-pointer">
                <div>
                    <label for="wShared" class="block text-sm font-bold <?= $textTitle ?> cursor-pointer">Ortak Proje (Paylaşımlı)</label>
                    <p class="text-xs <?= $textMuted ?> mt-0.5">İşaretlerseniz sistemdeki diğer kullanıcılar da bu projeyi görebilir ve görev ekleyebilir.</p>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('modalNewWork')" class="px-5 py-2.5 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors">İptal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white font-bold hover:bg-emerald-600 <?= !$isSoft ? 'text-black hover:shadow-[0_0_15px_rgba(16,185,129,0.4)]' : '' ?> transition-all">Projeyi Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('hidden');
        el.classList.add('flex');
        // trigger reflow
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
            // reset form if needed
            if(id === 'modalNewWork') {
                document.getElementById('formWork').reset();
                document.getElementById('formWork').action = '<?= site_url("works/create") ?>';
                document.getElementById('modalWorkTitle').textContent = 'Yeni Proje';
                document.getElementById('wShared').checked = false;
            }
        }, 300);
    }
}

function openEditWork(id, title, type, status, planned_end, start, desc, cost, currency, rate, is_shared) {
    document.getElementById('modalWorkTitle').textContent = 'Proje Düzenle';
    document.getElementById('formWork').action = '<?= site_url("works/edit/") ?>' + id;
    
    document.getElementById('wTitle').value = title;
    document.getElementById('wType').value = type;
    document.getElementById('wStatus').value = status;
    document.getElementById('wDeadline').value = planned_end;
    document.getElementById('wStart').value = start;
    document.getElementById('wDesc').value = desc;
    document.getElementById('wCost').value = cost;
    document.getElementById('wCurrency').value = currency;
    document.getElementById('wRate').value = rate;
    document.getElementById('wShared').checked = (is_shared == 1);
    
    openModal('modalNewWork');
}

function confirmDelete(url) {
    if(confirm('Bu projeyi silmek istediğinizden emin misiniz?')) {
        window.location.href = url;
    }
}
</script>
