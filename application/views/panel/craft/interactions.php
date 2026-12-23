<div class="px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 font-['Playfair_Display'] tracking-wide">
                Müşteri Görüşmeleri
            </h2>
            <p class="text-gray-500 font-medium mt-1">Sosyal medyadan ve mesajlardan gelen taleplerin takibi (CRM)</p>
        </div>
        <div>
            <button onclick="openModal('newInteractionModal')" 
                    class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-emerald-400 to-teal-500 border border-transparent rounded-full hover:from-emerald-500 hover:to-teal-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-400 shadow-lg shadow-emerald-200/50">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Yeni Görüşme Notu
            </button>
        </div>
    </div>

    <!-- Interactions Timeline / Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php if(empty($interactions)): ?>
            <div class="col-span-1 md:col-span-2 xl:col-span-3 bg-white/40 backdrop-blur-md rounded-3xl p-12 text-center border border-white/50 shadow-xl">
                <div class="w-20 h-20 mx-auto bg-emerald-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-3xl text-emerald-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Henüz görüşme notu yok</h3>
                <p class="text-gray-500">Müşterilerinizden gelen mesajları ve talepleri buraya kaydederek takip edebilirsiniz.</p>
            </div>
        <?php else: ?>
            <?php foreach($interactions as $interaction): ?>
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-shadow">
                    
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white bg-gradient-to-br 
                                <?php 
                                    if(strtolower($interaction->channel) == 'instagram') echo 'from-purple-500 to-pink-500';
                                    elseif(strtolower($interaction->channel) == 'whatsapp') echo 'from-emerald-400 to-green-500';
                                    else echo 'from-blue-400 to-indigo-500';
                                ?>">
                                <i class="fab fa-<?= strtolower($interaction->channel) ?> text-lg"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg leading-tight"><?= htmlspecialchars($interaction->customer_name) ?></h3>
                                <p class="text-xs text-gray-400 mt-0.5"><i class="far fa-clock"></i> <?= date('d M Y - H:i', strtotime($interaction->interaction_date)) ?></p>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        <?php 
                        $status_colors = [
                            'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                            'ordered' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            'cancelled' => 'bg-rose-50 text-rose-600 border-rose-100'
                        ];
                        $status_labels = [
                            'pending' => 'Beklemede',
                            'ordered' => 'Sipariş Verdi',
                            'cancelled' => 'İptal / Olumsuz'
                        ];
                        $s_color = $status_colors[$interaction->status] ?? $status_colors['pending'];
                        $s_label = $status_labels[$interaction->status] ?? $status_labels['pending'];
                        ?>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold border <?= $s_color ?>">
                            <?= $s_label ?>
                        </span>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 leading-relaxed italic">"<?= nl2br(htmlspecialchars($interaction->notes)) ?>"</p>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ==============================================
     MODAL: Yeni Görüşme Ekle
     ============================================== -->
<div id="newInteractionModal" class="hidden fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('newInteractionModal')"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white/90 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
      <form action="<?= site_url('craft/interaction_create') ?>" method="post">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          
          <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5 flex justify-between items-center">
            <h5 class="font-bold text-gray-800 font-['Nunito'] text-xl">
                <i class="fas fa-comment-dots text-emerald-500 mr-2"></i> Yeni Görüşme Ekle
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('newInteractionModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
          </div>
          
          <div class="px-6 py-6 space-y-5">
              
              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Müşteri / Kişi Adı <span class="text-emerald-500">*</span></label>
                  <input type="text" name="customer_name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 outline-none" required placeholder="Örn: Ayşe Yılmaz">
              </div>

              <div class="grid grid-cols-2 gap-4">
                  <div>
                      <label class="block text-sm font-bold text-gray-700 mb-1">Kanal</label>
                      <select name="channel" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 outline-none">
                          <option value="instagram">Instagram</option>
                          <option value="whatsapp">WhatsApp</option>
                          <option value="facebook">Facebook</option>
                          <option value="other">Diğer</option>
                      </select>
                  </div>
                  <div>
                      <label class="block text-sm font-bold text-gray-700 mb-1">Durum</label>
                      <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 outline-none">
                          <option value="pending">Beklemede</option>
                          <option value="ordered">Sipariş Verdi</option>
                          <option value="cancelled">İptal / Olumsuz</option>
                      </select>
                  </div>
              </div>

              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Görüşme Tarihi</label>
                  <input type="datetime-local" name="interaction_date" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 outline-none" value="<?= date('Y-m-d\TH:i') ?>">
              </div>

              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Görüşme Notları / Detaylar</label>
                  <textarea name="notes" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-emerald-200 outline-none" placeholder="Ne istediler, bütçeleri ne kadar, hangi çantayı sordular? vb."></textarea>
              </div>
              
          </div>
          
          <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-200 transition-colors" onclick="closeModal('newInteractionModal')">İptal</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 shadow-lg shadow-emerald-200 transition-all">Kaydet</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
