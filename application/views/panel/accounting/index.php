<?php defined('BASEPATH') OR exit('No direct script access allowed');
$isSoft = ($theme ?? '') === 'soft';

// Theme variables
$bgPanel     = $isSoft ? 'bg-white/80 shadow-lg border-gray-200' : 'bg-black/40 border-white/10 backdrop-blur-xl';
$bgCard      = $isSoft ? 'bg-white shadow-sm border-gray-200 hover:border-cyan-300' : 'bg-white/5 border-white/5 hover:border-cyan-500/30';
$textTitle   = $isSoft ? 'text-slate-800' : 'text-white';
$textMuted   = $isSoft ? 'text-slate-500' : 'text-white/40';
$textMuted2  = $isSoft ? 'text-slate-400' : 'text-white/30';
$bgModal     = $isSoft ? 'bg-white' : 'bg-gray-900';
$bgInput     = $isSoft ? 'bg-gray-50 border-gray-200 text-slate-800' : 'bg-black/50 border-white/10 text-white';
$btnAction   = $isSoft ? 'bg-white border-gray-200 text-slate-500 hover:bg-gray-50' : 'bg-white/5 border-white/10 text-white/50 hover:bg-white/10';

$net = ($summary->total_income ?? 0) - ($summary->total_expense ?? 0);
?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <h2 class="text-2xl font-bold <?= $textTitle ?> flex items-center gap-3">
        <i class="fas fa-wallet text-cyan-500"></i> Muhasebe & Finans
    </h2>
    <div class="flex gap-2">
        <button type="button" onclick="openModal('modalImportExcel')" class="px-4 py-2 rounded-xl border <?= $isSoft ? 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200' : 'bg-white/10 text-white border-white/20 hover:bg-white/20' ?> transition-all text-sm font-semibold flex items-center gap-2">
            <i class="fas fa-file-excel text-emerald-500"></i> İçe Aktar
        </button>
        <a href="<?= site_url('accounting/categories') ?>" class="px-4 py-2 rounded-xl border <?= $btnAction ?> transition-all text-sm font-semibold">
            Kategoriler
        </a>
        <a href="<?= site_url('accounting/cashboxes') ?>" class="px-4 py-2 rounded-xl border <?= $btnAction ?> transition-all text-sm font-semibold">
            Kasalar
        </a>
        <button type="button" onclick="openModal('modalAddTransaction')" class="px-4 py-2 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(6,182,212,0.4)] text-black' : '' ?> transition-all text-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> İşlem Ekle
        </button>
    </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl group-hover:bg-emerald-500/20 transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Bu Ay Gelir</div>
        <div class="text-3xl font-black text-emerald-500"><?= number_format($summary->total_income ?? 0, 2) ?> ₺</div>
    </div>
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-500/10 rounded-full blur-3xl group-hover:bg-red-500/20 transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Bu Ay Gider</div>
        <div class="text-3xl font-black text-red-500"><?= number_format($summary->total_expense ?? 0, 2) ?> ₺</div>
    </div>
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-32 h-32 <?= $net >= 0 ? 'bg-cyan-500/10' : 'bg-red-500/10' ?> rounded-full blur-3xl transition-all"></div>
        <div class="text-sm font-bold <?= $textMuted ?> mb-1">Bu Ay Net</div>
        <div class="text-3xl font-black <?= $net >= 0 ? 'text-cyan-500' : 'text-red-500' ?>"><?= number_format($net, 2) ?> ₺</div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> min-w-0">
        <h4 class="text-lg font-bold <?= $textTitle ?> mb-4">Günlük (Bu Ay)</h4>
        <div class="relative w-full h-[250px]">
            <canvas id="dailyChart"></canvas>
        </div>
    </div>
    <div class="p-6 rounded-2xl border <?= $bgPanel ?> min-w-0">
        <h4 class="text-lg font-bold <?= $textTitle ?> mb-4">Kategori Dağılımı</h4>
        <div class="relative w-full h-[250px]">
            <canvas id="catChart"></canvas>
        </div>
    </div>
</div>

