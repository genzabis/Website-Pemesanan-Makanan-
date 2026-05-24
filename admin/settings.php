<?php
require_once '../config/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';

// Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        // Update admin profile logic here
        setFlashMessage('success', 'Profile berhasil diupdate!');
        header('Location: settings.php');
        exit();
    }
    
    if ($action === 'change_password') {
        // Change password logic here
        setFlashMessage('success', 'Password berhasil diubah!');
        header('Location: settings.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-font.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    
    <style>
        .setting-item {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-right: 1rem;
        }
        
        .setting-icon.primary {
            background: rgba(116, 9, 56, 0.1);
            color: var(--primary);
        }
        
        .setting-icon.success {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }
        
        .setting-icon.warning {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }
        
        .setting-icon.info {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }
    </style>
</head>
<body>
    <!-- Modern Hamburger Button -->
    <button class="hamburger" id="hamburgerBtn">
        <div class="hamburger-icon">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h4><i class="fas fa-utensils me-2"></i>RAMENKU</h4>
                <small>Admin Panel</small>
            </div>
            
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="products.php" class="menu-item">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
                <a href="orders.php" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                <a href="users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="reports.php" class="menu-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="settings.php" class="menu-item active">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 1.5rem;">
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h4 class="mb-1"><i class="fas fa-cog me-2" style="color: var(--primary);"></i>Settings</h4>
                <small class="text-muted">Pengaturan aplikasi dan akun</small>
            </div>
            
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Account Settings -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user me-2"></i>Account Settings
                </div>
                <div class="card-body p-0">
                    <div class="setting-item">
                        <div class="d-flex align-items-center">
                            <div class="setting-icon primary">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <div>
                                <strong>Edit Profile</strong><br>
                                <small class="text-muted">Update nama, email, dan informasi akun</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                    
                    <div class="setting-item">
                        <div class="d-flex align-items-center">
                            <div class="setting-icon success">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <strong>Change Password</strong><br>
                                <small class="text-muted">Ubah password akun admin</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="fas fa-key"></i> Change
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Application Settings -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-sliders-h me-2"></i>Application Settings
                </div>
                <div class="card-body p-0">
                    <div class="setting-item">
                        <div class="d-flex align-items-center">
                            <div class="setting-icon warning">
                                <i class="fas fa-store"></i>
                            </div>
                            <div>
                                <strong>Store Information</strong><br>
                                <small class="text-muted">Nama toko, alamat, kontak</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-warning" onclick="alert('Fitur akan segera hadir')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                    
                    <div class="setting-item">
                        <div class="d-flex align-items-center">
                            <div class="setting-icon info">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <strong>Notifications</strong><br>
                                <small class="text-muted">Pengaturan notifikasi email dan push</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-info" onclick="alert('Fitur akan segera hadir')">
                            <i class="fas fa-cog"></i> Configure
                        </button>
                    </div>
                    
                    <div class="setting-item">
                        <div class="d-flex align-items-center">
                            <div class="setting-icon primary">
                                <i class="fas fa-database"></i>
                            </div>
                            <div>
                                <strong>Database Backup</strong><br>
                                <small class="text-muted">Backup dan restore database</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary" onclick="alert('Fitur akan segera hadir')">
                            <i class="fas fa-download"></i> Backup
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- System Info -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i>System Information
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Application Version:</strong><br>
                            <span class="text-muted">RAMENKU v2.0.0</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>PHP Version:</strong><br>
                            <span class="text-muted"><?= phpversion() ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Database:</strong><br>
                            <span class="text-muted">MySQL</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Server:</strong><br>
                            <span class="text-muted"><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($admin_name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="admin@ramenku.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-lock me-2"></i>Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" minlength="6" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" minlength="6" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key me-2"></i>Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
