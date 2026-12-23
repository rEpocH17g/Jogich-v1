<?php defined('BASEPATH') OR exit('No direct script access allowed');
$isSoft = ($theme ?? '') === 'soft';

// Theme variables
$bgPanel     = $isSoft ? 'bg-white/80 shadow-lg border-gray-200' : 'bg-black/40 border-white/10 backdrop-blur-xl';
$bgCard      = $isSoft ? 'bg-white shadow-sm border-gray-200 hover:border-cyan-300' : 'bg-white/5 border-white/5 hover:border-cyan-500/30';
$textTitle   = $isSoft ? 'text-slate-800' : 'text-white';
$textMuted   = $isSoft ? 'text-slate-500' : 'text-white/40';
$bgModal     = $isSoft ? 'bg-white' : 'bg-gray-900';
$bgInput     = $isSoft ? 'bg-gray-50 border-gray-200 text-slate-800' : 'bg-black/50 border-white/10 text-white';
$btnAction   = $isSoft ? 'bg-white border-gray-200 text-slate-500 hover:bg-gray-50' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10';
?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <h2 class="text-2xl font-bold <?= $textTitle ?> flex items-center gap-3">
        <i class="fas fa-handshake text-cyan-500"></i> Borç & Alacak
    </h2>
    <div class="flex gap-2">
        <a href="<?= site_url('debts/contacts') ?>" class="px-4 py-2 rounded-xl border <?= $btnAction ?> transition-all text-sm font-semibold">
            Kişiler / Firmalar
        </a>
        <button type="button" onclick="openDebtModal()" class="px-4 py-2 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(6,182,212,0.4)] text-black' : '' ?> transition-all text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Yeni Borç/Alacak
        </button>
    </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-500/10 rounded-full blur-3xl group-hover:bg-red-500/20 transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Aktif Borç</div>
        <div class="text-3xl font-black text-red-500"><?= number_format($totals->total_active_debt ?? 0, 2) ?> ₺</div>
    </div>
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Alacak</div>
        <div class="text-3xl font-black text-emerald-500"><?= number_format($totals->total_receivable ?? 0, 2) ?> ₺</div>
    </div>
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500/10 rounded-full blur-3xl group-hover:bg-orange-500/20 transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Bu Ay Ödenecek / Taksit</div>
        <div class="text-3xl font-black text-orange-500"><?= number_format($totals->this_month_debt ?? 0, 2) ?> ₺</div>
    </div>
</div>

