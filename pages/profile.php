<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$username = getUsername();
$email = $_SESSION['email'] ?? 'user@ramenku.com';

// Get user data from database
try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $userData = $stmt->fetch();
    
    if (!$userData) {
        // User not found in database, use session data
        $userData = [
            'id' => getUserId(),
            'username' => $username,
            'email' => $email,
            'phone' => '',
            'address' => '',
            'created_at' => date('Y-m-d'),
            'points' => 0
        ];
    }
    
    $phone = $userData['phone'] ?? '';
    $address = $userData['address'] ?? '';
    $created_at = $userData['created_at'] ?? date('Y-m-d');
    
    // Get user stats
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $userData['id']);
    $stmt->execute();
    $ordersCount = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM favorites WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $userData['id']);
    $stmt->execute();
    $favoritesCount = $stmt->fetch()['total'] ?? 0;
    
    $points = $userData['points'] ?? 0;
    
} catch (Exception $e) {
    // If database error, use default values
    $userData = [
        'id' => getUserId(),
        'username' => $username,
        'email' => $email,
        'phone' => '',
        'address' => '',
        'created_at' => date('Y-m-d'),
        'points' => 0
    ];
    $phone = '';
    $address = '';
    $created_at = date('Y-m-d');
    $ordersCount = 0;
    $favoritesCount = 0;
    $points = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Profile - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --secondary: #ff6b6b;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: #f0f2f5;
            padding-bottom: 80px;
        }
        
        /* Profile Header */
        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 2rem 1.5rem 3rem;
            position: relative;
        }
        
        .profile-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: #f0f2f5;
            border-radius: 24px 24px 0 0;
        }
        
        .profile-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .profile-avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: white;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            border: 4px solid rgba(255,255,255,0.3);
        }
        
        .edit-avatar-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            color: var(--primary);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .edit-avatar-btn:active {
            transform: scale(0.9);
        }
        
        .profile-name {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }
        
        .profile-email {
            opacity: 0.9;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .profile-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        /* Stats Grid */
        .stats-container {
            padding: 0 1.5rem;
            margin-top: -2rem;
            position: relative;
            z-index: 2;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.25rem 0.75rem;
            text-align: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .stat-card:active {
            transform: scale(0.95);
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-size: 1.125rem;
        }
        
        .stat-icon.orders {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }
        
        .stat-icon.favorites {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        
        .stat-icon.points {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #212529;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #6c757d;
            font-weight: 600;
        }
        
        /* Menu Sections */
        .menu-container {
            padding: 0 1.5rem;
        }
        
        .section-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #6c757d;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .menu-section {
            background: white;
            border-radius: 16px;
            padding: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
        }
        
        .menu-item:active {
            transform: scale(0.98);
            background: #f8f9fa;
        }
        
        .menu-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.125rem;
        }
        
        .menu-icon.primary {
            background: rgba(116, 9, 56, 0.1);
            color: var(--primary);
        }
        
        .menu-icon.success {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }
        
        .menu-icon.warning {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }
        
        .menu-icon.info {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }
        
        .menu-icon.danger {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        
        .menu-content {
            flex: 1;
        }
        
        .menu-title {
            font-weight: 700;
            font-size: 0.9375rem;
            margin-bottom: 0.125rem;
            color: #212529;
        }
        
        .menu-subtitle {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .menu-arrow {
            color: #adb5bd;
            font-size: 0.875rem;
        }
        
        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0;
            box-shadow: 0 -2px 12px rgba(0,0,0,0.08);
            z-index: 1000;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            color: #adb5bd;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 600;
            transition: all 0.3s;
            padding: 0.25rem 1rem;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-item i {
            font-size: 1.25rem;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
        }
        
        .modal-header {
            border-bottom: 1px solid #e9ecef;
            padding: 1.5rem;
        }
        
        .modal-title {
            font-weight: 800;
            font-size: 1.25rem;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(116, 9, 56, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.3);
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #495057;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
            color: #495057;
        }
    </style>
</head>
<body>
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-content">
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
                <button class="edit-avatar-btn" onclick="editAvatar()">
                    <i class="fas fa-camera"></i>
                </button>
            </div>
            <div class="profile-name"><?= htmlspecialchars($username) ?></div>
            <div class="profile-email"><?= htmlspecialchars($email) ?></div>
            <div class="profile-badge">
                <i class="fas fa-crown"></i> Member sejak <?= date('M Y', strtotime($created_at)) ?>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-container">
        <div class="stats-grid">
            <div class="stat-card" onclick="viewOrders()">
                <div class="stat-icon orders">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-value"><?= $ordersCount ?></div>
                <div class="stat-label">Pesanan</div>
            </div>
            <div class="stat-card" onclick="viewFavorites()">
                <div class="stat-icon favorites">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-value"><?= $favoritesCount ?></div>
                <div class="stat-label">Favorit</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon points">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-value"><?= $points ?></div>
                <div class="stat-label">Poin</div>
            </div>
        </div>
    </div>

    <!-- Menu Container -->
    <div class="menu-container">
        <!-- Account Section -->
        <div class="section-title">Akun Saya</div>
        <div class="menu-section">
            <div class="menu-item" onclick="editProfile()">
                <div class="menu-icon primary">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Edit Profile</div>
                    <div class="menu-subtitle">Ubah nama, email, nomor telepon</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="changePassword()">
                <div class="menu-icon primary">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Ganti Password</div>
                    <div class="menu-subtitle">Ubah kata sandi akun Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="viewAddress()">
                <div class="menu-icon primary">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Alamat Pengiriman</div>
                    <div class="menu-subtitle">Kelola alamat pengiriman</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
        </div>

        <!-- Activity Section -->
        <div class="section-title">Aktivitas</div>
        <div class="menu-section">
            <div class="menu-item" onclick="viewOrders()">
                <div class="menu-icon success">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Riwayat Pesanan</div>
                    <div class="menu-subtitle">Lihat semua pesanan Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="viewFavorites()">
                <div class="menu-icon success">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Menu Favorit</div>
                    <div class="menu-subtitle">Daftar menu favorit Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="viewRewards()">
                <div class="menu-icon success">
                    <i class="fas fa-gift"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Rewards & Poin</div>
                    <div class="menu-subtitle">Tukar poin dengan hadiah</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
        </div>

        <!-- Settings Section -->
        <div class="section-title">Pengaturan</div>
        <div class="menu-section">
            <div class="menu-item" onclick="viewSettings()">
                <div class="menu-icon warning">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Pengaturan Aplikasi</div>
                    <div class="menu-subtitle">Notifikasi, bahasa, tema</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="viewHelp()">
                <div class="menu-icon info">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Bantuan & FAQ</div>
                    <div class="menu-subtitle">Pusat bantuan pelanggan</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-item" onclick="viewAbout()">
                <div class="menu-icon info">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Tentang RAMENKU</div>
                    <div class="menu-subtitle">Versi 1.0.0</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
        </div>

        <!-- Logout -->
        <div class="menu-section">
            <div class="menu-item" onclick="logout()">
                <div class="menu-icon danger">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Keluar</div>
                    <div class="menu-subtitle">Logout dari akun Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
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

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" id="editUsername" value="<?= htmlspecialchars($username) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="editPhone" value="<?= htmlspecialchars($phone) ?>" placeholder="08xx-xxxx-xxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" id="editAddress" rows="3" placeholder="Alamat lengkap"><?= htmlspecialchars($address) ?></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveProfile()">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ganti Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="oldPassword" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="newPassword" minlength="6" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirmPassword" minlength="6" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="savePassword()">
                        <i class="fas fa-lock me-2"></i>Ubah Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    
    <script>
        const { state, showToast } = window.RamenkuApp;
        const profileName = document.querySelector('.profile-name');
        const profileEmail = document.querySelector('.profile-email');
        const profileAvatar = document.querySelector('.profile-avatar');

        const applyStoredProfile = () => {
            const profile = state.getProfile();
            if (profile.username) {
                profileName.textContent = profile.username;
                profileAvatar.textContent = String(profile.username).charAt(0).toUpperCase();
                document.getElementById('editUsername').value = profile.username;
            }
            if (profile.email) {
                profileEmail.textContent = profile.email;
                document.getElementById('editEmail').value = profile.email;
            }
            if (profile.phone) {
                document.getElementById('editPhone').value = profile.phone;
            }
            if (profile.address) {
                document.getElementById('editAddress').value = profile.address;
            }
        };

        const editAvatar = () => {
            showToast('Fitur upload foto akan segera hadir!', 'info');
        };
        
        const editProfile = () => {
            const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
            modal.show();
        };
        
        const changePassword = () => {
            const modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
            modal.show();
        };
        
        const saveProfile = () => {
            const username = document.getElementById('editUsername').value;
            const email = document.getElementById('editEmail').value;
            const phone = document.getElementById('editPhone').value;
            const address = document.getElementById('editAddress').value;
            
            if (!username || !email) {
                showToast('Username dan email harus diisi!', 'error');
                return;
            }
            
            state.saveProfile({ username, email, phone, address });
            applyStoredProfile();
            showToast('Profile berhasil diupdate!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editProfileModal')).hide();
        };
        
        const savePassword = () => {
            const oldPass = document.getElementById('oldPassword').value;
            const newPass = document.getElementById('newPassword').value;
            const confirmPass = document.getElementById('confirmPassword').value;
            
            if (!oldPass || !newPass || !confirmPass) {
                showToast('Semua field harus diisi!', 'error');
                return;
            }
            
            if (newPass.length < 6) {
                showToast('Password baru minimal 6 karakter!', 'error');
                return;
            }
            
            if (newPass !== confirmPass) {
                showToast('Password baru tidak cocok!', 'error');
                return;
            }
            
            showToast('Password berhasil diubah!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
            document.getElementById('changePasswordForm').reset();
        };
        
        const viewAddress = () => {
            showToast('Fitur kelola alamat akan segera hadir!', 'info');
        };
        
        const viewOrders = () => {
            window.location.href = 'orders.php';
        };
        
        const viewFavorites = () => {
            window.location.href = 'favorites.php';
        };
        
        const viewRewards = () => {
            showToast('Fitur rewards akan segera hadir!', 'info');
        };
        
        const viewSettings = () => {
            window.location.href = 'settings.php';
        };
        
        const viewHelp = () => {
            showToast('Bantuan: Hubungi CS di 0812-3456-7890', 'info');
        };
        
        const viewAbout = () => {
            showToast('RAMENKU v1.0.0 - Aplikasi Pemesanan Ramen Terbaik', 'info');
        };
        
        const logout = () => {
            if (confirm('Yakin ingin keluar dari akun Anda?')) {
                window.location.href = '../logout.php';
            }
        };
        
        window.editAvatar = editAvatar;
        window.editProfile = editProfile;
        window.changePassword = changePassword;
        window.saveProfile = saveProfile;
        window.savePassword = savePassword;
        window.viewAddress = viewAddress;
        window.viewOrders = viewOrders;
        window.viewFavorites = viewFavorites;
        window.viewRewards = viewRewards;
        window.viewSettings = viewSettings;
        window.viewHelp = viewHelp;
        window.viewAbout = viewAbout;
        window.logout = logout;

        applyStoredProfile();
    </script>
</body>
</html>