<!-- Filters -->
<form method="get" class="flex flex-wrap items-center gap-3 mb-6 p-4 rounded-2xl border <?= $bgPanel ?>">
    <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES) ?>" class="px-3 py-2 rounded-xl <?= $bgInput ?> outline-none text-sm <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
    <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to'] ?? '', ENT_QUOTES) ?>" class="px-3 py-2 rounded-xl <?= $bgInput ?> outline-none text-sm <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
    
    <select name="type" class="px-3 py-2 rounded-xl <?= $bgInput ?> outline-none text-sm appearance-none min-w-[120px]">
        <option value="">İşlem Türü</option>
        <option value="income" <?= ($filters['type']??'')=='income'?'selected':'' ?>>Gelir</option>
        <option value="expense" <?= ($filters['type']??'')=='expense'?'selected':'' ?>>Gider</option>
        <option value="transfer" <?= ($filters['type']??'')=='transfer'?'selected':'' ?>>Transfer</option>
    </select>
    
    <select name="category_id" class="px-3 py-2 rounded-xl <?= $bgInput ?> outline-none text-sm appearance-none min-w-[150px]">
        <option value="">Tüm Kategoriler</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= $c->id ?>" <?= ($filters['category_id']??'')==$c->id?'selected':'' ?>><?= htmlspecialchars($c->name, ENT_QUOTES) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="cashbox_id" class="px-3 py-2 rounded-xl <?= $bgInput ?> outline-none text-sm appearance-none min-w-[150px]">
        <option value="">Tüm Kasalar</option>
        <?php foreach ($cashboxes as $b): ?>
        <option value="<?= $b->id ?>" <?= ($filters['cashbox_id']??'')==$b->id?'selected':'' ?>><?= htmlspecialchars($b->name, ENT_QUOTES) ?></option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-500/20 text-cyan-600 border border-cyan-500/30 hover:bg-cyan-500/30 <?= !$isSoft ? 'text-cyan-400' : '' ?> transition-all text-sm font-bold">Filtrele</button>
    <a href="<?= site_url('accounting') ?>" class="px-4 py-2 rounded-xl <?= $btnAction ?> transition-all text-sm">Temizle</a>
</form>

<!-- Transactions Table -->
<div class="rounded-2xl border <?= $bgPanel ?> overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b <?= $isSoft ? 'border-gray-200 bg-gray-50/50' : 'border-white/10 bg-white/5' ?>">
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tarih</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Açıklama</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tür</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tutar (₺)</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Kategori / Kasa</th>
                    <th class="p-4 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y <?= $isSoft ? 'divide-gray-100' : 'divide-white/5' ?>">
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="6" class="p-8 text-center <?= $textMuted ?> italic">Listelenecek işlem bulunamadı.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                <tr class="group hover:<?= $isSoft ? 'bg-gray-50' : 'bg-white/5' ?> transition-colors">
                    <td class="p-4 text-sm <?= $textTitle ?> whitespace-nowrap">
                        <i class="far fa-calendar-alt <?= $textMuted ?> mr-2"></i><?= date('d.m.Y', strtotime($t->transaction_date)) ?>
                    </td>
                    <td class="p-4 text-sm <?= $textTitle ?>">
                        <div class="font-medium"><?= htmlspecialchars($t->description ?? '', ENT_QUOTES) ?></div>
                        <?php if ($t->is_shared): ?>
                            <span class="inline-flex mt-1 items-center gap-1 px-2 py-0.5 rounded text-[10px] <?= $isSoft ? 'bg-purple-100 text-purple-700' : 'bg-purple-500/20 text-purple-400' ?>"><i class="fas fa-users"></i> Ortak</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <?php if ($t->type == 'income'): ?>
                            <span class="px-2 py-1 rounded-lg text-xs font-bold <?= $isSoft ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' ?>">Gelir</span>
                        <?php elseif ($t->type == 'expense'): ?>
                            <span class="px-2 py-1 rounded-lg text-xs font-bold <?= $isSoft ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-red-500/20 text-red-400 border border-red-500/30' ?>">Gider</span>
                        <?php else: ?>
                            <span class="px-2 py-1 rounded-lg text-xs font-bold <?= $isSoft ? 'bg-gray-100 text-gray-700 border border-gray-200' : 'bg-white/10 text-gray-300 border border-white/20' ?>">Transfer</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 whitespace-nowrap">
                        <div class="text-base font-black <?= $t->type == 'income' ? 'text-emerald-500' : ($t->type == 'transfer' ? $textMuted : 'text-red-500') ?>">
                            <?= number_format($t->amount_try ?? $t->amount ?? 0, 2) ?> ₺
                        </div>
                        <?php if (isset($t->currency) && $t->currency != 'TRY'): ?>
                            <div class="text-xs <?= $textMuted2 ?> mt-0.5"><?= $t->currency ?> <?= number_format($t->amount ?? 0, 2) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-sm <?= $textMuted ?>">
                        <div class="flex flex-col gap-1">
                            <?php if ($t->category_name): ?>
                                <span class="flex items-center gap-2"><i class="fas fa-tags opacity-50"></i> <?= htmlspecialchars($t->category_name, ENT_QUOTES) ?></span>
                            <?php endif; ?>
                            <span class="flex items-center gap-2"><i class="fas fa-box opacity-50"></i> 
                                <?= htmlspecialchars($t->cashbox_name ?? '-', ENT_QUOTES) ?>
                                <?php if ($t->type == 'transfer'): ?> <i class="fas fa-arrow-right text-xs mx-1"></i> <?= htmlspecialchars($t->to_cashbox_name ?? '?', ENT_QUOTES) ?><?php endif; ?>
                            </span>
                        </div>
                    </td>
                    <td class="p-4 text-right whitespace-nowrap">
                        <?php if ($t->user_id == $this->session->userdata('user_id') || !isset($t->user_id)): ?>
                        <button type="button" title="Düzenle" onclick="openEditTransaction(
                            <?= (int)$t->id ?>, 
                            <?= htmlspecialchars(json_encode($t->type), ENT_QUOTES) ?>, 
                            <?= htmlspecialchars(json_encode($t->transaction_date), ENT_QUOTES) ?>, 
                            <?= htmlspecialchars(json_encode($t->description ?? ''), ENT_QUOTES) ?>, 
                            <?= (float)($t->amount_try ?? 0) ?>, 
                            <?= htmlspecialchars(json_encode($t->currency ?? 'TRY'), ENT_QUOTES) ?>, 
                            <?= (float)($t->exchange_rate ?: 1) ?>, 
                            <?= (float)($t->amount ?? 0) ?>, 
                            <?= htmlspecialchars(json_encode((string)($t->category_id ?? '')), ENT_QUOTES) ?>, 
                            <?= htmlspecialchars(json_encode((string)($t->cashbox_id ?? '')), ENT_QUOTES) ?>, 
                            <?= htmlspecialchars(json_encode((string)($t->work_id ?? '')), ENT_QUOTES) ?>, 
                            <?= (int)($t->is_shared ?? 0) ?>, 
                            <?= htmlspecialchars(json_encode($t->notes ?? ''), ENT_QUOTES) ?>,
                            <?= htmlspecialchars(json_encode((string)($t->to_cashbox_id ?? '')), ENT_QUOTES) ?>,
                            <?= htmlspecialchars(json_encode((string)($t->to_amount ?? '')), ENT_QUOTES) ?>
                        )" class="w-8 h-8 inline-flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-cyan-500/20 hover:text-cyan-500 transition-all mr-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" title="Sil" onclick="confirmDelete('<?= site_url("accounting/delete/{$t->id}") ?>'<?= $t->is_shared ? ", 'Bu ortak harcamayı silerseniz ondan doğan borç/alacak kayıtları da silinir. Emin misiniz?'" : '' ?>)" class="w-8 h-8 inline-flex items-center justify-center rounded-lg <?= $btnAction ?> hover:bg-red-500/20 hover:text-red-500 transition-all">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <?php else: ?>
                            <span class="text-xs <?= $textMuted ?> italic" title="Başka kullanıcıdan gelen transfer"><i class="fas fa-lock"></i></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Yeni İşlem -->
