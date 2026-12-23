<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogich — Giriş Yap</title>
    <meta name="description" content="Jogich ERP platformuna giriş yapın">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #0b0f19;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            color: #e2e8f0;
        }

        /* ── Ambient Background ── */
        .login-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .login-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 50% 40% at 20% 20%, rgba(99, 102, 241, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 50% at 80% 80%, rgba(6, 182, 212, 0.06) 0%, transparent 60%),
                radial-gradient(ellipse 60% 30% at 60% 10%, rgba(139, 92, 246, 0.05) 0%, transparent 50%);
        }

        /* Grid pattern */
        .login-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── Floating Orbs ── */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.35;
            animation: float 8s ease-in-out infinite;
        }

        .orb-1 {
            width: 300px; height: 300px;
            background: rgba(99, 102, 241, 0.15);
            top: -80px; left: -60px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 250px; height: 250px;
            background: rgba(6, 182, 212, 0.12);
            bottom: -60px; right: -40px;
            animation-delay: 3s;
        }

        .orb-3 {
            width: 200px; height: 200px;
            background: rgba(139, 92, 246, 0.1);
            top: 50%; right: 20%;
            animation-delay: 5s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            33%      { transform: translate(15px, -20px); }
            66%      { transform: translate(-10px, 10px); }
        }

        /* ── Main Container ── */
        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }

        /* ── Login Card ── */
        .login-card {
            background: rgba(15, 20, 35, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 48px 40px;
            animation: cardEnter 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Logo Section ── */
        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            font-size: 2.2rem;
            color: #f8fafc;
            letter-spacing: 2px;
        }

        .login-logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .login-logo p {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 400;
            line-height: 1.5;
        }

        /* ── Form ── */
        .login-form-group {
            margin-bottom: 20px;
        }

        .login-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input-wrap > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.85rem;
            color: #475569;
            transition: color 0.2s ease;
            pointer-events: none;
        }

        .login-input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
            transition: all 0.2s ease;
            outline: none;
        }

        .login-input::placeholder {
            color: #475569;
        }

        .login-input:focus {
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.08);
            background: rgba(15, 23, 42, 0.8);
        }

        .login-input:focus + i,
        .login-input-wrap:focus-within > i {
            color: #6366f1;
        }

        /* Password toggle */
        .login-pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #475569;
            cursor: pointer;
            padding: 4px;
            font-size: 0.9rem;
            transition: color 0.15s ease;
        }

        .login-pwd-toggle:hover { color: #94a3b8; }

        /* ── Submit Button ── */
        .login-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: 0.3px;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .login-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
        }

        .login-submit:active {
            transform: translateY(0);
        }

        .login-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .login-submit.loading {
            color: transparent;
        }

        .login-submit.loading::after {
            content: '';
            position: absolute;
            width: 18px; height: 18px;
            top: 50%; left: 50%;
            margin: -9px 0 0 -9px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Error Message ── */
        .login-error {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: shakeIn 0.4s ease;
        }

        .login-error i {
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        @keyframes shakeIn {
            0%   { transform: translateX(-8px); opacity: 0; }
            25%  { transform: translateX(6px); }
            50%  { transform: translateX(-4px); }
            75%  { transform: translateX(2px); }
            100% { transform: translateX(0); opacity: 1; }
        }

        /* ── Footer ── */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.72rem;
            color: #475569;
        }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .login-card {
                padding: 36px 24px;
                border-radius: 16px;
            }
            .login-logo h1 { font-size: 1.3rem; }
        }

        /* ── Welcome Transition ── */
        .login-card.transitioning {
            animation: cardPulse 0.5s ease;
        }
        @keyframes cardPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); box-shadow: 0 0 30px rgba(99, 102, 241, 0.3); }
            100% { transform: scale(1); }
        }

        .form-content {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .welcome-screen {
            text-align: center;
            padding: 20px 0;
            display: none;
            opacity: 0;
            transform: translateY(10px);
            animation: welcomeFadeIn 0.5s ease forwards;
            animation-delay: 0.1s;
        }

        @keyframes welcomeFadeIn {
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px auto;
            position: relative;
        }
        
        .welcome-icon-wrap::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid #10b981;
            border-top-color: transparent;
            animation: spinCheck 1s ease forwards;
        }
        
        @keyframes spinCheck {
            0% { transform: rotate(0deg); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: rotate(360deg); opacity: 0; }
        }

        .welcome-screen i {
            font-size: 2.2rem;
            color: #10b981;
            filter: drop-shadow(0 0 10px rgba(16, 185, 129, 0.4));
            animation: iconPop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            animation-delay: 0.2s;
            opacity: 0;
            transform: scale(0);
        }
        
        @keyframes iconPop {
            to { opacity: 1; transform: scale(1); }
        }

        .welcome-screen h2 {
            font-size: 1.4rem;
            color: #f8fafc;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .welcome-screen p {
            color: #94a3b8;
            font-size: 0.9rem;
            line-height: 1.5;
        }

    </style>