<div class="rounded-2xl border <?= $bgPanel ?> overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b <?= $isSoft ? 'border-gray-200 bg-gray-50/50' : 'border-white/10 bg-white/5' ?>">
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Karşı Taraf</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tür</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold text-right">Anapara</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold text-right">Kalan</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold text-center">Faiz %</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Vade</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Durum</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y <?= $isSoft ? 'divide-gray-100' : 'divide-white/5' ?>">
            <?php if (empty($debts)): ?>
                <tr><td colspan="8" class="p-8 text-center <?= $textMuted ?> italic">Kayıt yok.</td></tr>
            <?php else: ?>
                <?php foreach ($debts as $d): ?>
                <?php
                    $overdue = $d->due_date && strtotime($d->due_date) < strtotime('today') && !$d->is_closed && $d->remaining_principal > 0;
                    $remind_soon = false;
                    if ($d->due_date && $d->reminder_days && !$d->is_closed && $d->remaining_principal > 0) {
                        $due_ts = strtotime($d->due_date);
                        $days_array = explode(',', $d->reminder_days);
                        foreach ($days_array as $rd) {
                            $remind_ts = strtotime("-$rd days", $due_ts);
                            if (time() >= $remind_ts && time() <= $due_ts) {
                                $remind_soon = true;
                                break;
                            }
                        }
                    }
                    
                    $rowBg = '';
                    if ($overdue) $rowBg = $isSoft ? 'bg-red-50/50 hover:bg-red-50' : 'bg-red-500/10 hover:bg-red-500/20';
                    else if ($remind_soon) $rowBg = $isSoft ? 'bg-orange-50/50 hover:bg-orange-50' : 'bg-orange-500/10 hover:bg-orange-500/20';
                    else $rowBg = $isSoft ? 'hover:bg-gray-50' : 'hover:bg-white/5';
                ?>
                <tr class="transition-colors <?= $rowBg ?>">
                    <td class="p-4 text-sm <?= $textTitle ?>">
                        <div class="font-bold"><?= htmlspecialchars($d->contact_name ?? ($d->related_user_email ?? 'Bilinmiyor'), ENT_QUOTES) ?></div>
                        <?php if(!empty($d->contact_type)): ?>
                            <div class="text-xs <?= $textMuted ?> mt-0.5"><?= $d->contact_type == 'company' ? 'Firma' : 'Kişi' ?></div>
                        <?php elseif(!empty($d->related_user_email)): ?>
                            <div class="text-xs <?= $textMuted ?> mt-0.5"><i class="fas fa-users"></i> Ortak Harcama</div>
                        <?php endif; ?>
                        <?php if(!empty($d->description)): ?>
                            <div class="text-xs <?= $textMuted ?> mt-0.5 max-w-[220px] truncate" title="<?= htmlspecialchars($d->description, ENT_QUOTES) ?>"><?= htmlspecialchars($d->description, ENT_QUOTES) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <?php if ($d->type == 'debt'): ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-red-500/20 text-red-400 border border-red-500/30' ?>">Borç (Vereceğim)</span>
                        <?php else: ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' ?>">Alacak (Alacağım)</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 whitespace-nowrap text-right">
                        <div class="text-sm font-bold <?= $textTitle ?>">
                            <?= number_format($d->principal, 2) ?> <?= $d->currency == 'XAU' ? 'Gram Altın' : ($d->currency == 'XAG' ? 'Gümüş' : $d->currency) ?>
                        </div>
                    </td>
                    <td class="p-4 whitespace-nowrap text-right">
                        <div class="text-sm font-bold <?= $d->remaining_principal > 0 ? ($d->type == 'debt' ? 'text-red-500' : 'text-emerald-500') : $textMuted ?>">
                            <?= number_format($d->remaining_principal, 2) ?> <?= $d->currency == 'XAU' ? 'Gram Altın' : ($d->currency == 'XAG' ? 'Gümüş' : $d->currency) ?>
                        </div>
                    </td>
                    <td class="p-4 text-center text-sm <?= $textTitle ?>">
                        <?= $d->interest_rate ?>%
                    </td>
                    <td class="p-4 text-sm <?= $textTitle ?>">
                        <?php if($d->due_date): ?>
                            <div class="flex items-center gap-2">
                                <i class="far fa-calendar-alt <?= $overdue ? 'text-red-500' : $textMuted ?>"></i>
                                <span class="<?= $overdue ? 'text-red-500 font-bold' : '' ?>"><?= date('d.m.Y', strtotime($d->due_date)) ?></span>
                            </div>
                        <?php else: ?>
                            <span class="<?= $textMuted ?>">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <?php if ($d->is_closed): ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-gray-100 text-gray-700 border border-gray-200' : 'bg-white/10 text-gray-300 border border-white/20' ?>">Kapalı</span>
                        <?php elseif ($overdue): ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-red-500/20 text-red-400 border border-red-500/30' ?>">Gecikmiş</span>
                        <?php elseif ($remind_soon): ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-orange-100 text-orange-700 border border-orange-200' : 'bg-orange-500/20 text-orange-400 border border-orange-500/30' ?>">Yaklaşıyor</span>
                        <?php else: ?>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase <?= $isSoft ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' ?>">Açık</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <?php if (!$d->is_closed && $d->remaining_principal > 0): ?>
                        <button type="button" title="Ödeme Ekle" onclick="openPaymentModal(<?= (int)$d->id ?>, <?= (float)$d->remaining_principal ?>, <?= htmlspecialchars(json_encode($d->currency ?? 'TRY'), ENT_QUOTES) ?>)" class="w-8 h-8 inline-flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-emerald-500/20 hover:text-emerald-500 transition-all mr-1">
                            <i class="fas fa-money-bill-wave"></i>
                        </button>
                        <?php endif; ?>
                        <button type="button" title="Düzenle" onclick="openEditDebt(
                            <?= (int)$d->id ?>,
                            <?= htmlspecialchars(json_encode($d->type), ENT_QUOTES) ?>,
                            <?= $d->contact_id ? (int)$d->contact_id : 'null' ?>,
                            <?= (float)$d->principal ?>,
                            <?= (float)$d->remaining_principal ?>,
                            <?= htmlspecialchars(json_encode($d->currency ?? 'TRY'), ENT_QUOTES) ?>,
                            <?= (float)($d->exchange_rate ?: 1) ?>,
                            <?= (float)($d->interest_rate ?? 0) ?>,
                            <?= (float)($d->monthly_installment ?? 0) ?>,
                            <?= htmlspecialchars(json_encode($d->due_date ?? ''), ENT_QUOTES) ?>,
                            <?= htmlspecialchars(json_encode($d->reminder_days ?? ''), ENT_QUOTES) ?>,
                            <?= htmlspecialchars(json_encode($d->taken_at ?? ''), ENT_QUOTES) ?>,
                            <?= (int)($d->is_closed ?? 0) ?>,
                            <?= htmlspecialchars(json_encode($d->description ?? ''), ENT_QUOTES) ?>,
                            <?= $d->category_id ? (int)$d->category_id : 'null' ?>,
                            <?= $d->cashbox_id ? (int)$d->cashbox_id : 'null' ?>
                        )" class="w-8 h-8 inline-flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-cyan-500/20 hover:text-cyan-500 transition-all mr-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="confirmDelete('<?= site_url("debts/delete/{$d->id}") ?>')" class="w-8 h-8 inline-flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-red-500/20 hover:text-red-500 transition-all">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Borç / Alacak Ekle/Düzenle -->