<div id="modalAddTransaction" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-3xl shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden flex flex-col max-h-[90vh]">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
        
        <div class="p-6 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-between items-center shrink-0">
            <h3 id="modalTxTitle" class="text-xl font-bold <?= $textTitle ?>">Yeni İşlem</h3>
            <button onclick="closeModal('modalAddTransaction')" class="<?= $textMuted ?> hover:<?= $textTitle ?> transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
            <form id="formTransaction" method="post" action="<?= site_url('accounting/create') ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <input type="hidden" id="txEditId">
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">İşlem Türü *</label>
                        <select name="type" id="txType" required onchange="toggleFormFields()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="income">Gelir</option>
                            <option value="expense">Gider</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tarih *</label>
                        <input type="date" name="transaction_date" id="txDate" required value="<?= date('Y-m-d') ?>" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors <?= !$isSoft ? '[color-scheme:dark]' : '' ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Açıklama *</label>
                    <input type="text" name="description" id="txDesc" required class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div id="groupAmtTry">
                        <label id="lblAmtTry" class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Tutar (₺) *</label>
                        <input type="number" step="0.01" min="0.01" name="amount_try" id="txAmtTry" required oninput="calcForeignModal(); calcTransferTargetAmount();" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Döviz</label>
                        <select name="currency" id="txCurrency" onchange="toggleForeignModal(); calcForeignModal();" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="TRY">TRY</option>
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="GBP">GBP</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4" id="fxGroupModal" style="display:none">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kur</label>
                        <input type="number" step="0.0001" name="exchange_rate" id="txFxRate" value="1" oninput="calcForeignModal(); calcTransferTargetAmount();" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Döviz Tutarı</label>
                        <input type="number" step="0.0001" name="amount_foreign" id="txAmtForeign" oninput="calcTryFromForeignModal(); calcTransferTargetAmount();" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div id="catGroup">
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kategori</label>
                        <select name="category_id" id="txCategory" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="">— Seç —</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id ?>" data-type="<?= htmlspecialchars($c->type ?? '', ENT_QUOTES) ?>"><?= htmlspecialchars($c->name, ENT_QUOTES) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div id="transferGroup" style="display:none">
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Alıcı Kasa *</label>
                        <select name="to_cashbox_id" id="txToCashbox" onchange="checkCurrencyMatch()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="" data-currency="">— Seç —</option>
                            <?php if(isset($all_cashboxes)): foreach ($all_cashboxes as $b): ?>
                            <option value="<?= $b->id ?>" data-currency="<?= htmlspecialchars($b->currency) ?>"><?= htmlspecialchars($b->name, ENT_QUOTES) ?> <?= $b->user_email ? '('.htmlspecialchars($b->user_email).')' : '' ?> (<?= htmlspecialchars($b->currency) ?>)</option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label id="lblModalCashbox" class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Kasa *</label>
                        <select name="cashbox_id" id="txCashbox" required onchange="syncCurrencyWithCashbox(); checkCurrencyMatch();" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="" data-currency="">— Seç —</option>
                            <?php foreach ($cashboxes as $b): ?>
                            <option value="<?= $b->id ?>" data-currency="<?= htmlspecialchars($b->currency) ?>"><?= htmlspecialchars($b->name, ENT_QUOTES) ?> (<?= htmlspecialchars($b->currency) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4" id="workGroup">
                    <div>
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Proje / İş Bağlantısı</label>
                        <select name="work_id" id="txWorkId" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="">— Proje Seç —</option>
                            <?php if(!empty($works)): foreach ($works as $w): ?>
                            <option value="<?= $w->id ?>"><?= htmlspecialchars($w->title, ENT_QUOTES) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="flex items-end" id="sharedToggleWrap">
                        <label class="flex items-center gap-3 p-3 <?= $bgInput ?> rounded-xl border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> w-full cursor-pointer">
                            <input type="checkbox" name="is_shared" id="txIsShared" value="1" onchange="toggleSharedModal()" class="w-5 h-5 accent-emerald-500">
                            <span class="text-sm font-bold <?= $textTitle ?>">Ortak Ödeme (Bölüş)</span>
                        </label>
                    </div>
                </div>

                <div id="transferCurrencyGroup" style="display:none" class="mb-4 p-4 rounded-xl <?= $isSoft ? 'bg-orange-50 border border-orange-200' : 'bg-orange-500/10 border border-orange-500/20' ?>">
                    <div class="mb-3">
                        <p class="font-bold <?= $isSoft ? 'text-orange-800' : 'text-orange-400' ?>" id="transferCurrencyInfo">Farklı Para Birimi Transferi</p>
                        <p class="text-xs <?= $isSoft ? 'text-orange-600' : 'text-orange-300' ?>">Kaynak ve hedef kasanın para birimi farklı olduğu için lütfen kur ve hedef tutarı belirleyin.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider <?= $isSoft ? 'text-orange-700' : 'text-orange-300' ?> mb-2">Uygulanacak Kur</label>
                            <input type="number" step="0.0001" id="txTransferFxRate" value="1" oninput="calcTransferTargetAmount()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-orange-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider <?= $isSoft ? 'text-orange-700' : 'text-orange-300' ?> mb-2">Hedef Kasaya Geçecek Tutar</label>
                            <input type="number" step="0.0001" name="to_amount" id="txToAmount" oninput="calcTransferFxRate()" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-orange-500 transition-colors">
                        </div>
                    </div>
                </div>

                <div id="sharedExpenseSection" style="display:none" class="mb-4 p-5 rounded-2xl <?= $isSoft ? 'bg-purple-50 border border-purple-200' : 'bg-purple-500/10 border border-purple-500/20' ?>">
                    <label class="block text-lg font-bold <?= $isSoft ? 'text-purple-800' : 'text-purple-400' ?> mb-4 border-b <?= $isSoft ? 'border-purple-200' : 'border-purple-500/20' ?> pb-2">Harcamayı Bölüş</label>
                    <div id="sharedUsersContainer" class="flex flex-col gap-3">
                        <div class="flex items-center gap-2 shared-user-row">
                            <select name="shared_user_id[]" class="flex-2 w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-purple-500 transition-colors appearance-none">
                                <option value="">— Kullanıcı Seç —</option>
                                <?php foreach($system_users as $su): ?>
                                    <option value="<?= $su->id ?>"><?= htmlspecialchars($su->email) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" step="0.01" name="shared_amount[]" class="flex-1 w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-purple-500 transition-colors" placeholder="Tutar (₺)">
                            <button type="button" class="w-12 h-[48px] shrink-0 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-xl transition-colors" onclick="removeSharedRow(this)"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-4 mb-2">
                        <button type="button" class="px-4 py-2 rounded-xl bg-purple-500/20 text-purple-600 border border-purple-500/30 hover:bg-purple-500/30 font-bold text-sm transition-colors" onclick="addSharedRow()">+ Kişi Ekle</button>
                        <button type="button" class="px-4 py-2 rounded-xl bg-purple-500 text-white font-bold hover:bg-purple-600 shadow-lg text-sm transition-colors" onclick="calcEqualSplit()">Eşit Bölüş</button>
                    </div>
                    <p class="text-xs mt-3 <?= $isSoft ? 'text-purple-700' : 'text-purple-300' ?>">
                        <strong>"Eşit Bölüş"</strong>e bastığınızda Ana Tutar oranında paylaştırılır.<br>
                        Kaydedildiğinde karşı tarafın hesabına otomatik "Borç" yansıtılacaktır.
                    </p>
                </div>

                <div class="mb-6">
                    <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">Notlar</label>
                    <textarea name="notes" id="txNotes" rows="2" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors"></textarea>
                </div>
            </form>
        </div>
        <div class="p-6 border-t <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-end gap-3 shrink-0">
            <button type="button" class="px-5 py-2.5 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors" onclick="closeModal('modalAddTransaction')">İptal</button>
            <button type="submit" form="formTransaction" class="px-5 py-2.5 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(6,182,212,0.4)] text-black' : '' ?> transition-all">İşlemi Kaydet</button>
        </div>
    </div>
</div>

<!-- Modal: Excel Import -->
<div id="modalImportExcel" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
    <div class="<?= $bgModal ?> border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> rounded-2xl w-full max-w-2xl shadow-2xl transform scale-95 transition-transform duration-300 relative overflow-hidden flex flex-col max-h-[90vh]">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
        
        <div class="p-6 border-b <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> flex justify-between items-center shrink-0">
            <h3 class="text-xl font-bold <?= $textTitle ?>">Excel / CSV'den İçe Aktar</h3>
            <button onclick="closeModal('modalImportExcel')" class="<?= $textMuted ?> hover:<?= $textTitle ?> transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto custom-scrollbar flex-1">
            <!-- Adım 1 -->
            <div id="importStep1">
                <form id="formImportUpload" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <div class="mb-6">
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">CSV Dosyası Yükleyin</label>
                        <input type="file" name="import_file" id="importFile" accept=".csv" required class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none border transition-colors cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                        <p class="text-xs <?= $textMuted ?> mt-2">Format: Tarih, Açıklama, Tutar, Tür (Gelir/Gider)</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-cyan-500 text-white font-bold hover:bg-cyan-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(6,182,212,0.4)] text-black' : '' ?> transition-all" onclick="previewImport()">Önizle</button>
                    </div>
                </form>
            </div>

            <!-- Adım 2 -->
            <div id="importStep2" style="display:none;">
                <form action="<?= site_url('accounting/import_save') ?>" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="mb-4">
                        <label class="block text-xs uppercase tracking-wider <?= $textMuted ?> mb-2">İşlemler için Kasa (İsteğe bağlı)</label>
                        <select name="default_cashbox_id" class="w-full <?= $bgInput ?> rounded-xl px-4 py-3 outline-none focus:border-cyan-500 transition-colors appearance-none">
                            <option value="">— Seç —</option>
                            <?php foreach ($cashboxes as $b): ?>
                            <option value="<?= $b->id ?>"><?= htmlspecialchars($b->name, ENT_QUOTES) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rounded-xl border <?= $isSoft ? 'border-gray-200' : 'border-white/10' ?> overflow-hidden mt-4">
                        <div class="max-h-[300px] overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b <?= $isSoft ? 'border-gray-200 bg-gray-50' : 'border-white/10 bg-white/5' ?> sticky top-0">
                                        <th class="p-3 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tarih</th>
                                        <th class="p-3 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Açıklama</th>
                                        <th class="p-3 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tür</th>
                                        <th class="p-3 text-xs uppercase tracking-wider <?= $textMuted ?> font-bold">Tutar (₺)</th>
                                    </tr>
                                </thead>
                                <tbody id="importPreviewBody" class="divide-y <?= $isSoft ? 'divide-gray-100' : 'divide-white/5' ?>">
                                    <!-- Injected via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" class="px-5 py-2.5 rounded-xl border <?= $isSoft ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-white/10 text-white/70 hover:bg-white/5' ?> transition-colors" onclick="resetImportModal()">Geri Dön</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white font-bold hover:bg-emerald-600 <?= !$isSoft ? 'shadow-[0_0_15px_rgba(16,185,129,0.4)] text-black' : '' ?> transition-all">Tümünü Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const dailyData = <?= json_encode($daily_chart) ?>;
