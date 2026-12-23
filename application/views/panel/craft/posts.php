<div class="px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 font-['Playfair_Display'] tracking-wide">
                Post Takvimi
            </h2>
            <p class="text-gray-500 font-medium mt-1">Sosyal medya içerik planlaması ve Kanban tablosu</p>
        </div>
        <div>
            <button onclick="openModal('newPostModal')" 
                    class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-gradient-to-r from-fuchsia-400 to-purple-500 border border-transparent rounded-full hover:from-fuchsia-500 hover:to-purple-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-fuchsia-400 shadow-lg shadow-fuchsia-200/50">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Yeni İçerik Ekle
            </button>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <?php 
        $statuses = [
            'idea' => ['title' => 'Fikirler', 'color' => 'gray', 'icon' => 'fa-lightbulb'],
            'preparing' => ['title' => 'Hazırlanıyor', 'color' => 'blue', 'icon' => 'fa-spinner'],
            'published' => ['title' => 'Yayınlandı', 'color' => 'emerald', 'icon' => 'fa-check-circle']
        ];
        foreach($statuses as $status_key => $status_info):
            $column_posts = array_filter($posts, function($p) use ($status_key) { return $p->status == $status_key; });
        ?>
        <div class="bg-gray-50/50 backdrop-blur-sm rounded-3xl p-4 border border-gray-100 flex flex-col h-full min-h-[500px]">
            <div class="flex items-center justify-between mb-4 px-2">
                <h3 class="font-bold text-gray-700 uppercase tracking-wider text-sm flex items-center gap-2">
                    <i class="fas <?= $status_info['icon'] ?> text-<?= $status_info['color'] ?>-500"></i> <?= $status_info['title'] ?>
                </h3>
                <span class="bg-gray-200 text-gray-600 font-bold px-2 py-1 rounded-lg text-xs"><?= count($column_posts) ?></span>
            </div>
            
            <div class="flex-1 space-y-4">
                <?php foreach($column_posts as $post): ?>
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group relative">
                    <div class="flex justify-between items-start mb-2">
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-fuchsia-600 bg-fuchsia-50 px-2 py-1 rounded-md">
                            <i class="fab fa-<?= strtolower($post->platform) ?>"></i> <?= htmlspecialchars($post->platform) ?>
                        </span>
                        
                        <!-- Durum Değiştirme Menüsü -->
                        <div class="relative">
                            <button onclick="toggleDropdown('dropdown-<?= $post->id ?>')" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div id="dropdown-<?= $post->id ?>" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-100 z-10 py-1">
                                <?php foreach($statuses as $sk => $si): ?>
                                    <?php if($sk != $post->status): ?>
                                    <button onclick="changePostStatus(<?= $post->id ?>, '<?= $sk ?>')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                        <i class="fas <?= $si['icon'] ?> w-4"></i> <?= $si['title'] ?> Yap
                                    </button>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="font-bold text-gray-800 mb-1 leading-snug"><?= htmlspecialchars($post->title) ?></h4>
                    <?php if($post->description): ?>
                    <p class="text-xs text-gray-500 mb-3 line-clamp-2"><?= htmlspecialchars($post->description) ?></p>
                    <?php endif; ?>
                    
                    <?php if($post->post_date): ?>
                    <div class="flex items-center text-xs font-semibold text-gray-400">
                        <i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y H:i', strtotime($post->post_date)) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($column_posts)): ?>
                <div class="border-2 border-dashed border-gray-200 rounded-2xl h-24 flex items-center justify-center text-gray-400 text-sm font-medium">
                    Boş
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</div>

<!-- ==============================================
     MODAL: Yeni İçerik Ekle
     ============================================== -->
<div id="newPostModal" class="hidden fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal('newPostModal')"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white/90 backdrop-blur-xl border border-white/50 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
      <form action="<?= site_url('craft/post_create') ?>" method="post">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          
          <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-5 flex justify-between items-center">
            <h5 class="font-bold text-gray-800 font-['Nunito'] text-xl">
                <i class="fas fa-camera-retro text-fuchsia-500 mr-2"></i> Yeni İçerik Planla
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 focus:outline-none" onclick="closeModal('newPostModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
          </div>
          
          <div class="px-6 py-6 space-y-5">
              
              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">İçerik Başlığı <span class="text-fuchsia-500">*</span></label>
                  <input type="text" name="title" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none" required placeholder="Örn: Yeni Model Çanta Çekimi">
              </div>

              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Platform</label>
                  <select name="platform" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none">
                      <option value="instagram">Instagram</option>
                      <option value="tiktok">TikTok</option>
                      <option value="youtube">YouTube</option>
                      <option value="facebook">Facebook</option>
                      <option value="twitter">X (Twitter)</option>
                  </select>
              </div>

              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Planlanan Tarih ve Saat</label>
                  <input type="datetime-local" name="post_date" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none">
              </div>

              <div>
                  <label class="block text-sm font-bold text-gray-700 mb-1">Açıklama / Fikir Notları</label>
                  <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-fuchsia-200 outline-none" placeholder="İçerik detayı, hashtagler vb."></textarea>
              </div>
              
          </div>
          
          <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 flex justify-end gap-3">
            <button type="button" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-200 transition-colors" onclick="closeModal('newPostModal')">İptal</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-gradient-to-r from-fuchsia-500 to-purple-500 hover:from-fuchsia-600 hover:to-purple-600 shadow-lg shadow-fuchsia-200 transition-all">Kaydet</button>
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

function toggleDropdown(id) {
    // Close all other dropdowns
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        if(el.id !== id) el.classList.add('hidden');
    });
    
    var dropdown = document.getElementById(id);
    if(dropdown.classList.contains('hidden')) {
        dropdown.classList.remove('hidden');
    } else {
        dropdown.classList.add('hidden');
    }
}

// Close dropdowns when clicking outside
window.addEventListener('click', function(e) {
    if (!e.target.closest('.relative')) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
            el.classList.add('hidden');
        });
    }
});

function changePostStatus(id, newStatus) {
    var formData = new FormData();
    formData.append('<?= $this->security->get_csrf_token_name() ?>', '<?= $this->security->get_csrf_hash() ?>');
    formData.append('id', id);
    formData.append('status', newStatus);

    fetch('<?= site_url("craft/post_update_status") ?>', {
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
</script>