<div id="modalDebt" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-3xl shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden flex flex-col max-h-[90vh]">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
        
        <div class="p-6 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-between items-center shrink-0">
            <h3 id="modalDebtTitle" class="text-xl font-bold <?= $textTitle ?>">Yeni Borç / Alacak</h3>
            <button onclick="closeModal('modalDebt')" class="<?= $textMuted ?> hover:<?= $textTitle ?> transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
            <form method="post" id="formDebt" action="<?= site_url('debts/create') ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tür *</label>
                        <select name="type" id="debtType" required class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="debt">Borç (Ben borçluyum)</option>
                            <option value="receivable">Alacak (Bende alacak var)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kişi / Firma</label>
                        <div class="flex gap-2">
                            <select name="contact_id" id="debtContactId" class="flex-1 <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                                <option value="">— Seç —</option>
                                <?php if(!empty($contacts)): foreach ($contacts as $c): ?>
                                <option value="<?= $c->id ?>"><?= htmlspecialchars($c->name, ENT_QUOTES) ?> (<?= $c->type == 'company' ? 'Firma' : 'Kişi' ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                            <a href="<?= site_url('debts/contacts') ?>" class="w-12 flex shrink-0 items-center justify-center rounded-xl <?= $btnAction ?> transition-colors"><i class="fas fa-user-plus"></i></a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Döviz / Birim</label>
                        <select name="currency" id="debtCurrency" onchange="toggleForeignModal()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="TRY">TRY (Türk Lirası)</option>
                            <option value="USD">USD (Dolar)</option>
                            <option value="EUR">EUR (Euro)</option>
                            <option value="GBP">GBP (Sterlin)</option>
                            <option value="XAU">Gram Altın</option>
                            <option value="XAG">Gümüş</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Anapara / Miktar *</label>
                        <input type="number" step="0.001" min="0.001" name="principal" id="debtPrincipal" required oninput="calcForeignModal()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4" id="fxGroupModal" style="display:none">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kur / Birim Fiyat (₺)</label>
                        <input type="number" step="0.0001" name="exchange_rate" id="debtFxRate" value="1" oninput="calcForeignModal()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Toplam Karşılığı (₺)</label>
                        <input type="text" id="debtAmtTry" readonly class="w-full <?= $isSoft ? 'bg-gray-100 text-gray-500' : 'bg-black/20 text-white/50' ?> rounded-xl px-4 py-3 outline-none cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div id="debtRemainingGroup" style="display:none;">
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kalan Miktar</label>
                        <input type="number" step="0.001" name="remaining_principal" id="debtRemaining" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2" title="Boş bırakılırsa anaparanın tamamı geçerlidir">Aylık Taksit</label>
                        <input type="number" step="0.01" name="monthly_installment" id="debtInstallment" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Faiz Oranı (%)</label>
                        <input type="number" step="0.01" name="interest_rate" id="debtInterest" value="0" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Alınma Tarihi</label>
                        <input type="date" name="taken_at" id="debtTakenAt" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Son Ödeme Tarihi (Vade)</label>
                        <input type="date" name="due_date" id="debtDueDate" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                    </div>
                </div>

                <div class="mb-4 relative z-[99]">
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Vadeden Kaç Gün Önce Hatırlatılsın?</label>
                    <div id="reminderDropdownWrapper" class="relative">
                        <div id="reminderDropdownDisplay" onclick="toggleReminderDropdown()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 min-h-[48px] flex items-center flex-wrap gap-2 cursor-pointer outline-none focus:border-cyan-500 transition-colors border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?>">
                            <span class="<?= $textMuted ?>" id="reminderPlaceholder">Seçmek veya eklemek için tıklayın...</span>
                        </div>
                        <div id="reminderDropdownMenu" class="hidden absolute top-full left-0 right-0 mt-2 p-4 <?= $bgPanel ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-xl shadow-2xl z-[99999]">
                            <div id="reminderOptionsList" class="max-h-[150px] overflow-y-auto custom-scrollbar flex flex-col gap-3 mb-4">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" value="1" onchange="syncReminders()" class="w-4 h-4 accent-cyan-500">
                                    <span class="text-sm <?= $textTitle ?>">1 Gün</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" value="3" onchange="syncReminders()" class="w-4 h-4 accent-cyan-500">
                                    <span class="text-sm <?= $textTitle ?>">3 Gün</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" value="5" onchange="syncReminders()" class="w-4 h-4 accent-cyan-500">
                                    <span class="text-sm <?= $textTitle ?>">5 Gün</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" value="7" onchange="syncReminders()" class="w-4 h-4 accent-cyan-500">
                                    <span class="text-sm <?= $textTitle ?>">7 Gün</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" value="15" onchange="syncReminders()" class="w-4 h-4 accent-cyan-500">
                                    <span class="text-sm <?= $textTitle ?>">15 Gün</span>
                                </label>
                            </div>
                            <div class="flex gap-2 pt-4 border-t <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?>">
                                <input type="number" id="customReminderInput" placeholder="Özel gün (Örn: 10)" class="flex-1 <?= $bgInput ?> rounded-xl px-3 py-2 outline-none text-sm">
                                <button type="button" onclick="addCustomReminder()" class="px-4 py-2 rounded-xl bg-cyan-500/20 text-cyan-600 border border-cyan-500/30 hover:bg-cyan-500/30 text-sm font-bold transition-colors">Ekle</button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="reminder_days" id="hiddenReminderDays">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kategori (İsteğe Bağlı)</label>
                        <select name="category_id" id="debtCategory" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="">— Seç —</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id ?>"><?= htmlspecialchars($c->name, ENT_QUOTES) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kasa (İsteğe Bağlı)</label>
                        <select name="cashbox_id" id="debtCashbox" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="">— Seç —</option>
                            <?php foreach ($cashboxes as $b): ?>
                            <option value="<?= $b->id ?>"><?= htmlspecialchars($b->name, ENT_QUOTES) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div id="debtClosedGroup" class="mb-4" style="display:none;">
                    <label class="flex items-center gap-3 p-3 <?= $bgInput ?> rounded-xl border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> w-full cursor-pointer">
                        <input type="checkbox" name="is_closed" id="debtIsClosed" value="1" class="w-5 h-5 accent-emerald-500">
                        <span class="text-sm font-bold <?= $textTitle ?>">Kapalı / Ödendi</span>
                    </label>
                </div>

                <div class="mb-2">
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Açıklama / Not</label>
                    <textarea name="description" id="debtDesc" rows="2" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors"></textarea>
                </div>
            </form>
        </div>
        
        <div class="p-6 border-t <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-end gap-3 shrink-0">
            <button type="button" class="px-5 py-2.5 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors" onclick="closeModal('modalDebt')">İptal</button>
            <button type="submit" form="formDebt" class="px-5 py-2.5 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(6,182,212,0.4)] text-black' : '' ?> transition-all">Kaydet</button>
        </div>
    </div>
</div>

<!-- Modal: Ödeme Ekle -->
<div id="modalPayment" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-md shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
        <form method="post" id="formPayment" action="" class="p-6">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <h3 class="text-xl font-bold <?= $textTitle ?> mb-1">Ödeme / Tahsilat Ekle</h3>
            <p class="text-sm <?= $textMuted ?> mb-5">Kalan: <strong id="paymentRemainingLbl"></strong></p>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tutar *</label>
                    <input type="number" step="0.001" min="0.001" name="payment_amount" id="paymentAmount" required class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tarih</label>
                    <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Not</label>
                <input type="text" name="note" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-emerald-500 transition-colors">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" class="px-5 py-2.5 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors" onclick="closeModal('modalPayment')">İptal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white font-bold hover:bg-emerald-600 transition-all">Kaydet</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Silme Onayı -->
<div id="modalDeleteConfirm" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-sm shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden">
        <div class="p-6">
            <h3 class="text-lg font-bold text-red-500 mb-2">Silme Onayı</h3>
            <p id="deleteConfirmMsg" class="<?= $textTitle ?>">Bu kaydı silmek istediğinizden emin misiniz?</p>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" class="px-4 py-2 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors" onclick="closeModal('modalDeleteConfirm')">İptal</button>
                <a href="#" id="deleteConfirmBtn" class="px-4 py-2 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 transition-all">Sil</a>
            </div>
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(150,150,150,0.3); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(150,150,150,0.5); }
</style>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('hidden');
        el.classList.add('flex');
        void el.offsetWidth;
        el.classList.remove('opacity-0');
        el.querySelector('.transform').classList.remove('scale-95');
        document.body.style.overflow = 'hidden';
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
            document.body.style.overflow = '';
        }, 300);
    }
}