const catData   = <?= json_encode($cat_chart) ?>;

// Theme colors for charts
const textColor = <?= $isSoft ? "'#334155'" : "'#f8fafc'" ?>;
const gridColor = <?= $isSoft ? "'#f1f5f9'" : "'rgba(255,255,255,0.05)'" ?>;

const dCtx = document.getElementById('dailyChart').getContext('2d');
new Chart(dCtx, {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.day),
        datasets: [
            { label: 'Gelir', data: dailyData.map(d => d.income), borderColor: '#10b981', tension: 0.4, fill: false, borderWidth: 3 },
            { label: 'Gider', data: dailyData.map(d => d.expense), borderColor: '#ef4444', tension: 0.4, fill: false, borderWidth: 3 }
        ]
    },
    options: { 
        plugins: { legend: { labels: { color: textColor, font: {family: 'Inter', weight: 'bold'} } } }, 
        scales: { 
            x: { grid: { color: gridColor }, ticks: { color: textColor } }, 
            y: { grid: { color: gridColor }, ticks: { color: textColor } } 
        },
        responsive: true,
        maintainAspectRatio: false
    }
});

const cCtx = document.getElementById('catChart').getContext('2d');
new Chart(cCtx, {
    type: 'doughnut',
    data: {
        labels: catData.map(c => c.name || c.category_name || 'Diğer'),
        datasets: [{ 
            data: catData.map(c => c.total), 
            backgroundColor: ['#06b6d4','#10b981','#f59e0b','#8b5cf6','#ec4899','#ef4444','#64748b','#14b8a6'],
            borderWidth: <?= $isSoft ? 2 : 0 ?>,
            borderColor: <?= $isSoft ? "'#ffffff'" : "'transparent'" ?>
        }]
    },
    options: { 
        plugins: { legend: { position: 'right', labels: { color: textColor, font: {family: 'Inter', weight: 'bold'} } } },
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%'
    }
});

