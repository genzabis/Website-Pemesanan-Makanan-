<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Create database connection using mysqli for compatibility with the queries
$db = new Database();
$pdo = $db->getConnection();

// Create mysqli connection for the queries
$koneksi = new mysqli("localhost", "root", "", "ramenku");

// Check connection
if ($koneksi->connect_error) {
    die("Connection failed: " . $koneksi->connect_error);
}

$admin_name = $_SESSION['admin_name'] ?? 'Administrator';

// Ambil statistik
$total_products = $koneksi->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_orders = $koneksi->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$total_users = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE role='customer'")->fetch_assoc()['total'];
$total_revenue = $koneksi->query("SELECT SUM(total) as total FROM orders WHERE status='selesai'")->fetch_assoc()['total'] ?? 0;

// Get recent orders
$recent_orders_query = "SELECT o.id, u.username as customer, o.total, o.status, o.created_at 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 5";
$recent_orders_result = $koneksi->query($recent_orders_query);
$recent_orders = [];

if ($recent_orders_result && $recent_orders_result->num_rows > 0) {
    while ($row = $recent_orders_result->fetch_assoc()) {
        $time_diff = time() - strtotime($row['created_at']);
        if ($time_diff < 3600) {
            $time_ago = floor($time_diff / 60) . ' menit lalu';
        } elseif ($time_diff < 86400) {
            $time_ago = floor($time_diff / 3600) . ' jam lalu';
        } else {
            $time_ago = floor($time_diff / 86400) . ' hari lalu';
        }
        
        $recent_orders[] = [
            'id' => '#ORD-' . str_pad($row['id'], 3, '0', STR_PAD_LEFT),
            'customer' => $row['customer'],
            'total' => $row['total'],
            'status' => $row['status'],
            'time' => $time_ago
        ];
    }
}

// Store stats in array
$stats = [
    'total_orders' => $total_orders,
    'total_revenue' => $total_revenue,
    'total_products' => $total_products,
    'total_users' => $total_users
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-font.css">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --sidebar-width: 260px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: #f8f9fa;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary), var(--primary-light));
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            font-weight: 800;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .menu-item {
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s;
        }
        
        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .menu-item i {
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 2rem;
        }
        
        .top-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-icon.primary {
            background: rgba(116, 9, 56, 0.1);
            color: var(--primary);
        }
        
        .stat-icon.success {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }
        
        .stat-icon.warning {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }
        
        .stat-icon.orange {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: none;
        }
        
        .card-header {
            background: transparent;
            border-bottom: 1px solid #e9ecef;
            padding: 1.5rem;
            font-weight: 600;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        /* Modern Hamburger Menu */
        .hamburger {
            display: none;
            position: fixed;
            top: 1.25rem;
            left: 1.25rem;
            z-index: 1001;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(116, 9, 56, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        
        .hamburger::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .hamburger:hover::before {
            opacity: 1;
        }
        
        .hamburger:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(116, 9, 56, 0.4);
        }
        
        .hamburger:active {
            transform: translateY(0);
        }
        
        .hamburger-icon {
            position: relative;
            width: 24px;
            height: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .hamburger-icon span {
            display: block;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hamburger.active .hamburger-icon span:nth-child(1) {
            transform: translateY(7.5px) rotate(45deg);
        }
        
        .hamburger.active .hamburger-icon span:nth-child(2) {
            opacity: 0;
            transform: translateX(-20px);
        }
        
        .hamburger.active .hamburger-icon span:nth-child(3) {
            transform: translateY(-7.5px) rotate(-45deg);
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
        }
        
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
                padding-top: 5rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .stat-card {
                padding: 1.25rem;
            }
            
            .stat-value {
                font-size: 1.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 0.75rem;
                padding-top: 4.5rem;
            }
            
            .top-bar {
                padding: 1rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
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
                <h4><i class="fa-solid fa-bowl-food me-2"></i>RAMENKU</h4>
                <small>Admin Panel</small>
            </div>
            
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item active">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
                <a href="products.php" class="menu-item">
                    <i class="fa-solid fa-box-open"></i>
                    <span>Products</span>
                </a>
                <a href="orders.php" class="menu-item">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Orders</span>
                </a>
                <a href="users.php" class="menu-item">
                    <i class="fa-solid fa-user-group"></i>
                    <span>Users</span>
                </a>
                <a href="reports.php" class="menu-item">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Reports</span>
                </a>
                <a href="settings.php" class="menu-item">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 1.5rem;">
                <a href="logout.php" class="menu-item">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div>
                    <h4 class="mb-1">Dashboard</h4>
                    <small class="text-muted">Selamat datang kembali, <?= htmlspecialchars($admin_name) ?>!</small>
                </div>
                <div>
                    <button class="btn btn-primary">
                        <i class="fa-solid fa-plus me-2"></i>Tambah Produk
                    </button>
                </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div class="stat-value"><?= $stats['total_orders'] ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div class="stat-value">Rp <?= number_format($stats['total_revenue']/1000, 0) ?>K</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <div class="stat-value"><?= $stats['total_products'] ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div class="stat-value"><?= $stats['total_users'] ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Recent Orders
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada pesanan</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($order['id']) ?></strong></td>
                                        <td><?= htmlspecialchars($order['customer']) ?></td>
                                        <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php
                                            $badge_class = $order['status'] === 'completed' ? 'success' : 
                                                          ($order['status'] === 'processing' ? 'warning' : 'secondary');
                                            ?>
                                            <span class="badge bg-<?= $badge_class ?>"><?= ucfirst(htmlspecialchars($order['status'])) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($order['time']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Modern Hamburger Menu Toggle
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        const toggleSidebar = () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            hamburgerBtn.classList.toggle('active');
        };
        
        hamburgerBtn.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);
        
        // Close sidebar when clicking menu item on mobile
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });
        
        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>
</body>
</html>
<?php
// Close database connection
$koneksi->close();
?>
