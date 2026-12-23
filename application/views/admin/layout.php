<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jogich Admin — Yönetim Paneli">
    <title>Jogich Admin — <?= isset($title) ? htmlspecialchars($title) : '' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Exo+2:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>?v=<?= time() ?>">
    <style>
        /* Smooth Page Entry Animation */
        .page-enter-active {
            animation: pageEntry 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes pageEntry {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.99);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body class="app-unified admin-unified page-enter-active">
<div class="admin-layout">
    <!-- Sidebar -->
    <nav id="sidebar" class="admin-sidebar">
        <div class="admin-brand">
            <i class="fas fa-shield-alt"></i>
            <span>Jogich</span> Admin
        </div>
        <div class="admin-nav">
            <?php
            $current = $this->uri->segment(2) ?: 'dashboard';
            $nav_items = [
                ['url' => 'admin/dashboard',    'icon' => 'fa-tachometer-alt', 'label' => 'Dashboard',    'key' => 'dashboard'],
                ['url' => 'admin/users',        'icon' => 'fa-users',          'label' => 'Kullanıcılar', 'key' => 'users'],
                ['url' => 'admin/transactions', 'icon' => 'fa-exchange-alt',   'label' => 'İşlemler',     'key' => 'transactions'],
                ['url' => 'admin/debts',        'icon' => 'fa-hand-holding-usd','label' => 'Borç/Alacak','key' => 'debts'],
                ['url' => 'admin/vault',        'icon' => 'fa-key',            'label' => 'Şifre Kasası', 'key' => 'vault'],
                ['url' => 'admin/works',        'icon' => 'fa-briefcase',      'label' => 'Projeler',     'key' => 'works'],
                ['url' => 'admin/todos',        'icon' => 'fa-tasks',          'label' => 'Todos',        'key' => 'todos'],
                ['url' => 'admin/messages',     'icon' => 'fa-envelope',       'label' => 'Mesajlar',     'key' => 'messages'],
                ['url' => 'admin/notes',        'icon' => 'fa-book',           'label' => 'Notlar',       'key' => 'notes'],
                ['url' => 'admin/logs',         'icon' => 'fa-list-alt',       'label' => 'Loglar',       'key' => 'logs'],
            ];
            foreach ($nav_items as $item):
            ?>
            <a href="<?= site_url($item['url']) ?>" class="<?= $current === $item['key'] ? 'active' : '' ?>">
                <i class="fas <?= $item['icon'] ?>"></i> <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="admin-sidebar-footer">
            <div><?= htmlspecialchars($email ?? '') ?></div>
            <a href="<?= site_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="admin-main">
        <div class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button id="sidebarToggle" class="admin-btn-sm" style="display:none;background:transparent;border:1px solid var(--border-default);color:var(--text-secondary);padding:8px 10px;border-radius:var(--radius-sm);cursor:pointer;" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><?= isset($title) ? htmlspecialchars($title) : 'Admin Panel' ?></h1>
            </div>
            <div class="user-info"><?= htmlspecialchars($email ?? '') ?></div>
        </div>

        <div style="flex:1;padding:28px 32px;">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert-success-custom"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert-error-custom"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($this->session->flashdata('error')) ?></div>
            <?php endif; ?>

            <?php $this->load->view($content_view); ?>
        </div>
    </div>
</div>

<script>
// Sidebar toggle for mobile
(function() {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    function checkWidth() {
        if (window.innerWidth <= 1024) {
            toggle.style.display = 'flex';
        } else {
            toggle.style.display = 'none';
            sidebar.classList.remove('show');
        }
    }
    
    checkWidth();
    window.addEventListener('resize', checkWidth);
    
    // Close sidebar on overlay click (mobile)
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 1024 && sidebar.classList.contains('show')) {
            if (!sidebar.contains(e.target) && e.target !== toggle && !toggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
})();
</script>
</body>
</html>