// Modal Functions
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

function openEditTransaction(id, type, date, desc, amtTry, currency, fxRate, amtForeign, catId, cashboxId, workId, isShared, notes, toCashboxId, toAmount) {
    document.getElementById('modalTxTitle').textContent = 'İşlem Düzenle';
    document.getElementById('formTransaction').action = '<?= site_url("accounting/edit/") ?>' + id;
    document.getElementById('txEditId').value = id;
    document.getElementById('txType').value = type;
    document.getElementById('txDate').value = date;
    document.getElementById('txDesc').value = desc;
    document.getElementById('txAmtTry').value = amtTry;
    document.getElementById('txCurrency').value = currency;
    document.getElementById('txFxRate').value = fxRate;
    document.getElementById('txAmtForeign').value = amtForeign;
    
    document.getElementById('txCategory').value = catId || '';
    document.getElementById('txCashbox').value = cashboxId || '';
    document.getElementById('txWorkId').value = workId || '';
    
    document.getElementById('txIsShared').checked = (isShared == 1);
    document.getElementById('txNotes').value = notes || '';
    
    document.getElementById('txToCashbox').value = toCashboxId || '';

    toggleFormFields();
    if (toAmount) document.getElementById('txToAmount').value = toAmount;
    // Paylaşım sonradan düzenlenemez (karşı tarafa borç zaten açıldı)
    document.getElementById('sharedToggleWrap').style.display = 'none';
    document.getElementById('sharedExpenseSection').style.display = 'none';
    openModal('modalAddTransaction');
}

