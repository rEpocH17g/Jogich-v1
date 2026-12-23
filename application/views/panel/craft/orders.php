<div class="px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 font-['Playfair_Display'] tracking-wide">
                Siparişler & Üretim Takibi
            </h2>
            <p class="text-gray-500 font-medium mt-1">Müşteri siparişleri ve yapay zeka destekli zaman/üretim analizi</p>
        </div>
        <div>
            <button onclick="openModal('newOrderModal')" 
                    class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-blue-400 to-indigo-500 border border-transparent rounded-full hover:from-blue-500 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-400 shadow-lg shadow-blue-200/50">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Yeni Sipariş Al
            </button>
        </div>
    </div>

    <!-- Orders Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <?php if(empty($orders)): ?>
            <div class="col-span-1 xl:col-span-2 bg-white/40 backdrop-blur-md rounded-3xl p-12 text-center border border-white/50 shadow-xl">
                <div class="w-20 h-20 mx-auto bg-blue-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-box-open text-3xl text-blue-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Henüz sipariş yok</h3>
                <p class="text-gray-500">Yeni bir müşteri siparişi ekleyerek üretime başlayın.</p>
            </div>
        <?php else: ?>
            <?php foreach($orders as $o): ?>
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-shadow">
                    
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                                <?= htmlspecialchars($o->customer_name) ?>
                            </h3>
                            <p class="text-gray-400 text-xs mt-1"><i class="far fa-clock"></i> Teslimat: <?= date('d M Y', strtotime($o->deadline)) ?></p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-bold bg-blue-50 text-blue-600 border border-blue-100 shadow-sm">
                                <?= number_format($o->price, 2) ?> ₺
                            </span>
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php foreach($o->items as $item): ?>
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-100 text-xs font-semibold text-gray-600">
                                <?php if($item->photo_url): ?>
                                    <img src="<?= base_url(htmlspecialchars($item->photo_url)) ?>" class="w-5 h-5 rounded-md object-cover">
                                <?php else: ?>
                                    <i class="fas fa-shopping-bag text-gray-400"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($item->product_name) ?> <span class="text-blue-500">x<?= $item->quantity ?></span>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <!-- AI Algorithm Warning -->
                    <?php if($o->required_hours_per_day > 8): ?>
                        <div class="mb-5 bg-rose-50/80 border border-rose-200 rounded-2xl p-4 flex gap-3 items-start shadow-sm">
                            <div class="mt-0.5 text-rose-500"><i class="fas fa-robot text-xl animate-pulse"></i></div>
                            <div>
                                <h4 class="text-sm font-bold text-rose-700">Yapay Zeka Zaman Analizi Uyarısı</h4>
                                <p class="text-xs text-rose-600 mt-1 leading-relaxed">
                                    Siparişi zamanında yetiştirmek için günde ortalama <b><?= $o->required_hours_per_day ?> saat</b> mesai harcamanız gerekiyor. Bu insanüstü bir tempo!
                                </p>
                            </div>
                        </div>
                    <?php elseif($o->required_hours_per_day > 4): ?>
                        <div class="mb-5 bg-amber-50/80 border border-amber-200 rounded-2xl p-4 flex gap-3 items-start shadow-sm">
                            <div class="mt-0.5 text-amber-500"><i class="fas fa-robot text-xl"></i></div>
                            <div>
                                <h4 class="text-sm font-bold text-amber-700">Yoğun Mesai Gereksinimi</h4>
                                <p class="text-xs text-amber-600 mt-1 leading-relaxed">
                                    Teslimata yetişmek için günde <b><?= $o->required_hours_per_day ?> saat</b> çalışmalısınız.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <!-- Zaman Barı -->
                        <div class="bg-gray-50/80 p-3 rounded-2xl border border-gray-100">
                            <div class="flex justify-between text-xs font-bold mb-2">
                                <span class="text-gray-500">Zaman Kullanımı</span>
                                <span class="<?= $o->time_passed_percent > 90 ? 'text-rose-500' : 'text-gray-600' ?>"><?= $o->time_passed_percent ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full <?= $o->time_passed_percent > 90 ? 'bg-rose-400' : ($o->time_passed_percent > 70 ? 'bg-amber-400' : 'bg-gray-400') ?>" style="width: <?= $o->time_passed_percent ?>%"></div>
                            </div>
                        </div>

                        <!-- Üretim İlerleme Barı -->
                        <div class="bg-blue-50/50 p-3 rounded-2xl border border-blue-100">
                            <div class="flex justify-between text-xs font-bold mb-2">
                                <span class="text-blue-600">Üretim İlerlemesi</span>
                                <span class="text-blue-700"><?= $o->progress_percent ?>%</span>
                            </div>
                            <div class="w-full bg-blue-100 rounded-full h-1.5">
                                <div class="bg-blue-500 h-1.5 rounded-full" style="width: <?= $o->progress_percent ?>%"></div>
                            </div>
                            <p class="text-[10px] text-blue-500 text-right mt-1"><?= $o->remaining_hours ?> saatlik iş kaldı</p>
                        </div>
                    </div>

                    <button onclick="openOrderDetailModal(<?= htmlspecialchars(json_encode($o)) ?>)" class="w-full py-2.5 bg-gray-50 hover:bg-blue-50 text-blue-600 font-bold rounded-xl text-sm transition-colors border border-gray-100 hover:border-blue-200 flex items-center justify-center gap-2">
                        <i class="fas fa-list-check"></i> Sipariş Detayları ve Todo Listesi
                    </button>
                    
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ==============================================
     MODAL: Yeni Sipariş Ekle (Çoklu Ürün)
     ============================================== -->