</head>
<body>

<div class="login-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<div class="login-container">
    <div class="login-card" id="loginCard">
        
        <div id="loginContent" class="form-content">
            <div class="login-logo">
            <div class="login-logo-icon" style="font-weight: 300; font-family: 'Inter', sans-serif;">
                S <i class="fa-solid fa-heart" style="color: #ef4444; font-size: 0.6em; margin: 0 8px; filter: drop-shadow(0 0 8px rgba(239, 68, 68, 0.5));"></i> L
            </div>
            <h1>Jogich</h1>
            <p>Ayrıcalıklı deneyim dünyasına hoş geldiniz</p>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="login-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($this->session->flashdata('error')) ?>
        </div>
        <?php endif; ?>

        <?= form_open('auth/do_login', ['id' => 'loginForm', 'autocomplete' => 'on']) ?>

            <div class="login-form-group">
                <label class="login-label" for="email">E-posta veya Kullanıcı Adı</label>
                <div class="login-input-wrap">
                    <input
                        type="text"
                        id="email"
                        name="email"
                        class="login-input"
                        placeholder="Kullanıcı Adı veya E-posta"
                        autocomplete="username"
                        required
                    >
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="login-form-group">
                <label class="login-label" for="password">Şifre</label>
                <div class="login-input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <i class="fas fa-lock"></i>
                    <button type="button" class="login-pwd-toggle" id="togglePassword" aria-label="Şifreyi göster">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-submit" id="submitBtn">Giriş Yap</button>

        <?= form_close() ?>

        <div class="login-footer">
            © <?= date('Y') ?> Jogich. Tüm hakları saklıdır.
        </div>
        </div> <!-- End of loginContent -->

        <div id="welcomeScreen" class="welcome-screen">
            <div class="welcome-icon-wrap">
                <i class="fas fa-check"></i>
            </div>
            <h2>Kimlik Doğrulandı</h2>
            <p>Hoşgeldin, <strong id="welcomeName" style="color: #6366f1;">Kullanıcı</strong><br>Panele yönlendiriliyorsunuz...</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('loginForm');
    var btn = document.getElementById('submitBtn');
    var toggle = document.getElementById('togglePassword');
    var pwd = document.getElementById('password');

    // Password toggle
    if (toggle && pwd) {
        toggle.addEventListener('click', function() {
            var isHidden = pwd.type === 'password';
            pwd.type = isHidden ? 'text' : 'password';
            toggle.querySelector('i').className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }

    // AJAX Login Handle
    if (form && btn) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            btn.disabled = true;
            btn.classList.add('loading');
            
            // Clear previous JS errors if any
            var existingErr = document.getElementById('js-error');
            if (existingErr) {
                existingErr.remove();
            }

            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Start welcome transition
                    var loginContent = document.getElementById('loginContent');
                    var welcomeScreen = document.getElementById('welcomeScreen');
                    var welcomeName = document.getElementById('welcomeName');
                    var loginCard = document.getElementById('loginCard');
                    
                    loginContent.style.opacity = '0';
                    loginContent.style.transform = 'scale(0.95)';
                    
                    setTimeout(() => {
                        loginContent.style.display = 'none';
                        welcomeName.textContent = data.nickname;
                        welcomeScreen.style.display = 'block';
                        
                        loginCard.classList.add('transitioning');
                        
                        setTimeout(() => {
                            // Fade out the entire login page before redirect
                            document.body.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                            document.body.style.opacity = '0';
                            document.body.style.transform = 'scale(1.02)';
                            
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 400);
                        }, 2200); // Wait ~2 seconds for user to see the welcome screen
                        
                    }, 300); // Match CSS transition time
                    
                } else {
                    // Show error message dynamically
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    
                    var errDiv = document.createElement('div');
                    errDiv.id = 'js-error';
                    errDiv.className = 'login-error';
                    errDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + (data.message || 'Bir hata oluştu.');
                    form.parentNode.insertBefore(errDiv, form);
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.classList.remove('loading');
                var errDiv = document.createElement('div');
                errDiv.id = 'js-error';
                errDiv.className = 'login-error';
                errDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Sunucu ile iletişim kurulamadı.';
                form.parentNode.insertBefore(errDiv, form);
            });
        });
    }
});
</script>

</body>
</html>