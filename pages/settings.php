<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #740938;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: #f8f9fa;
            padding-bottom: 80px;
        }
        
        .app-header {
            background: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .back-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f8f9fa;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .header-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .header-icon {
            color: var(--primary);
        }
        
        .settings-container {
            padding: 1rem;
        }
        
        .settings-section {
            background: white;
            border-radius: 12px;
            padding: 0.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        
        .section-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6c757d;
            padding: 0.5rem 1rem;
            margin-bottom: 0.25rem;
        }
        
        .setting-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-radius: 8px;
        }
        
        .setting-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .setting-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(116, 9, 56, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
        }
        
        .setting-text {
            flex: 1;
        }
        
        .setting-title {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.125rem;
        }
        
        .setting-subtitle {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .toggle-switch {
            position: relative;
            width: 48px;
            height: 28px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 28px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--primary);
        }
        
        input:checked + .slider:before {
            transform: translateX(20px);
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.08);
            z-index: 1000;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.7rem;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-item i {
            font-size: 1.25rem;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <button class="back-btn" onclick="window.location.href='profile.php'">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="header-title">
            <i class="fas fa-cog header-icon"></i>
            Pengaturan
        </h1>
    </header>

    <div class="settings-container">
        <!-- Notifications -->
        <div class="settings-section">
            <div class="section-title">Notifikasi</div>
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Push Notification</div>
                        <div class="setting-subtitle">Terima notifikasi pesanan</div>
                    </div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked onchange="toggleSetting('push')">
                    <span class="slider"></span>
                </label>
            </div>
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Email Notification</div>
                        <div class="setting-subtitle">Terima email promo</div>
                    </div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked onchange="toggleSetting('email')">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <!-- Preferences -->
        <div class="settings-section">
            <div class="section-title">Preferensi</div>
            <div class="setting-item" onclick="changeLang()">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Bahasa</div>
                        <div class="setting-subtitle">Indonesia</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #6c757d;"></i>
            </div>
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-moon"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Dark Mode</div>
                        <div class="setting-subtitle">Tema gelap</div>
                    </div>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" onchange="toggleSetting('dark')">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <!-- Privacy -->
        <div class="settings-section">
            <div class="section-title">Privasi & Keamanan</div>
            <div class="setting-item" onclick="showPrivacy()">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Kebijakan Privasi</div>
                        <div class="setting-subtitle">Lihat kebijakan privasi</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #6c757d;"></i>
            </div>
            <div class="setting-item" onclick="showTerms()">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Syarat & Ketentuan</div>
                        <div class="setting-subtitle">Lihat syarat layanan</div>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #6c757d;"></i>
            </div>
        </div>

        <!-- About -->
        <div class="settings-section">
            <div class="section-title">Tentang</div>
            <div class="setting-item">
                <div class="setting-info">
                    <div class="setting-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="setting-text">
                        <div class="setting-title">Versi Aplikasi</div>
                        <div class="setting-subtitle">v1.0.0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="home.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="special.php" class="nav-item">
            <i class="fas fa-star"></i>
            <span>Promo</span>
        </a>
        <a href="cart.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
        </a>
        <a href="messages.php" class="nav-item">
            <i class="fas fa-comment"></i>
            <span>Chat</span>
        </a>
        <a href="profile.php" class="nav-item active">
            <i class="fas fa-user"></i>
            <span>Akun</span>
        </a>
    </nav>

    <script>
        const showToast = (message) => {
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#27ae60;color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        };
        
        const toggleSetting = (type) => {
            const messages = {
                push: 'Push notification',
                email: 'Email notification',
                dark: 'Dark mode'
            };
            showToast(`${messages[type]} berhasil diubah!`);
        };
        
        const changeLang = () => {
            alert('Pilih Bahasa:\n\n1. Indonesia (Aktif)\n2. English\n3. 日本語');
        };
        
        const showPrivacy = () => {
            alert('Kebijakan Privasi\n\nKami menghargai privasi Anda dan berkomitmen untuk melindungi data pribadi Anda.');
        };
        
        const showTerms = () => {
            alert('Syarat & Ketentuan\n\nDengan menggunakan aplikasi ini, Anda menyetujui syarat dan ketentuan yang berlaku.');
        };
    </script>
</body>
</html>