<div id="newOrderModal" class="hidden fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('newOrderModal')"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white/90 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
      <form action="<?= site_url('craft/order_create') ?>" method="post">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          
          <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5 flex justify-between items-center">
            <h5 class="font-bold text-gray-800 font-['Nunito'] text-xl">
                <i class="fas fa-shopping-cart text-blue-500 mr-2"></i> Yeni Müşteri Siparişi
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('newOrderModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
          </div>
          
          <div class="px-6 py-6 space-y-6">
              
              <!-- Müşteri ve Sipariş Tarihleri -->
              <div class="bg-blue-50/30 p-5 rounded-2xl border border-blue-100/50">
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Müşteri Adı <span class="text-blue-500">*</span></label>
                          <input type="text" name="customer_name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-blue-200 outline-none" required placeholder="Örn: Ayşe Yılmaz">
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Sipariş Tarihi</label>
                          <input type="date" name="order_date" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-blue-200 outline-none" value="<?= date('Y-m-d') ?>">
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-gray-700 mb-1">Teslim Tarihi (Deadline) <span class="text-blue-500">*</span></label>
                          <input type="date" name="deadline" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-rose-200 outline-none" required>
                      </div>
                  </div>
              </div>

              <!-- Ürünler (Sepet Mantığı) -->
              <div class="bg-fuchsia-50/30 p-5 rounded-2xl border border-fuchsia-100/50">
                  <div class="flex justify-between items-end mb-4">
                      <div>
                          <h6 class="text-sm font-bold text-fuchsia-600 uppercase tracking-wider"><i class="fas fa-shopping-bag mr-1"></i> Sipariş İçeriği (Çantalar)</h6>
                      </div>
                      <button type="button" class="px-3 py-1.5 bg-white border border-fuchsia-200 text-fuchsia-600 rounded-lg text-sm font-bold shadow-sm hover:bg-fuchsia-50" onclick="addProductRow()">
                          <i class="fas fa-plus"></i> Çanta Ekle
                      </button>
                  </div>
                  
                  <div id="productContainer" class="space-y-3">
                      <!-- Product Row Template -->
                      <div class="product-row flex gap-3 items-center bg-white/80 p-2 rounded-xl border border-fuchsia-100 shadow-sm">
                          <div class="flex-1">
                              <select name="product_ids[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none text-sm" required>
                                  <option value="">Çanta Seçiniz...</option>
                                  <?php foreach($products as $p): ?>
                                      <option value="<?= $p->id ?>"><?= htmlspecialchars($p->name) ?> (Satış: <?= number_format($p->sale_price, 2) ?> ₺)</option>
                                  <?php endforeach; ?>
                              </select>
                          </div>
                          <div class="w-24">
                              <input type="number" min="1" name="quantities[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none text-sm" placeholder="Adet" value="1" required>
                          </div>
                          <button type="button" class="p-2 text-rose-400 hover:text-rose-600" onclick="if(document.querySelectorAll('.product-row').length > 1) this.closest('.product-row').remove()">
                              <i class="fas fa-times"></i>
                          </button>
                      </div>
                  </div>
              </div>

              <!-- Üretim Planı (Todo) -->
              <div class="bg-indigo-50/30 p-5 rounded-2xl border border-indigo-100/50">
                  <div class="flex justify-between items-end mb-4">
                      <div>
                          <h6 class="text-sm font-bold text-indigo-600 uppercase tracking-wider"><i class="fas fa-list-ul mr-1"></i> Üretim Aşamaları (Todo)</h6>
                          <p class="text-xs text-gray-500 mt-1">Bu siparişi yetiştirmek için tüm çantaların üretim adımlarını listeleyin.</p>
                      </div>
                      <button type="button" class="px-3 py-1.5 bg-white border border-indigo-200 text-indigo-600 rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-50" onclick="addTaskRow()">
                          <i class="fas fa-plus"></i> Görev Ekle
                      </button>
                  </div>
                  
                  <div id="taskContainer" class="space-y-3">
                      <!-- Task Row Template -->
                      <div class="task-row flex gap-3 items-center bg-white/80 p-2 rounded-xl border border-indigo-100 shadow-sm">
                          <div class="flex-1">
                              <input type="text" name="task_names[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-indigo-200 outline-none text-sm" placeholder="Örn: Siyah çantanın astarı dikilecek" required>
                          </div>
                          <div class="w-32 relative">
                              <input type="number" step="0.1" name="task_hours[]" class="w-full pl-3 pr-8 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-indigo-200 outline-none text-sm" placeholder="Saat" required>
                              <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-gray-400 text-xs font-bold">s</div>
                          </div>
                          <button type="button" class="p-2 text-rose-400 hover:text-rose-600" onclick="this.closest('.task-row').remove()">
                              <i class="fas fa-times"></i>
                          </button>
                      </div>
                  </div>
              </div>
              
          </div>
          
          <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-200 transition-colors" onclick="closeModal('newOrderModal')">İptal</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 shadow-lg shadow-blue-200 transition-all">Siparişi Kaydet</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- ==============================================
     MODAL: Sipariş Detayı ve Todo Listesi
     ============================================== -->
<div id="orderDetailModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('orderDetailModal')"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

    <div class="inline-block align-bottom bg-white/95 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
        
        <div class="border-b border-gray-100 bg-gray-50/80 px-6 py-5 flex justify-between items-center">
            <h5 class="font-bold text-gray-800 font-['Nunito'] text-xl" id="detailCustomerName">
                Müşteri Detayı
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('orderDetailModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="px-6 py-6 space-y-6">
            
            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <h6 class="text-xs font-bold text-gray-500 uppercase mb-3">Sipariş İçeriği</h6>
                <div id="detailItems" class="flex flex-col gap-2">
                    <!-- Items injected by JS -->
                </div>
            </div>

            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                <h6 class="text-xs font-bold text-blue-600 uppercase mb-3">Üretim Aşamaları (Todo Listesi)</h6>
                <div id="detailTasks" class="space-y-2 max-h-80 overflow-y-auto custom-scrollbar pr-2">
                    <!-- Tasks injected by JS -->
                </div>
            </div>

        </div>

    </div>
  </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

function addProductRow() {
    var row = document.querySelector('.product-row').cloneNode(true);
    row.querySelector('select').value = '';
    row.querySelector('input').value = '1';
    document.getElementById('productContainer').appendChild(row);
}

function addTaskRow() {
    var row = document.querySelector('.task-row').cloneNode(true);
    row.querySelector('input[name="task_names[]"]').value = '';
    row.querySelector('input[name="task_hours[]"]').value = '';
    document.getElementById('taskContainer').appendChild(row);
}

function openOrderDetailModal(order) {
    document.getElementById('detailCustomerName').innerHTML = '<i class="fas fa-user text-blue-500 mr-2"></i> ' + order.customer_name + ' Siparişi';
    
    // Inject Items
    let itemsHtml = '';
    order.items.forEach(item => {
        let img = item.photo_url ? `<img src="<?= base_url() ?>${item.photo_url}" class="w-8 h-8 rounded-lg object-cover">` : `<div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center"><i class="fas fa-bag-shopping text-gray-400 text-xs"></i></div>`;
        itemsHtml += `
            <div class="flex justify-between items-center bg-white p-2 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center gap-3">
                    ${img}
                    <span class="font-bold text-gray-700 text-sm">${item.product_name}</span>
                </div>
                <div class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-lg text-sm">x${item.quantity} Adet</div>
            </div>
        `;
    });
    document.getElementById('detailItems').innerHTML = itemsHtml;

    // Inject Tasks
    let tasksHtml = '';
    order.tasks.forEach(t => {
        let checked = t.is_completed == 1 ? 'checked' : '';
        let labelClass = t.is_completed == 1 ? 'bg-gray-50/50 border-gray-100 opacity-60' : 'bg-white border-gray-200 hover:border-blue-300';
        let textClass = t.is_completed == 1 ? 'text-gray-400 line-through' : 'text-gray-700';
        
        tasksHtml += `
            <div class="flex items-center gap-2 group">
                <label class="flex-1 flex items-center p-3 rounded-xl border ${labelClass} cursor-pointer transition-all">
                    <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-blue-500 focus:ring-blue-400 transition-colors"
                           ${checked}
                           onchange="toggleTask(${t.id}, ${order.id}, this.checked)">
                    <div class="ml-3 flex-1 flex justify-between items-center">
                        <span class="text-sm font-medium ${textClass}">${t.task_name}</span>
                        <span class="text-xs font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">${t.estimated_hours}s</span>
                    </div>
                </label>
                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg text-rose-300 hover:bg-rose-50 hover:text-rose-500 opacity-0 group-hover:opacity-100 transition-all" onclick="deleteTask(${t.id}, ${order.id})">
                    <i class="fas fa-trash-alt text-sm"></i>
                </button>
            </div>
        `;
    });
    if(order.tasks.length === 0) {
        tasksHtml = '<p class="text-xs text-gray-400 text-center py-4">Bu siparişe ait üretim planı (todo) bulunmamaktadır.</p>';
    }
    
    // Add inline form for new task
    tasksHtml += `
        <div class="mt-4 pt-4 border-t border-blue-100/50 flex gap-2">
            <input type="text" id="inlineTaskName" class="flex-1 px-3 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-blue-200 outline-none text-sm" placeholder="Yeni görev...">
            <div class="w-24 relative">
                <input type="number" step="0.1" id="inlineTaskHours" class="w-full pl-3 pr-6 py-2 rounded-lg border border-gray-200 bg-white focus:ring-2 focus:ring-blue-200 outline-none text-sm" placeholder="Saat">
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-gray-400 text-xs">s</div>
            </div>
            <button type="button" onclick="addTaskInline(${order.id})" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded-lg text-sm transition-colors shadow-sm">
                Ekle
            </button>
        </div>
    `;
    
    document.getElementById('detailTasks').innerHTML = tasksHtml;

    openModal('orderDetailModal');
}

function toggleTask(taskId, orderId, isChecked) {
    var status = isChecked ? 1 : 0;
    var formData = new FormData();
    formData.append('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    formData.append('task_id', taskId);
    formData.append('order_id', orderId);
    formData.append('status', status);

    fetch('<?= site_url("craft/toggle_task") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.ok) {
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Durum güncellenirken bir hata oluştu.');
    });
}

function addTaskInline(orderId) {
    var name = document.getElementById('inlineTaskName').value;
    var hours = document.getElementById('inlineTaskHours').value;
    if(!name || !hours) {
        alert('Lütfen görev adı ve saat giriniz.');
        return;
    }
    
    var formData = new FormData();
    formData.append('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    formData.append('order_id', orderId);
    formData.append('task_name', name);
    formData.append('estimated_hours', hours);

    fetch('<?= site_url("craft/order_task_add") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.ok) {
            window.location.reload();
        } else {
            alert('Görev eklenirken bir hata oluştu.');
        }
    });
}

function deleteTask(taskId, orderId) {
    if(!confirm('Bu görevi silmek istediğinize emin misiniz?')) return;
    
    var formData = new FormData();
    formData.append('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    formData.append('task_id', taskId);
    formData.append('order_id', orderId);

    fetch('<?= site_url("craft/order_task_delete") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.ok) {
            window.location.reload();
        } else {
            alert('Görev silinirken bir hata oluştu.');
        }
    });
}
</script>