function syncCurrencyWithCashbox() {
    const sel = document.getElementById('txCashbox');
    const cur = sel.options[sel.selectedIndex]?.getAttribute('data-currency');
    const curSel = document.getElementById('txCurrency');
    if (cur && [...curSel.options].some(o => o.value === cur)) {
        curSel.value = cur;
        toggleForeignModal();
        calcForeignModal();
    }
}

function filterCategoriesByType() {
    const type = document.getElementById('txType').value;
    const sel = document.getElementById('txCategory');
    [...sel.options].forEach(o => {
        const t = o.getAttribute('data-type');
        o.hidden = !!(t && t !== type);
    });
    const cur = sel.options[sel.selectedIndex];
    if (cur && cur.hidden) sel.value = '';
}

function toggleFormFields() {
    toggleForeignModal();
    filterCategoriesByType();
    const type = document.getElementById('txType').value;
    const txToCashbox = document.getElementById('txToCashbox');
    const txCategory = document.getElementById('txCategory');
    const lblModalCashbox = document.getElementById('lblModalCashbox');
    
    if (type === 'transfer') {
        document.getElementById('transferGroup').style.display = 'block';
        document.getElementById('catGroup').style.display = 'none';
        document.getElementById('workGroup').style.display = 'none';
        document.getElementById('lblAmtTry').textContent = 'Transfer Tutarı (₺) *';
        txToCashbox.required = true;
        txCategory.required = false;
        if (lblModalCashbox) lblModalCashbox.textContent = 'Gönderici Kasa *';
    } else {
        document.getElementById('transferGroup').style.display = 'none';
        document.getElementById('catGroup').style.display = 'block';
        document.getElementById('lblAmtTry').textContent = 'Tutar (₺) *';
        txToCashbox.required = false;
        if (lblModalCashbox) lblModalCashbox.textContent = 'Kasa *';
        document.getElementById('workGroup').style.display = 'grid';
        document.getElementById('transferCurrencyGroup').style.display = 'none';
    }
    checkCurrencyMatch();
}

