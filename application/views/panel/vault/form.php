<?php defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($vault) && $vault;
$action  = $is_edit ? site_url("vault/edit/{$vault->id}") : site_url('vault/create');
?>
<div class="module-header mb-6">
    <h2 class="text-2xl font-bold"><?= $is_edit ? 'Şifre Düzenle' : 'Yeni Şifre' ?></h2>
</div>

<div class="card-box <?php echo $theme === 'soft' ? 'bg-white/80 border-pink-200' : 'bg-black/50 border-green-500/30 text-green-400'; ?> rounded-2xl p-6 shadow-md max-w-3xl">
    <form method="post" action="<?= $action ?>" class="flex flex-col gap-5">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">Site / Uygulama Adı *</label>
                <input type="text" name="site_name" value="<?= htmlspecialchars($is_edit ? $vault->site_name : '', ENT_QUOTES) ?>" required class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">Site URL</label>
                <input type="url" name="site_url" value="<?= htmlspecialchars($is_edit && $vault->site_url ? $vault->site_url : '', ENT_QUOTES) ?>" class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">Kullanıcı Adı</label>
                <input type="text" name="username" value="<?= htmlspecialchars($is_edit ? $vault->username : '', ENT_QUOTES) ?>" class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">E-posta</label>
                <input type="email" name="email" value="<?= htmlspecialchars($is_edit && isset($vault->email) ? $vault->email : '', ENT_QUOTES) ?>" class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">Şifre <?= $is_edit ? '' : '*' ?></label>
                <div class="flex items-center gap-2">
                    <input type="password" name="password_plain" id="vaultPwd" <?= $is_edit ? '' : 'required' ?> placeholder="<?= $is_edit ? '(değiştirmek için yaz)' : '' ?>" class="flex-1 p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
                    <button type="button" onclick="togglePwd()" class="p-3 bg-gray-100 dark:bg-gray-800 rounded-lg hover:scale-110 transition-transform" title="Göster"><i class="fas fa-eye"></i></button>
                    <button type="button" onclick="genPwd()" class="p-3 bg-gray-100 dark:bg-gray-800 rounded-lg hover:scale-110 transition-transform" title="Şifre Üret"><i class="fas fa-cog"></i></button>
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-bold uppercase opacity-80">Telefon</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($is_edit && isset($vault->phone) ? $vault->phone : '', ENT_QUOTES) ?>" class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all">
            </div>
        </div>

        <div class="flex flex-col gap-1">
            <label class="text-sm font-bold uppercase opacity-80">Açıklama / Not</label>
            <textarea name="description" rows="3" class="p-2.5 rounded-lg border <?php echo $theme === 'soft' ? 'bg-white border-pink-200 focus:border-purple-400' : 'bg-black border-green-700 text-green-400 focus:border-green-400'; ?> outline-none transition-all"><?= htmlspecialchars($is_edit && $vault->description ? $vault->description : '', ENT_QUOTES) ?></textarea>
        </div>

        <div class="flex items-center gap-4 mt-6 pt-4 border-t <?php echo $theme === 'soft' ? 'border-pink-100' : 'border-green-800/50'; ?>">
            <button type="submit" class="px-8 py-3 <?php echo $theme === 'soft' ? 'bg-gradient-to-r from-pink-400 to-purple-400 text-white hover:from-pink-500 hover:to-purple-500' : 'bg-green-600 text-black hover:bg-green-500'; ?> font-bold rounded-full shadow hover:shadow-lg transition-all duration-300">Kaydet</button>
            <a href="<?= site_url('vault') ?>" class="px-8 py-3 <?php echo $theme === 'soft' ? 'bg-white/80 border border-purple-200 text-purple-600 hover:bg-pink-50' : 'border border-green-600 text-green-400 hover:bg-green-900/30'; ?> font-bold rounded-full transition-all duration-300">İptal</a>
        </div>
    </form>
</div>

<script>
function togglePwd() {
    const i = document.getElementById('vaultPwd');
    i.type = i.type === 'password' ? 'text' : 'password';
}
function genPwd() {
    const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    let pwd = '';
    const arr = new Uint8Array(16);
    crypto.getRandomValues(arr);
    arr.forEach(b => { pwd += chars[b % chars.length]; });
    const input = document.getElementById('vaultPwd');
    input.value = pwd;
    input.type  = 'text';
}
</script>
