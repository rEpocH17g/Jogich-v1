<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Floral / Soft Background Accents -->
<div class="fixed top-0 left-0 w-full h-full pointer-events-none z-[-1] overflow-hidden">
    <!-- Top-left floral gradient -->
    <div class="absolute -top-[10%] -left-[10%] w-[500px] h-[500px] rounded-full bg-fuchsia-200/40 mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
    <!-- Bottom-right floral gradient -->
    <div class="absolute -bottom-[10%] -right-[10%] w-[600px] h-[600px] rounded-full bg-violet-200/40 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
    
    <!-- Subtle Floral SVG Accent -->
    <div class="absolute bottom-0 left-0 opacity-20 pointer-events-none transform scale-100 origin-bottom-left">
        <svg width="300" height="300" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 100 C20 80, 40 60, 50 100 C60 80, 80 60, 100 50 C80 40, 60 20, 50 0 C40 20, 20 40, 0 50 Z" fill="#c084fc" />
            <circle cx="50" cy="50" r="15" fill="#f472b6"/>
        </svg>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
        <div class="relative">
            <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-violet-500 to-fuchsia-400 font-['Playfair_Display']">
                <i class="fas fa-cube mr-2 text-violet-400"></i> Çanta & Ürün Tanımlamaları
            </h2>
            <p class="text-gray-500 font-medium mt-1 ml-11">Ürün reçeteleri, maliyet ve kar hesaplamaları</p>
        </div>
        <div>
            <button onclick="openProductModal()" 
                    class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-violet-400 to-fuchsia-400 border border-transparent rounded-full hover:from-violet-500 hover:to-fuchsia-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-400 shadow-lg shadow-violet-200/50">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Yeni Çanta Ekle
            </button>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <?php if(empty($products)): ?>
            <div class="col-span-full text-center py-16 bg-white/50 backdrop-blur-md rounded-3xl border border-white/80 shadow-xl">
                <i class="fas fa-box-open text-6xl text-violet-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700">Henüz ürün tanımlamadınız.</h3>
                <p class="text-gray-500 mt-2">Sağ üstteki butondan ilk çantanızı ve reçetesini ekleyebilirsiniz.</p>
            </div>
        <?php endif; ?>

        <?php foreach($products as $p): ?>
        <?php 
            $mats = [];
            foreach($p->materials as $m) {
                $mats[] = [
                    'material_id' => $m->material_id,
                    'quantity' => $m->quantity
                ];
            }
            $p_json = htmlspecialchars(json_encode([
                'id' => $p->id,
                'name' => $p->name,
                'profit_margin_percent' => $p->profit_margin_percent,
                'materials' => $mats
            ]), ENT_QUOTES);
        ?>
        <div class="group flex flex-col bg-white/70 backdrop-blur-xl border border-white/80 shadow-2xl shadow-violet-100/50 rounded-[2rem] overflow-hidden hover:-translate-y-2 transition-all duration-300 relative">
            
            <!-- Actions top right -->
            <div class="absolute top-4 right-4 z-10 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="openProductModal(<?= $p_json ?>)" class="w-8 h-8 rounded-full bg-white/90 text-blue-500 flex items-center justify-center shadow hover:bg-blue-50 transition-colors" title="Düzenle">
                    <i class="fas fa-edit text-sm"></i>
                </button>
                <a href="<?= site_url('craft/product_delete/' . $p->id) ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')" class="w-8 h-8 rounded-full bg-white/90 text-rose-500 flex items-center justify-center shadow hover:bg-rose-50 transition-colors" title="Sil">
                    <i class="fas fa-trash text-sm"></i>
                </a>
            </div>

            <!-- Product Image -->
            <div class="relative h-56 bg-gradient-to-br from-violet-50 to-fuchsia-50 overflow-hidden">
                <?php if($p->photo_url): ?>
                    <img src="<?= base_url(htmlspecialchars($p->photo_url)) ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <?php else: ?>
                    <div class="absolute inset-0 flex items-center justify-center text-violet-200">
                        <i class="fas fa-shopping-bag text-6xl opacity-50 transform group-hover:scale-110 transition-transform duration-700"></i>
                    </div>
                <?php endif; ?>
                <!-- Overlay Gradient -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                <h3 class="absolute bottom-4 left-5 right-5 text-xl font-bold text-white font-['Nunito'] drop-shadow-md">
                    <?= htmlspecialchars($p->name) ?>
                </h3>
            </div>

            <!-- Product Details -->
            <div class="p-6 flex-1 flex flex-col relative">
                
                <!-- Financials -->
                <div class="flex justify-between items-center mb-5 pb-5 border-b border-violet-100/50">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Maliyet</p>
                        <p class="text-lg font-bold text-rose-500"><?= number_format($p->total_cost, 2) ?> ₺</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Satış</p>
                        <p class="text-lg font-bold text-emerald-500"><?= number_format($p->sale_price, 2) ?> ₺</p>
                    </div>
                </div>

                <!-- Recipe / Materials -->
                <div class="flex-1 bg-white/50 rounded-2xl p-4 border border-violet-50">
                    <h4 class="text-xs font-bold text-violet-400 uppercase tracking-wider mb-3 flex items-center">
                        <i class="fas fa-list-ul mr-2"></i> Ürün Reçetesi
                    </h4>
                    <ul class="space-y-2">
                        <?php if(empty($p->materials)): ?>
                            <li class="text-sm text-gray-400 italic">Reçete girilmemiş.</li>
                        <?php endif; ?>
                        <?php foreach($p->materials as $m): ?>
                            <li class="flex justify-between items-center text-sm text-gray-600">
                                <span><span class="w-1.5 h-1.5 inline-block bg-violet-300 rounded-full mr-2"></span><?= htmlspecialchars($m->name) ?></span>
                                <span class="font-bold text-gray-800 bg-violet-100/50 px-2 py-0.5 rounded-lg"><?= $m->quantity ?> <?= $m->unit ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Profit Margin -->
                <div class="mt-5 pt-5 text-center">
                    <?php 
                    $profit = $p->sale_price - $p->total_cost;
                    $profit_percent = $p->total_cost > 0 ? ($profit / $p->total_cost) * 100 : 100;
                    ?>
                    <div class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-gradient-to-r from-violet-100 to-fuchsia-100 text-violet-700 font-bold text-sm border border-violet-200/50 shadow-inner">
                        <i class="fas fa-chart-line mr-2 opacity-70"></i> 
                        Net Kar: <?= number_format($profit, 2) ?> ₺ 
                        <span class="ml-1 opacity-60">(%<?= round($profit_percent) ?>)</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ==============================================
     MODAL: Yeni Çanta Tanımla (Tailwind)
     ============================================== -->