function checkCurrencyMatch() {
    const type = document.getElementById('txType').value;
    const transferRate = document.getElementById('txTransferFxRate');
    const targetAmt = document.getElementById('txToAmount');

    if(type !== 'transfer') {
        document.getElementById('transferCurrencyGroup').style.display = 'none';
        transferRate.disabled = true;
        targetAmt.disabled = true;
        return;
    }
    
    const sourceSel = document.getElementById('txCashbox');
    const targetSel = document.getElementById('txToCashbox');
    
    if(!sourceSel.value || !targetSel.value) {
        document.getElementById('transferCurrencyGroup').style.display = 'none';
        transferRate.disabled = true;
        targetAmt.disabled = true;
        return;
    }
    
    const sourceOpt = sourceSel.options[sourceSel.selectedIndex];
    const targetOpt = targetSel.options[targetSel.selectedIndex];
    
    const sourceCur = sourceOpt.getAttribute('data-currency');
    const targetCur = targetOpt.getAttribute('data-currency');
    
    if(sourceCur && targetCur && sourceCur !== targetCur) {
        document.getElementById('transferCurrencyGroup').style.display = 'block';
        document.getElementById('transferCurrencyInfo').textContent = sourceCur + ' ➔ ' + targetCur + ' Transferi';
        transferRate.disabled = false;
        targetAmt.disabled = false;
        calcTransferTargetAmount();
    } else {
        document.getElementById('transferCurrencyGroup').style.display = 'none';
        transferRate.disabled = true;
        targetAmt.disabled = true;
    }
}

function calcTransferTargetAmount() {
    // Kaynak tutar kaynak kasanın dövizinde olmalı (TL değilse döviz tutarı kullanılır)
    const cur = document.getElementById('txCurrency').value;
    const amt = cur !== 'TRY'
        ? (parseFloat(document.getElementById('txAmtForeign').value) || 0)
        : (parseFloat(document.getElementById('txAmtTry').value) || 0);
    const rate = parseFloat(document.getElementById('txTransferFxRate').value) || 1;
    if(amt > 0 && !document.getElementById('txToAmount').disabled) {
        document.getElementById('txToAmount').value = (amt * rate).toFixed(4);
    }
}

function calcTransferFxRate() {
    const cur = document.getElementById('txCurrency').value;
    const amt = cur !== 'TRY'
        ? (parseFloat(document.getElementById('txAmtForeign').value) || 0)
        : (parseFloat(document.getElementById('txAmtTry').value) || 0);
    const targetAmt = parseFloat(document.getElementById('txToAmount').value) || 0;
    if(amt > 0 && targetAmt > 0) {
        document.getElementById('txTransferFxRate').value = (targetAmt / amt).toFixed(4);
    }
}

function toggleForeignModal() {
    const cur = document.getElementById('txCurrency').value;
    const isForeign = (cur !== 'TRY');
    document.getElementById('fxGroupModal').style.display = isForeign ? 'grid' : 'none';
    
    document.getElementById('txFxRate').disabled = !isForeign;
    document.getElementById('txAmtForeign').disabled = !isForeign;
}
function calcForeignModal() {
    const amt  = parseFloat(document.getElementById('txAmtTry').value) || 0;
    const rate = parseFloat(document.getElementById('txFxRate').value) || 1;
    const cur  = document.getElementById('txCurrency').value;
    if (cur !== 'TRY' && rate > 0) {
        document.getElementById('txAmtForeign').value = (amt / rate).toFixed(4);
    }
}

function calcTryFromForeignModal() {
    const foreignAmt = parseFloat(document.getElementById('txAmtForeign').value) || 0;
    const rate = parseFloat(document.getElementById('txFxRate').value) || 1;
    if (foreignAmt > 0 && rate > 0) {
        document.getElementById('txAmtTry').value = (foreignAmt * rate).toFixed(2);
    }
}

function confirmDelete(url, msg) {
    document.getElementById('deleteConfirmMsg').textContent = msg || 'Bu kaydı silmek istediğinizden emin misiniz?';
    document.getElementById('deleteConfirmBtn').href = url;
    openModal('modalDeleteConfirm');
}

