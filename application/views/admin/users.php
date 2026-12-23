<?php defined('BASEPATH') OR exit; ?>

<!-- Başlık + Ekle Butonu -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div style="display:flex;align-items:center;gap:.6rem;">
        <i class="fas fa-users" style="color:var(--admin-accent);font-size:1rem;"></i>
        <h2 style="font-size:.95rem;font-weight:600;color:var(--admin-text);margin:0;">
            Kullanıcılar
            <span style="margin-left:.4rem;font-size:.75rem;font-weight:400;color:var(--admin-muted);">
                (<?= count($users) ?> kişi)
            </span>
        </h2>
    </div>
    <button id="btn-open-add-user"
            onclick="document.getElementById('modal-add-user').classList.add('active')"
            style="display:flex;align-items:center;gap:.45rem;padding:.5rem 1.1rem;
                   background:var(--admin-accent);color:#fff;border:none;border-radius:var(--radius-sm);
                   font-size:.82rem;font-weight:600;cursor:pointer;transition:opacity .2s;"
            onmouseover="this.style.opacity='.82'" onmouseout="this.style.opacity='1'">
        <i class="fas fa-user-plus"></i> Ekle
    </button>
</div>

<!-- Kullanıcı Listesi -->
<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>Kullanıcı Adı</th>
                    <th>E-posta</th>
                    <th>Rol</th>
                    <th>Kayıt Tarihi</th>
                    <th style="text-align:right;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u->id ?></td>
                <td>
                    <?php
                        $full = trim(htmlspecialchars($u->first_name ?? '') . ' ' . htmlspecialchars($u->last_name ?? ''));
                        echo $full ?: '<span style="color:var(--admin-muted);font-size:.78rem;">—</span>';
                    ?>
                </td>
                <td><?= htmlspecialchars($u->nickname ?? '-') ?></td>
                <td><?= htmlspecialchars($u->email) ?></td>
                <td>
                    <span class="badge-role <?= $u->role === 'admin' ? 'admin' : 'user' ?>">
                        <?= htmlspecialchars($u->role) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($u->created_at) ?></td>
                <td style="text-align:right;">
                    <button class="ju-btn-ghost" style="padding:.2rem .5rem; font-size:.75rem;" title="Düzenle" 
                            onclick="openEditUserModal(<?= $u->id ?>, '<?= htmlspecialchars($u->first_name ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($u->last_name ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($u->nickname ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($u->email, ENT_QUOTES) ?>', '<?= htmlspecialchars($u->role, ENT_QUOTES) ?>')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <?php if ($u->id > 3): ?>
                    <button class="ju-btn-ghost" style="padding:.2rem .5rem; font-size:.75rem; color:var(--admin-danger); border-color:var(--admin-danger);" title="Sil" 
                            onclick="if(confirm('Kullanıcıyı silmek istediğinize emin misiniz?')) window.location.href='<?= site_url("admin/delete_user/{$u->id}") ?>'">
                        <i class="fas fa-trash"></i>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--admin-muted);padding:2rem;">Kayıt bulunamadı.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ========== KULLANICI EKLE MODAL ========== -->