function openDebtModal() {
    document.getElementById('modalDebtTitle').textContent = 'Yeni Borç / Alacak';
    document.getElementById('formDebt').action = '<?= site_url("debts/create") ?>';
    document.getElementById('formDebt').reset();
    document.getElementById('debtRemainingGroup').style.display = 'none';
    document.getElementById('debtClosedGroup').style.display = 'none';
    
    document.querySelectorAll('#reminderOptionsList input[type="checkbox"]').forEach(cb => cb.checked = false);
    syncReminders();
    
    toggleForeignModal();
    openModal('modalDebt');
}

function openEditDebt(id, type, contactId, principal, remaining, currency, fxRate, interest, installment, dueDate, reminderDays, takenAt, isClosed, desc, catId, cashboxId) {
    document.getElementById('modalDebtTitle').textContent = 'Borç / Alacak Düzenle';
    document.getElementById('formDebt').action = '<?= site_url("debts/edit/") ?>' + id;
    document.getElementById('debtType').value = type;
    
    document.getElementById('debtContactId').value = contactId || '';
    document.getElementById('debtPrincipal').value = principal;
    document.getElementById('debtRemaining').value = remaining;
    document.getElementById('debtCurrency').value = currency;
    document.getElementById('debtFxRate').value = fxRate;
    document.getElementById('debtInterest').value = interest;
    document.getElementById('debtInstallment').value = installment;
    document.getElementById('debtDueDate').value = dueDate;
    document.getElementById('debtTakenAt').value = takenAt;
    document.getElementById('debtIsClosed').checked = (isClosed == 1);
    document.getElementById('debtDesc').value = desc;
    
    document.querySelectorAll('#reminderOptionsList input[type="checkbox"]').forEach(cb => cb.checked = false);
    if(reminderDays) {
        let days = reminderDays.toString().split(',');
        days.forEach(d => {
            let cb = document.querySelector(`#reminderOptionsList input[value="${d}"]`);
            if(cb) {
                cb.checked = true;
            } else if (d) {
                createReminderOption(d, true);
            }
        });
    }
    syncReminders();
    
    document.getElementById('debtCategory').value = catId || '';
    document.getElementById('debtCashbox').value = cashboxId || '';
    
    document.getElementById('debtRemainingGroup').style.display = 'block';
    document.getElementById('debtClosedGroup').style.display = 'block';
    
    toggleForeignModal();
    openModal('modalDebt');
}

