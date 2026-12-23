<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="module-header d-flex justify-content-between align-items-center">
    <h2 class="text-2xl font-bold">Şifre Kasası</h2>
    <button class="px-5 py-2 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 text-white hover:from-pink-500 hover:to-purple-500' : 'bg-green-500 text-black hover:bg-green-400'; ?> font-bold rounded-full shadow hover:shadow-lg transition-all duration-300" onclick="openModal('modalAddVault')">+ Yeni Ekle</button>
</div>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert-success-bar mb-4"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-4">
<?php if (empty($vaults)): ?>
    <p class="empty-msg col-span-full">Kayıtlı şifre yok.</p>
<?php else: ?>
    <?php foreach ($vaults as $v): ?>
    <div class="card-box flex flex-col gap-2 p-5 <?php echo $theme === 'soft' ? 'bg-white/60 border-pink-200' : 'bg-black/50 border-green-500/30 text-green-400'; ?> rounded-2xl shadow-sm hover:shadow-md transition-all">
        <div class="font-bold text-lg <?php echo $theme === 'soft' ? 'text-purple-900' : 'text-green-300'; ?>"><?= htmlspecialchars($v->site_name, ENT_QUOTES) ?></div>
        <div class="text-sm opacity-70 flex items-center gap-3">
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($v->username, ENT_QUOTES) ?></span>
            <?php if ($v->site_url): ?><a href="<?= htmlspecialchars($v->site_url, ENT_QUOTES) ?>" target="_blank" class="hover:text-blue-500" title="Siteye Git"><i class="fas fa-external-link-alt"></i></a><?php endif; ?>
        </div>
        <div class="flex items-center gap-2 mt-2 p-2 rounded <?php echo $theme === 'soft' ? 'bg-pink-50/50' : 'bg-green-900/20'; ?>">
            <span class="font-mono tracking-widest flex-1" id="pwd-<?= $v->id ?>" data-revealed="0">••••••••</span>
            <button class="hover:scale-110 transition-transform" onclick="revealPassword(<?= $v->id ?>)" title="Göster/Gizle"><i class="fas fa-eye"></i></button>
        </div>
        <?php if ($v->description): ?>
        <div class="text-xs opacity-60 italic mt-2"><?= htmlspecialchars($v->description, ENT_QUOTES) ?></div>
        <?php endif; ?>
        <div class="flex gap-3 mt-4 text-sm font-semibold border-t pt-3 <?php echo $theme === 'soft' ? 'border-pink-100' : 'border-green-800/50'; ?>">
            <a href="<?= site_url("vault/edit/{$v->id}") ?>" class="hover:underline <?php echo $theme === 'soft' ? 'text-blue-500' : 'text-green-400'; ?>"><i class="fas fa-pen"></i> Düzenle</a>
            <a href="<?= site_url("vault/history/{$v->id}") ?>" class="hover:underline <?php echo $theme === 'soft' ? 'text-purple-500' : 'text-yellow-400'; ?>"><i class="fas fa-history"></i> Geçmiş</a>
            <a href="<?= site_url("vault/delete/{$v->id}") ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')" class="hover:underline text-red-500 ml-auto"><i class="fas fa-trash"></i> Sil</a>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<!-- Yeni Ekle Modal -->
<div id="modalAddVault" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
    <div class="<?php echo $theme === 'soft' ? 'bg-white/90 border-pink-200 text-gray-800' : 'bg-gray-900 border-green-500/50 text-green-400'; ?> border rounded-2xl w-full max-w-2xl p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold">Yeni Şifre Ekle</h3>
            <button class="text-2xl hover:scale-110" onclick="closeModal('modalAddVault')">&times;</button>
        </div>
        <form method="post" action="<?= site_url('vault/create') ?>" class="flex flex-col gap-4">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">Site / Uygulama Adı *</label>
                    <input type="text" name="site_name" required class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">Site URL</label>
                    <input type="url" name="site_url" class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">Kullanıcı Adı</label>
                    <input type="text" name="username" class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">E-posta</label>
                    <input type="email" name="email" class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">Şifre *</label>
                    <div class="flex items-center gap-2">
                        <input type="password" name="password_plain" id="vaultPwdNew" required class="flex-1 p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                        <button type="button" onclick="togglePwdNew()" class="p-2 hover:scale-110" title="Göster"><i class="fas fa-eye"></i></button>
                        <button type="button" onclick="genPwdNew()" class="p-2 hover:scale-110" title="Şifre Üret"><i class="fas fa-cog"></i></button>
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-bold uppercase opacity-70">Telefon</label>
                    <input type="text" name="phone" class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400">
                </div>
            </div>

            <div class="flex flex-col gap-1 mt-2">
                <label class="text-xs font-bold uppercase opacity-70">Açıklama / Not</label>
                <textarea name="description" rows="2" class="p-2 rounded border <?php echo $theme === 'soft' ? 'bg-white border-pink-200' : 'bg-black border-green-700 text-green-400'; ?> outline-none focus:border-blue-400"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="submit" class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 text-white' : 'bg-green-600 text-black'; ?> font-bold rounded-full shadow hover:shadow-lg transition-all duration-300">Kaydet</button>
                <button type="button" class="px-6 py-2.5 <?php echo $theme === 'soft' ? 'bg-white/80 border border-purple-200 text-purple-600' : 'border border-green-600 text-green-400'; ?> font-bold rounded-full hover:shadow-md transition-all duration-300" onclick="closeModal('modalAddVault')">İptal</button>
            </div>
        </form>
    </div>
</div>

<script>
const CSRF_NAME  = '<?= $this->security->get_csrf_token_name() ?>';
const CSRF_HASH  = '<?= $this->security->get_csrf_hash() ?>';

function revealPassword(id) {
    const el = document.getElementById('pwd-' + id);
    if (el.dataset.revealed === '1') { el.textContent = '••••••••'; el.dataset.revealed = '0'; return; }
    fetch(BASE_URL + 'vault/show_password/' + id, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: CSRF_NAME + '=' + encodeURIComponent(CSRF_HASH)
    })
    .then(r => r.json())
    .then(d => {
        if (d.password) { el.textContent = d.password; el.dataset.revealed = '1'; }
        else if (d.error) { alert(d.error); }
    });
}

function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.style.overflow=''; }

function togglePwdNew() {
    const i = document.getElementById('vaultPwdNew');
    i.type = i.type === 'password' ? 'text' : 'password';
}
function genPwdNew() {
    const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    let pwd = '';
    const arr = new Uint8Array(16);
    crypto.getRandomValues(arr);
    arr.forEach(b => { pwd += chars[b % chars.length]; });
    const input = document.getElementById('vaultPwdNew');
    input.value = pwd;
    input.type  = 'text';
}
</script>
