<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="panel-section">
    <div class="section-header">
        <h2><i class="fas fa-user-cog"></i> Profilim</h2>
    </div>

    <div class="form-card" style="max-width:480px;">
        <div style="margin-bottom:1.2rem;">
            <label class="form-label">E-posta</label>
            <div class="form-static"><?= htmlspecialchars($user->email ?? '') ?></div>
        </div>
        <div style="margin-bottom:1.2rem;">
            <label class="form-label">Rol</label>
            <div class="form-static"><?= htmlspecialchars($user->role ?? '') ?></div>
        </div>
    </div>

    <div class="form-card" style="max-width:480px; margin-top:1.5rem;">
        <h3 style="margin-bottom:1.2rem;"><i class="fas fa-lock"></i> Şifre Değiştir</h3>
        <?= form_open('profile/update') ?>
            <div class="form-group">
                <label class="form-label">Mevcut Şifre</label>
                <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
            </div>
            <div class="form-group">
                <label class="form-label">Yeni Şifre</label>
                <input type="password" name="new_password" class="form-control" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label">Yeni Şifre (Tekrar)</label>
                <input type="password" name="confirm_password" class="form-control" required autocomplete="new-password">
            </div>
            <div class="form-group" style="margin-top:1.2rem;">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Kaydet</button>
            </div>
        <?= form_close() ?>
    </div>
</div>
