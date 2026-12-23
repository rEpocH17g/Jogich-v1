<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Floral / Soft Background Accents for the Craft Module -->
<div class="fixed top-0 left-0 w-full h-full pointer-events-none z-[-1] overflow-hidden">
    <div class="absolute -top-[10%] -left-[10%] w-[500px] h-[500px] rounded-full bg-pink-200/40 mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
    <div class="absolute -bottom-[10%] -right-[10%] w-[600px] h-[600px] rounded-full bg-emerald-200/40 mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
    
    <div class="absolute top-0 right-0 opacity-20 pointer-events-none transform scale-75 origin-top-right">
        <svg width="400" height="400" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 0 C60 20, 80 40, 100 50 C80 60, 60 80, 50 100 C40 80, 20 60, 0 50 C20 40, 40 20, 50 0 Z" fill="#ec4899" />
            <circle cx="50" cy="50" r="10" fill="#10b981"/>
        </svg>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
        <div class="relative">
            <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-rose-400 font-['Playfair_Display']">
                <i class="fas fa-boxes mr-2 text-pink-400"></i> Envanter ve Malzemeler
            </h2>
            <p class="text-gray-500 font-medium mt-1 ml-11">Stok takibi ve maliyetler</p>
        </div>
        <div>
            <button onclick="openMaterialModal()" 
                    class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-pink-400 to-rose-400 border border-transparent rounded-full hover:from-pink-500 hover:to-rose-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-400 shadow-lg shadow-pink-200/50">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Yeni Malzeme Ekle
            </button>
        </div>
    </div>

    <!-- Malzemeler (Materials) Card - Full Width -->
    <div class="bg-white/60 backdrop-blur-xl border border-white/80 shadow-2xl shadow-emerald-100/50 rounded-3xl p-6 relative overflow-hidden h-full">
        <div class="absolute bottom-0 right-0 w-40 h-40 bg-gradient-to-tl from-emerald-200/40 to-transparent rounded-tl-full -z-10 pointer-events-none"></div>

        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center border-b border-emerald-100 pb-4 font-['Nunito']">
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-500 flex items-center justify-center mr-3">
                <i class="fas fa-box-open"></i>
            </div>
            Stoktaki Malzemeler
        </h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-100 text-gray-500 text-sm tracking-wider uppercase font-semibold">
                        <th class="pb-4 pl-2">Görsel</th>
                        <th class="pb-4">Malzeme Adı</th>
                        <th class="pb-4">Tedarikçi Bilgileri</th>
                        <th class="pb-4">Birim Fiyat</th>
                        <th class="pb-4 text-right">Mevcut Stok</th>
                        <th class="pb-4 text-right pr-2">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php if(empty($materials)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fas fa-boxes text-4xl mb-3 opacity-30"></i>
                                <p>Depoda malzeme bulunmuyor.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach($materials as $mat): ?>
                    <?php 
                        $mat_json = htmlspecialchars(json_encode([
                            'id' => $mat->id,
                            'name' => $mat->name,
                            'stock' => $mat->stock,
                            'unit' => $mat->unit,
                            'price' => $mat->price,
                            'supplier_name' => $mat->supplier_name,
                            'supplier_phone' => $mat->supplier_phone,
                            'supplier_link' => $mat->supplier_link
                        ]), ENT_QUOTES);
                    ?>
                        <tr class="border-b border-gray-50/50 hover:bg-white/40 transition-colors group">
                            <td class="py-4 pl-2">
                                <?php if($mat->photo_url): ?>
                                    <img src="<?= base_url(htmlspecialchars($mat->photo_url)) ?>" alt="" class="w-12 h-12 rounded-xl object-cover shadow-sm ring-2 ring-white">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-400 ring-2 ring-white shadow-sm">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 font-bold text-gray-800">
                                <?= htmlspecialchars($mat->name) ?>
                            </td>
                            <td class="py-4 text-sm text-gray-500">
                                <?php if($mat->supplier_name): ?>
                                    <div class="font-bold text-gray-700"><?= htmlspecialchars($mat->supplier_name) ?></div>
                                <?php else: ?>
                                    <div class="italic">-</div>
                                <?php endif; ?>
                                <?php if($mat->supplier_phone): ?>
                                    <div class="text-xs mt-0.5"><i class="fas fa-phone mr-1 text-emerald-400"></i><?= htmlspecialchars($mat->supplier_phone) ?></div>
                                <?php endif; ?>
                                <?php if($mat->supplier_link): ?>
                                    <div class="text-xs mt-0.5"><i class="fas fa-link mr-1 text-emerald-400"></i><a href="<?= htmlspecialchars($mat->supplier_link) ?>" target="_blank" class="text-emerald-600 hover:underline">Bağlantıya Git</a></div>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 font-semibold text-emerald-600">
                                <?= number_format($mat->price, 2) ?> ₺ <span class="text-xs text-gray-400 font-normal">/ <?= htmlspecialchars($mat->unit) ?></span>
                            </td>
                            <td class="py-4 text-right">
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold shadow-inner 
                                    <?= $mat->stock < 10 ? 'bg-rose-100 text-rose-600 ring-1 ring-rose-200' : 'bg-emerald-100 text-emerald-600 ring-1 ring-emerald-200' ?>">
                                    <?php if($mat->stock < 10): ?>
                                        <i class="fas fa-exclamation-triangle mr-1.5 text-xs"></i>
                                    <?php else: ?>
                                        <i class="fas fa-check-circle mr-1.5 text-xs"></i>
                                    <?php endif; ?>
                                    <?= number_format($mat->stock, 2) ?> <?= htmlspecialchars($mat->unit) ?>
                                </div>
                            </td>
                            <td class="py-4 text-right pr-2">
                                <button onclick="openMaterialModal(<?= $mat_json ?>)" class="text-blue-500 hover:text-blue-700 mr-2" title="Düzenle">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= site_url('craft/material_delete/' . $mat->id) ?>" onclick="return confirm('Emin misiniz?')" class="text-red-500 hover:text-red-700" title="Sil">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==============================================
     MODAL: Yeni Malzeme (Tailwind)
     ============================================== -->
<div id="newMaterialModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    
    <!-- Modal Background -->
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('newMaterialModal')"></div>

    <!-- Center trick -->
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

    <!-- Modal Panel -->
    <div class="inline-block align-bottom bg-white/90 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
      <form id="materialForm" action="<?= site_url('craft/material_create') ?>" method="post" enctype="multipart/form-data">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          
          <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5 flex justify-between items-center">
            <h5 id="materialModalTitle" class="font-bold text-gray-800 font-['Nunito'] text-xl">
                <i class="fas fa-box-open text-emerald-400 mr-2"></i> Yeni Malzeme Stoğu Ekle
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('newMaterialModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
          </div>
          
          <div class="px-6 py-6 space-y-6">
              
              <!-- Malzeme Bilgileri -->
              <div class="bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100/50">
                  <h6 class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-3"><i class="fas fa-tag mr-1"></i> Temel Bilgiler</h6>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Malzeme Adı <span class="text-emerald-500">*</span></label>
                          <input type="text" name="name" id="mat_name" placeholder="Örn: Siyah Makrome İpi" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400 outline-none" required>
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Görsel (Dosya Yükle)</label>
                          <input type="file" name="photo" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400 outline-none">
                      </div>
                  </div>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Birim Fiyatı (₺) <span class="text-emerald-500">*</span></label>
                          <input type="number" step="0.01" name="price" id="mat_price" placeholder="0.00" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400 outline-none" required>
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Başlangıç Stoğu</label>
                          <input type="number" step="0.01" name="stock" id="mat_stock" value="0" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400 outline-none">
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Ölçü Birimi</label>
                          <select name="unit" id="mat_unit" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400 outline-none">
                              <option value="adet">Adet</option>
                              <option value="metre">Metre</option>
                              <option value="gram">Gram</option>
                              <option value="kutu">Kutu</option>
                          </select>
                      </div>
                  </div>
              </div>

              <!-- Tedarikçi Bilgileri -->
              <div class="bg-gray-50/80 p-4 rounded-2xl border border-gray-100">
                  <h6 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3"><i class="fas fa-truck mr-1"></i> Tedarikçi Detayları (Opsiyonel)</h6>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div>
                          <label class="block text-xs font-bold text-gray-600 mb-1">Firma / Kişi Adı</label>
                          <input type="text" name="supplier_name" id="mat_supplier_name" placeholder="Firma adı" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-gray-200 outline-none">
                      </div>
                      <div>
                          <label class="block text-xs font-bold text-gray-600 mb-1">Telefon / WP</label>
                          <input type="text" name="supplier_phone" id="mat_supplier_phone" placeholder="05xx..." class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-gray-200 outline-none">
                      </div>
                      <div>
                          <label class="block text-xs font-bold text-gray-600 mb-1">Satış Linki / Site</label>
                          <input type="url" name="supplier_link" id="mat_supplier_link" placeholder="https://..." class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-gray-200 outline-none">
                      </div>
                  </div>
              </div>

          </div>
          
          <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-200 transition-colors" onclick="closeModal('newMaterialModal')">İptal</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-gradient-to-r from-emerald-400 to-teal-500 hover:from-emerald-500 hover:to-teal-600 shadow-lg shadow-emerald-200 transition-all">Kaydet</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function openMaterialModal(data = null) {
    var title = document.getElementById('materialModalTitle');
    var form = document.getElementById('materialForm');
    if(data) {
        title.innerHTML = '<i class="fas fa-edit text-emerald-400 mr-2"></i> Malzeme Düzenle';
        form.action = '<?= site_url("craft/material_update/") ?>' + data.id;
        document.getElementById('mat_name').value = data.name || '';
        document.getElementById('mat_price').value = data.price || '';
        document.getElementById('mat_stock').value = data.stock || '';
        document.getElementById('mat_unit').value = data.unit || 'adet';
        document.getElementById('mat_supplier_name').value = data.supplier_name || '';
        document.getElementById('mat_supplier_phone').value = data.supplier_phone || '';
        document.getElementById('mat_supplier_link').value = data.supplier_link || '';
    } else {
        title.innerHTML = '<i class="fas fa-box-open text-emerald-400 mr-2"></i> Yeni Malzeme Stoğu Ekle';
        form.action = '<?= site_url("craft/material_create") ?>';
        form.reset();
        document.getElementById('mat_unit').value = 'adet';
    }
    document.getElementById('newMaterialModal').classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