function toggleForeignModal() {
    const cur = document.getElementById('debtCurrency').value;
    document.getElementById('fxGroupModal').style.display = (cur === 'TRY') ? 'none' : 'grid';
    calcForeignModal();
}

function calcForeignModal() {
    const amt  = parseFloat(document.getElementById('debtPrincipal').value) || 0;
    const rate = parseFloat(document.getElementById('debtFxRate').value) || 1;
    const cur  = document.getElementById('debtCurrency').value;
    if (cur !== 'TRY') {
        document.getElementById('debtAmtTry').value = (amt * rate).toFixed(2);
    }
}

function confirmDelete(url, msg) {
    document.getElementById('deleteConfirmMsg').textContent = msg || 'Bu kaydı silmek istediğinizden emin misiniz?';
    document.getElementById('deleteConfirmBtn').href = url;
    openModal('modalDeleteConfirm');
}

function openPaymentModal(id, remaining, currency) {
    const f = document.getElementById('formPayment');
    f.action = '<?= site_url("debts/add_payment/") ?>' + id;
    const amt = document.getElementById('paymentAmount');
    amt.value = '';
    amt.max = remaining;
    document.getElementById('paymentRemainingLbl').textContent = remaining.toLocaleString('tr-TR', {minimumFractionDigits: 2}) + ' ' + currency;
    openModal('modalPayment');
}

