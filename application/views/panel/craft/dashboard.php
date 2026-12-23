<div class="px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 font-['Playfair_Display'] tracking-wide">
                El İşi & Butik Yönetimi
            </h2>
            <p class="text-gray-500 font-medium mt-1">İşletmenizin genel durumu ve kritik uyarılar</p>
        </div>
        <div>
            <a href="<?= site_url('craft/orders') ?>" class="inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-blue-400 to-indigo-500 border border-transparent rounded-full hover:from-blue-500 hover:to-indigo-600 shadow-lg shadow-blue-200/50">
                <i class="fas fa-shopping-bag mr-2"></i> Siparişlere Git
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50/50 backdrop-blur-xl rounded-3xl p-6 border border-blue-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-blue-600 font-bold text-sm uppercase tracking-wider mb-1">Toplam Ciro</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?= number_format($stats['total_revenue'], 2) ?> ₺</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-500 text-white flex items-center justify-center shadow-lg shadow-blue-200">
                    <i class="fas fa-wallet text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 to-teal-50/50 backdrop-blur-xl rounded-3xl p-6 border border-emerald-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-emerald-600 font-bold text-sm uppercase tracking-wider mb-1">Beklenen Kâr</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?= number_format($stats['total_profit'], 2) ?> ₺</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-200">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-fuchsia-50 to-purple-50/50 backdrop-blur-xl rounded-3xl p-6 border border-fuchsia-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-fuchsia-600 font-bold text-sm uppercase tracking-wider mb-1">Aktif Siparişler</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?= $stats['total_orders'] ?> Adet</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-fuchsia-500 text-white flex items-center justify-center shadow-lg shadow-fuchsia-200">
                    <i class="fas fa-box-open text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- En Çok Satanlar -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <h3 class="font-bold text-gray-800 text-lg mb-4 flex items-center gap-2">
                <i class="fas fa-fire text-orange-500"></i> En Çok Satan Çantalar
            </h3>
            
            <?php if(empty($stats['best_sellers'])): ?>
                <p class="text-gray-500 text-sm text-center py-4">Henüz sipariş bulunmuyor.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($stats['best_sellers'] as $idx => $seller): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-2xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 font-bold flex items-center justify-center text-sm">
                                    #<?= $idx + 1 ?>
                                </div>
                                <span class="font-bold text-gray-700"><?= htmlspecialchars($seller->name) ?></span>
                            </div>
                            <span class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-lg text-sm"><?= $seller->total_sold ?> Adet Satıldı</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Stok Uyarıları -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <h3 class="font-bold text-gray-800 text-lg mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-rose-500"></i> Kritik Stok Uyarıları
            </h3>
            
            <?php if(empty($stats['low_stock_materials'])): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl border border-emerald-100 flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <p class="text-sm font-bold">Harika! Hiçbir malzemenizin stoğu kritik seviyede değil.</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($stats['low_stock_materials'] as $mat): ?>
                        <div class="flex justify-between items-center p-3 bg-rose-50 rounded-2xl border border-rose-100">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-exclamation-circle text-rose-500"></i>
                                <div>
                                    <span class="font-bold text-rose-700 block"><?= htmlspecialchars($mat->name) ?></span>
                                    <span class="text-xs text-rose-500">Minimum: <?= $mat->min_stock ?> <?= $mat->unit ?></span>
                                </div>
                            </div>
                            <span class="font-bold text-white bg-rose-500 px-3 py-1 rounded-lg text-sm shadow-sm"><?= $mat->stock ?> <?= $mat->unit ?> Kaldı</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 text-center">
                    <a href="<?= site_url('craft/materials') ?>" class="text-rose-600 hover:text-rose-700 font-bold text-sm">Envantere Git <i class="fas fa-arrow-right ml-1"></i></a>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