<div id="newProductModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    
    <!-- Modal Background -->
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('newProductModal')"></div>

    <!-- Center trick -->
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

    <!-- Modal Panel -->
    <div class="inline-block align-bottom bg-white/90 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
      <form id="productForm" action="<?= site_url('craft/product_create') ?>" method="post" enctype="multipart/form-data">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          
          <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5 flex justify-between items-center">
            <h5 id="productModalTitle" class="font-bold text-gray-800 font-['Nunito'] text-xl">
                <i class="fas fa-cube text-violet-500 mr-2"></i> Yeni Çanta Reçetesi Oluştur
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('newProductModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
          </div>
          
          <div class="px-6 py-6 space-y-6">
              
              <!-- Basic Info -->
              <div class="bg-violet-50/30 p-5 rounded-2xl border border-violet-100/50 space-y-4">
                  <h6 class="text-sm font-bold text-violet-600 uppercase tracking-wider"><i class="fas fa-info-circle mr-1"></i> Temel Bilgiler</h6>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Ürün (Çanta) Adı <span class="text-violet-500">*</span></label>
                          <input type="text" name="name" id="prod_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-violet-200 focus:border-violet-400 transition-all outline-none" required placeholder="Örn: Siyah Hasır Çanta">
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Kâr Marjı (%) <span class="text-violet-500">*</span></label>
                          <div class="relative">
                              <input type="number" step="0.01" name="profit_margin_percent" id="prod_margin" class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-violet-200 focus:border-violet-400 transition-all outline-none" required placeholder="50" value="50">
                              <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400 font-bold">%</div>
                          </div>
                          <p class="text-[11px] text-gray-500 mt-1">Satış fiyatı = (Reçete Maliyeti) + Kâr Marjı</p>
                      </div>
                  </div>
                  <div>
                      <label class="block text-sm font-bold text-gray-700 mb-1">Görsel (Dosya Yükle)</label>
                      <input type="file" name="photo" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-violet-200 focus:border-violet-400 transition-all outline-none">
                  </div>
              </div>

              <!-- Recipe Info -->
              <div class="bg-fuchsia-50/30 p-5 rounded-2xl border border-fuchsia-100/50">
                  <div class="flex justify-between items-end mb-4">
                      <div>
                          <h6 class="text-sm font-bold text-fuchsia-600 uppercase tracking-wider"><i class="fas fa-clipboard-list mr-1"></i> Üretim Reçetesi</h6>
                          <p class="text-xs text-gray-500 mt-1">Bu çantayı üretirken envanterden (depodan) hangi malzemeler düşülecek?</p>
                      </div>
                      <button type="button" class="px-4 py-2 bg-white border border-fuchsia-200 text-fuchsia-600 rounded-xl text-sm font-bold shadow-sm hover:bg-fuchsia-50 hover:border-fuchsia-300 transition-colors flex items-center" onclick="addRecipeRow()">
                          <i class="fas fa-plus mr-1"></i> Malzeme Ekle
                      </button>
                  </div>
                  
                  <div id="recipeContainer" class="space-y-3">
                      <!-- This acts as a container, empty rows added via JS if none exist -->
                  </div>
              </div>
              
          </div>
          
          <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-200 transition-colors" onclick="closeModal('newProductModal')">İptal</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-gradient-to-r from-violet-500 to-fuchsia-500 hover:from-violet-600 hover:to-fuchsia-600 shadow-lg shadow-violet-200 transition-all">Reçeteyi Kaydet</button>
          </div>
      </form>
    </div>
  </div>
</div>

<template id="recipeRowTemplate">
    <div class="recipe-row flex flex-col md:flex-row gap-3 items-center bg-white/80 p-3 rounded-xl border border-fuchsia-100 shadow-sm transition-all hover:shadow-md">
        <div class="flex-1 w-full relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fas fa-box text-fuchsia-300"></i></div>
            <select name="material_ids[]" class="mat-select w-full pl-9 pr-4 py-2.5 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-fuchsia-200 focus:border-fuchsia-400 outline-none text-sm text-gray-700 appearance-none cursor-pointer" required>
                <option value="">Depodan Malzeme Seçin...</option>
                <?php foreach($materials as $m): ?>
                    <option value="<?= $m->id ?>"><?= htmlspecialchars($m->name) ?> (<?= number_format($m->price, 2) ?> ₺ / <?= $m->unit ?>)</option>
                <?php endforeach; ?>
            </select>
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><i class="fas fa-chevron-down text-gray-400 text-xs"></i></div>
        </div>
        <div class="w-full md:w-32 relative">
            <input type="number" step="0.01" name="material_qtys[]" class="mat-qty w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-fuchsia-200 focus:border-fuchsia-400 outline-none text-sm" placeholder="Miktar" required>
        </div>
        <div class="w-full md:w-auto text-right">
            <button type="button" class="p-2.5 text-rose-400 bg-rose-50 border border-rose-100 hover:bg-rose-500 hover:text-white rounded-lg transition-colors" onclick="this.closest('.recipe-row').remove()" title="Sil">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    </div>
</template>

<script>
function addRecipeRow(material_id = '', quantity = '') {
    var template = document.getElementById('recipeRowTemplate').content.cloneNode(true);
    if(material_id) template.querySelector('.mat-select').value = material_id;
    if(quantity) template.querySelector('.mat-qty').value = quantity;
    document.getElementById('recipeContainer').appendChild(template);
}

function openProductModal(data = null) {
    var title = document.getElementById('productModalTitle');
    var form = document.getElementById('productForm');
    var container = document.getElementById('recipeContainer');
    
    container.innerHTML = ''; // clear existing rows
    
    if(data) {
        title.innerHTML = '<i class="fas fa-edit text-violet-500 mr-2"></i> Ürün Reçetesi Düzenle';
        form.action = '<?= site_url("craft/product_update/") ?>' + data.id;
        document.getElementById('prod_name').value = data.name || '';
        document.getElementById('prod_margin').value = data.profit_margin_percent || '50';
        
        if(data.materials && data.materials.length > 0) {
            data.materials.forEach(function(m) {
                addRecipeRow(m.material_id, m.quantity);
            });
        } else {
            addRecipeRow();
        }
    } else {
        title.innerHTML = '<i class="fas fa-cube text-violet-500 mr-2"></i> Yeni Çanta Reçetesi Oluştur';
        form.action = '<?= site_url("craft/product_create") ?>';
        form.reset();
        document.getElementById('prod_margin').value = '50';
        addRecipeRow(); // Add one empty row
    }
    document.getElementById('newProductModal').classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