function toggleReminderDropdown() {
    const menu = document.getElementById('reminderDropdownMenu');
    menu.classList.toggle('hidden');
}

function syncReminders() {
    const checked = Array.from(document.querySelectorAll('#reminderOptionsList input[type="checkbox"]:checked')).map(cb => cb.value);
    document.getElementById('hiddenReminderDays').value = checked.join(',');
    
    const display = document.getElementById('reminderDropdownDisplay');
    if (checked.length === 0) {
        display.innerHTML = '<span class="<?= $textMuted ?>" id="reminderPlaceholder">Seçmek veya eklemek için tıklayın...</span>';
    } else {
        display.innerHTML = checked.map(d => `<span class="px-2 py-1 rounded text-xs bg-cyan-500/20 text-cyan-600 border border-cyan-500/30 font-bold">${d} Gün</span>`).join('');
    }
}

function createReminderOption(val, isChecked = false) {
    const list = document.getElementById('reminderOptionsList');
    const label = document.createElement('label');
    label.className = 'flex items-center gap-3 cursor-pointer';
    label.innerHTML = `<input type="checkbox" value="${val}" ${isChecked ? 'checked' : ''} onchange="syncReminders()" class="w-4 h-4 accent-cyan-500"><span class="text-sm <?= $textTitle ?>">${val} Gün</span>`;
    list.appendChild(label);
}

function addCustomReminder() {
    const input = document.getElementById('customReminderInput');
    const val = parseInt(input.value);
    if (val > 0) {
        const existing = document.querySelector(`#reminderOptionsList input[value="${val}"]`);
        if (!existing) {
            createReminderOption(val, true);
        } else {
            existing.checked = true;
        }
        syncReminders();
        input.value = '';
    }
}

document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('reminderDropdownWrapper');
    const menu = document.getElementById('reminderDropdownMenu');
    if (wrapper && !wrapper.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>