<div id="modal-add-user" class="ju-modal-backdrop" onclick="if(event.target===this)closeAddUserModal()">
    <div class="ju-modal">
        <div class="ju-modal-header">
            <span><i class="fas fa-user-plus" style="margin-right:.4rem;"></i>Yeni Kullanıcı Ekle</span>
            <button class="ju-modal-close" onclick="closeAddUserModal()" title="Kapat">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="post" action="<?= site_url('admin/create_user') ?>" id="form-add-user" novalidate>
            <div class="ju-modal-body">

                <div class="ju-field-row">
                    <div class="ju-field">
                        <label for="mu_first_name">İsim</label>
                        <input type="text" id="mu_first_name" name="first_name"
                               placeholder="İsim" autocomplete="off">
                    </div>
                    <div class="ju-field">
                        <label for="mu_last_name">Soyisim</label>
                        <input type="text" id="mu_last_name" name="last_name"
                               placeholder="Soyisim" autocomplete="off">
                    </div>
                </div>

                <div class="ju-field">
                    <label for="mu_nickname">Kullanıcı Adı (Nickname)</label>
                    <input type="text" id="mu_nickname" name="nickname"
                           placeholder="Kullanıcı Adı" autocomplete="off">
                </div>

                <div class="ju-field">
                    <label for="mu_email">E-posta <span class="ju-required">*</span></label>
                    <input type="email" id="mu_email" name="email" required
                           placeholder="ornek@domain.com" autocomplete="off">
                </div>

                <div class="ju-field">
                    <label for="mu_password">Şifre <span class="ju-required">*</span></label>
                    <div style="position:relative;">
                        <input type="password" id="mu_password" name="password" required
                               placeholder="Şifre" autocomplete="new-password"
                               style="width:100%;padding-right:2.5rem;">
                        <button type="button" onclick="togglePw()"
                                style="position:absolute;right:.7rem;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;color:var(--admin-muted);font-size:.9rem;padding:0;">
                            <i id="pw-eye" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="ju-field">
                    <label for="mu_role">Rol <span class="ju-required">*</span></label>
                    <select id="mu_role" name="role" required>
                        <option value="">— Rol seçin —</option>
                        <option value="admin">admin</option>
                        <option value="user_a">user_a</option>
                        <option value="user_b">user_b</option>
                    </select>
                </div>

            </div><!-- /body -->

            <div class="ju-modal-footer">
                <button type="button" class="ju-btn-ghost" onclick="closeAddUserModal()">İptal</button>
                <button type="submit" class="ju-btn-primary" id="btn-submit-user">
                    <i class="fas fa-check"></i> Kullanıcı Oluştur
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========== KULLANICI DÜZENLE MODAL ========== -->
<div id="modal-edit-user" class="ju-modal-backdrop" onclick="if(event.target===this)closeEditUserModal()">
    <div class="ju-modal">
        <div class="ju-modal-header">
            <span><i class="fas fa-user-edit" style="margin-right:.4rem;"></i>Kullanıcı Düzenle</span>
            <button class="ju-modal-close" onclick="closeEditUserModal()" title="Kapat">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="post" action="<?= site_url('admin/edit_user') ?>" id="form-edit-user" novalidate>
            <input type="hidden" id="eu_id" name="id">
            <div class="ju-modal-body">

                <div class="ju-field-row">
                    <div class="ju-field">
                        <label for="eu_first_name">İsim</label>
                        <input type="text" id="eu_first_name" name="first_name"
                               placeholder="İsim" autocomplete="off">
                    </div>
                    <div class="ju-field">
                        <label for="eu_last_name">Soyisim</label>
                        <input type="text" id="eu_last_name" name="last_name"
                               placeholder="Soyisim" autocomplete="off">
                    </div>
                </div>

                <div class="ju-field">
                    <label for="eu_nickname">Kullanıcı Adı (Nickname)</label>
                    <input type="text" id="eu_nickname" name="nickname"
                           placeholder="Kullanıcı Adı" autocomplete="off">
                </div>

                <div class="ju-field">
                    <label for="eu_email">E-posta <span class="ju-required">*</span></label>
                    <input type="email" id="eu_email" name="email" required
                           placeholder="ornek@domain.com" autocomplete="off">
                </div>

                <div class="ju-field">
                    <label for="eu_password">Şifre (Değiştirmek istemiyorsanız boş bırakın)</label>
                    <div style="position:relative;">
                        <input type="password" id="eu_password" name="password"
                               placeholder="Yeni Şifre" autocomplete="new-password"
                               style="width:100%;padding-right:2.5rem;">
                        <button type="button" onclick="toggleEditPw()"
                                style="position:absolute;right:.7rem;top:50%;transform:translateY(-50%);
                                       background:none;border:none;cursor:pointer;color:var(--admin-muted);font-size:.9rem;padding:0;">
                            <i id="eu-pw-eye" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="ju-field">
                    <label for="eu_role">Rol <span class="ju-required">*</span></label>
                    <select id="eu_role" name="role" required>
                        <option value="admin">admin</option>
                        <option value="user_a">user_a</option>
                        <option value="user_b">user_b</option>
                    </select>
                </div>

            </div><!-- /body -->

            <div class="ju-modal-footer">
                <button type="button" class="ju-btn-ghost" onclick="closeEditUserModal()">İptal</button>
                <button type="submit" class="ju-btn-primary">
                    <i class="fas fa-save"></i> Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Stilleri -->
<style>
.ju-modal-backdrop {
    display: none;
    position: fixed; inset: 0;
    background: rgba(15,17,35,.55);
    backdrop-filter: blur(4px);
    z-index: 9000;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    animation: juFadeIn .18s ease;
}
.ju-modal-backdrop.active { display: flex; }

