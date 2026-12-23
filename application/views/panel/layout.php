<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogich — <?= isset($title) ? htmlspecialchars($title) : 'Panel' ?></title>
    <?php if ($theme === 'soft'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Dancing+Script:wght@500;600;700&display=swap" rel="stylesheet">
    <?php elseif ($theme === 'hacker'): ?>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <?php elseif ($theme === 'modern'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/' . $theme . '.css') ?>?v=<?= time() ?>">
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
<body class="theme-<?= $theme ?> app-unified page-enter-active">

<!-- Home message overlay -->
<?php if (!empty($home_messages)): ?>
<div id="homeOverlay" class="home-overlay">
    <?php foreach ($home_messages as $hm): ?>
    <p><?= htmlspecialchars($hm->message) ?></p>
    <?php endforeach; ?>
    <button onclick="document.getElementById('homeOverlay').style.display='none'">Kapat</button>
</div>
<?php endif; ?>

<!-- Notification container -->
<div id="notif-container"></div>

<div class="panel-wrapper">
    <!-- Sidebar -->
    <nav class="panel-sidebar">
        <div class="sidebar-brand">
            <?php if ($theme === 'soft'): ?>
            <span class="brand-icon"><i class="fas fa-gem"></i></span> Jogich
            <?php else: ?>
            <span class="neon">&gt;_ Jogich</span>
            <?php endif; ?>
        </div>
        <?php if ($theme === 'soft'): ?>
        <div class="sidebar-user">
            <span class="user-avatar"><?= strtoupper(substr($email ?? 'U', 0, 1)) ?></span>
            <span><?= htmlspecialchars($email ?? '') ?></span>
        </div>
        <?php else: ?>
        <div class="sidebar-user"><?= htmlspecialchars($email ?? '') ?></div>
        <?php endif; ?>

        <div class="sidebar-nav">
            <?php if ($theme === 'soft'): ?>
            <div class="nav-label">Ana Menü</div>
            <?php endif; ?>
            <ul>
                <li><a href="<?= site_url('panel/dashboard') ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="<?= site_url('messages/index') ?>"><i class="fas fa-envelope"></i> Mesajlar <?php if ($unread_count > 0): ?><span class="badge-unread"><?= (int)$unread_count ?></span><?php endif; ?></a></li>
            </ul>
            <?php if ($theme === 'soft'): ?>
            <div class="nav-label">Finans</div>
            <?php endif; ?>
            <ul>
                <li><a href="<?= site_url('accounting/index') ?>"><i class="fas fa-chart-line"></i> Muhasebe</a></li>
                <li><a href="<?= site_url('accounting/categories') ?>"><i class="fas fa-tags"></i> Kategoriler</a></li>
                <li><a href="<?= site_url('accounting/cashboxes') ?>"><i class="fas fa-cash-register"></i> Kasalar</a></li>
                <li><a href="<?= site_url('debts/index') ?>"><i class="fas fa-hand-holding-usd"></i> Borç/Alacak</a></li>
                <li><a href="<?= site_url('goals/index') ?>"><i class="fas fa-bullseye"></i> Hedefler</a></li>
                <li><a href="<?= site_url('shopping/index') ?>"><i class="fas fa-shopping-cart"></i> Alışveriş</a></li>
                <li><a href="<?= site_url('amortization/index') ?>"><i class="fas fa-warehouse"></i> Amortisman</a></li>
            </ul>
            <?php if ($theme === 'soft'): ?>
            <div class="nav-label">Yönetim</div>
            <?php endif; ?>
            <ul>
                <li><a href="<?= site_url('vault/index') ?>"><i class="fas fa-key"></i> Şifre Kasası</a></li>
                <li><a href="<?= site_url('tracker/index') ?>"><i class="fas fa-clock"></i> Takip</a></li>
                <li><a href="<?= site_url('works/index') ?>"><i class="fas fa-briefcase"></i> Projeler</a></li>
                <li><a href="<?= site_url('todos/index') ?>"><i class="fas fa-tasks"></i> Todos</a></li>
                <li><a href="<?= site_url('notes/index') ?>"><i class="fas fa-book"></i> Notlar</a></li>
                <li><a href="<?= site_url('clock') ?>"><i class="fas fa-stopwatch"></i> Saat</a></li>
            </ul>
            <?php if ($role === 'user_b' || $role === 'admin'): ?>
            <?php if ($theme === 'soft'): ?>
            <div class="nav-label">Butik / El İşi</div>
            <?php endif; ?>
            <ul>
                <li><a href="<?= site_url('craft/index') ?>"><i class="fas fa-store"></i> Craft Dashboard</a></li>
                <li><a href="<?= site_url('craft/orders') ?>"><i class="fas fa-shopping-bag"></i> Siparişler</a></li>
                <li><a href="<?= site_url('craft/materials') ?>"><i class="fas fa-boxes"></i> Envanter</a></li>
                <li><a href="<?= site_url('craft/products') ?>"><i class="fas fa-cube"></i> Ürünler</a></li>
                <li><a href="<?= site_url('craft/interactions') ?>"><i class="fas fa-comments"></i> Görüşmeler</a></li>
                <li><a href="<?= site_url('craft/posts') ?>"><i class="fas fa-calendar-alt"></i> Takvim</a></li>
            </ul>
            <?php endif; ?>
            <ul>
                <li><a href="<?= site_url('profile') ?>"><i class="fas fa-user-cog"></i> Profilim</a></li>
                <li class="sidebar-logout"><a href="<?= site_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Çıkış</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="panel-main">
        <div class="panel-topbar">
            <button class="sidebar-toggle" onclick="document.querySelector('.panel-sidebar').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
            <span class="topbar-title"><?= isset($title) ? htmlspecialchars($title) : '' ?></span>
        </div>

        <div class="panel-content">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert-success-custom"><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert-error-custom"><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
            <?php endif; ?>

            <?php $this->load->view($content_view); ?>
        </div>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>var BASE_URL = '<?= base_url() ?>';</script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<script src="<?= base_url('assets/js/notifications.js') ?>"></script>
<?php if (isset($load_deadline) && $load_deadline): ?>
<script src="<?= base_url('assets/js/deadline.js') ?>"></script>
<?php endif; ?>
<script>
// Sidebar scroll positionunu kaydet ve geri yükle
document.addEventListener("DOMContentLoaded", function() {
    const scrollables = ['.panel-sidebar', '.sidebar-nav'];
    scrollables.forEach(selector => {
        const el = document.querySelector(selector);
        if (el) {
            const scrollPos = localStorage.getItem('scrollPos_' + selector);
            if (scrollPos) el.scrollTop = scrollPos;
            
            el.addEventListener('scroll', function() {
                localStorage.setItem('scrollPos_' + selector, el.scrollTop);
            });
        }
    });
});
</script>
</body>
</html>