// Excel Import Preview Logic
function previewImport() {
    const fileInput = document.getElementById('importFile');
    if (!fileInput.files.length) {
        alert('Lütfen bir dosya seçin.');
        return;
    }

    const formData = new FormData(document.getElementById('formImportUpload'));
    
    fetch('<?= site_url("accounting/import_preview") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success' && data.data.length > 0) {
            let tbodyHtml = '';
            data.data.forEach(row => {
                let badgeClass = row.type === 'income' 
                    ? '<?= $isSoft ? "bg-emerald-100 text-emerald-700" : "bg-emerald-500/20 text-emerald-400" ?>' 
                    : '<?= $isSoft ? "bg-red-100 text-red-700" : "bg-red-500/20 text-red-400" ?>';
                let typeName = row.type === 'income' ? 'Gelir' : 'Gider';
                let amountClass = row.type === 'income' ? 'text-emerald-500 font-bold' : 'text-red-500 font-bold';
                
                const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
                tbodyHtml += `<tr class="hover:<?= $isSoft ? 'bg-gray-50' : 'bg-white/5' ?>">
                    <td class="p-3 text-sm <?= $textTitle ?>">${esc(row.transaction_date)}</td>
                    <td class="p-3 text-sm <?= $textTitle ?>">${esc(row.description)}</td>
                    <td class="p-3"><span class="px-2 py-1 rounded text-xs ${badgeClass}">${typeName}</span></td>
                    <td class="p-3 text-sm ${amountClass}">${parseFloat(row.amount_try).toFixed(2)}</td>
                </tr>`;
            });
            document.getElementById('importPreviewBody').innerHTML = tbodyHtml;
            document.getElementById('importStep1').style.display = 'none';
            document.getElementById('importStep2').style.display = 'block';
        } else {
            alert('Dosyadan geçerli veri okunamadı veya format yanlış.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Yükleme sırasında bir hata oluştu.');
    });
}

function resetImportModal() {
    document.getElementById('importStep1').style.display = 'block';
    document.getElementById('importStep2').style.display = 'none';
    document.getElementById('importFile').value = '';
    document.getElementById('importPreviewBody').innerHTML = '';
}

function toggleSharedModal() {
    const isShared = document.getElementById('txIsShared').checked;
    document.getElementById('sharedExpenseSection').style.display = isShared ? 'block' : 'none';
}

function addSharedRow() {
    const container = document.getElementById('sharedUsersContainer');
    const firstRow = container.querySelector('.shared-user-row').cloneNode(true);
    firstRow.querySelector('select').value = '';
    firstRow.querySelector('input').value = '';
    container.appendChild(firstRow);
}

function removeSharedRow(btn) {
    const container = document.getElementById('sharedUsersContainer');
    if (container.querySelectorAll('.shared-user-row').length > 1) {
        btn.closest('.shared-user-row').remove();
    } else {
        const row = btn.closest('.shared-user-row');
        row.querySelector('select').value = '';
        row.querySelector('input').value = '';
    }
}

function calcEqualSplit() {
    const totalAmount = parseFloat(document.getElementById('txAmtTry').value) || 0;
    if (totalAmount <= 0) return alert('Lütfen önce Ana Tutar (₺) alanını doldurun.');

    const rows = document.querySelectorAll('.shared-user-row');
    let validUserCount = 0;
    rows.forEach(r => {
        if (r.querySelector('select').value) validUserCount++;
    });

    if (validUserCount === 0) return alert('Lütfen bölüşmek için en az 1 kişi seçin.');

    // Split among me + valid users
    const splitAmount = (totalAmount / (validUserCount + 1)).toFixed(2);
    
    rows.forEach(r => {
        if (r.querySelector('select').value) {
            r.querySelector('input').value = splitAmount;
        } else {
            r.querySelector('input').value = '';
        }
    });
}

// Reset form when opening add modal fresh
document.querySelector('[onclick="openModal(\'modalAddTransaction\')"]').addEventListener('click', function() {
    document.getElementById('modalTxTitle').textContent = 'Yeni İşlem';
    document.getElementById('formTransaction').action = '<?= site_url("accounting/create") ?>';
    document.getElementById('formTransaction').reset();
    document.getElementById('txDate').value = '<?= date("Y-m-d") ?>';
    document.getElementById('fxGroupModal').style.display = 'none';
    document.getElementById('txIsShared').checked = false;
    document.getElementById('txToCashbox').value = '';
    document.getElementById('txToAmount').value = '';
    document.getElementById('sharedToggleWrap').style.display = '';
    toggleFormFields();
    toggleSharedModal();
});
</script>