@keyframes juFadeIn  { from { opacity:0; } to { opacity:1; } }
@keyframes juSlideUp { from { opacity:0; transform:translateY(20px) scale(.97); } to { opacity:1; transform:none; } }

.ju-modal {
    background: #fff;
    border-radius: 18px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 60px rgba(0,0,0,.18);
    animation: juSlideUp .22s cubic-bezier(.34,1.56,.64,1);
    overflow: hidden;
}

.ju-modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.1rem 1.4rem;
    border-bottom: 1px solid var(--admin-border);
    font-size: .88rem; font-weight: 600; color: var(--admin-text);
}
.ju-modal-close {
    background: none; border: none; cursor: pointer;
    color: var(--admin-muted); font-size: .95rem; padding: .2rem .4rem;
    border-radius: 6px; transition: background .15s;
}
.ju-modal-close:hover { background: var(--admin-border-light); color: var(--admin-danger); }

.ju-modal-body {
    padding: 1.4rem;
    display: flex; flex-direction: column; gap: 1rem;
}

.ju-field-row {
    display: flex; gap: .75rem;
}
.ju-field-row .ju-field { flex: 1; }

.ju-field {
    display: flex; flex-direction: column; gap: .3rem;
}
.ju-field label {
    font-size: .74rem; font-weight: 500; color: var(--admin-muted);
}
.ju-required { color: var(--admin-danger); }

.ju-field input,
.ju-field select {
    width: 100%;
    padding: .58rem .9rem;
    border: 1.5px solid var(--admin-border);
    border-radius: var(--radius-sm);
    font-size: .85rem;
    color: var(--admin-text);
    background: #fff;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    font-family: inherit;
}
.ju-field input:focus,
.ju-field select:focus {
    border-color: var(--admin-accent);
    box-shadow: 0 0 0 3px rgba(99,102,241,.1);
}

.ju-modal-footer {
    display: flex; justify-content: flex-end; gap: .6rem;
    padding: 1rem 1.4rem;
    border-top: 1px solid var(--admin-border);
    background: var(--admin-border-light);
}

.ju-btn-ghost {
    padding: .52rem 1.1rem; border-radius: var(--radius-sm);
    border: 1.5px solid var(--admin-border);
    background: #fff; color: var(--admin-text);
    font-size: .83rem; font-weight: 500; cursor: pointer;
    transition: border-color .2s;
}
.ju-btn-ghost:hover { border-color: var(--admin-muted); }

.ju-btn-primary {
    display: flex; align-items: center; gap: .4rem;
    padding: .52rem 1.2rem; border-radius: var(--radius-sm);
    border: none; background: var(--admin-accent); color: #fff;
    font-size: .83rem; font-weight: 600; cursor: pointer;
    transition: opacity .2s;
}
.ju-btn-primary:hover { opacity: .85; }
</style>

<script>
function closeAddUserModal() {
    document.getElementById('modal-add-user').classList.remove('active');
    document.getElementById('form-add-user').reset();
}

function togglePw() {
    const inp = document.getElementById('mu_password');
    const eye = document.getElementById('pw-eye');
    if (inp.type === 'password') {
        inp.type = 'text';
        eye.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        eye.className = 'fas fa-eye';
    }
}

function openEditUserModal(id, firstName, lastName, nickname, email, role) {
    document.getElementById('eu_id').value = id;
    document.getElementById('eu_first_name').value = firstName;
    document.getElementById('eu_last_name').value = lastName;
    document.getElementById('eu_nickname').value = nickname;
    document.getElementById('eu_email').value = email;
    document.getElementById('eu_role').value = role;
    document.getElementById('eu_password').value = '';
    
    document.getElementById('modal-edit-user').classList.add('active');
}

function closeEditUserModal() {
    document.getElementById('modal-edit-user').classList.remove('active');
    document.getElementById('form-edit-user').reset();
}

function toggleEditPw() {
    const inp = document.getElementById('eu_password');
    const eye = document.getElementById('eu-pw-eye');
    if (inp.type === 'password') {
        inp.type = 'text';
        eye.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        eye.className = 'fas fa-eye';
    }
}

// Flash error varsa modal'ı otomatik aç (ör: email zaten var)
<?php if ($this->session->flashdata('error') && $this->session->flashdata('modal_reopen')): ?>
document.getElementById('modal-add-user').classList.add('active');
<?php endif; ?>
</script>
