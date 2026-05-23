<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$username = getUsername();

// Sample orders
$orders = [
    ['id' => 'ORD001', 'date' => '23 Mei 2026', 'items' => 'Ramen Original x2, Ramen Spicy x1', 'total' => 108000, 'status' => 'Selesai', 'statusColor' => '#27ae60'],
    ['id' => 'ORD002', 'date' => '22 Mei 2026', 'items' => 'Ramen Seafood x1, Ramen Deluxe x1', 'total' => 92000, 'status' => 'Dikirim', 'statusColor' => '#f39c12'],
    ['id' => 'ORD003', 'date' => '20 Mei 2026', 'items' => 'Paket Hemat x1', 'total' => 65000, 'status' => 'Selesai', 'statusColor' => '#27ae60'],
    ['id' => 'ORD004', 'date' => '18 Mei 2026', 'items' => 'Ramen Vegetarian x2', 'total' => 66000, 'status' => 'Selesai', 'statusColor' => '#27ae60'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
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
        
        .orders-container {
            padding: 1rem;
        }
        
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .order-id {
            font-weight: 700;
            color: #212529;
        }
        
        .order-date {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .order-items {
            font-size: 0.875rem;
            color: #495057;
            margin-bottom: 0.75rem;
        }
        
        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-total {
            font-weight: 700;
            color: var(--primary);
            font-size: 1rem;
        }
        
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .btn-reorder {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            width: 100%;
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
            <i class="fas fa-shopping-bag header-icon"></i>
            Riwayat Pesanan
        </h1>
    </header>

    <div class="orders-container">
        <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id"><?= $order['id'] ?></div>
                    <div class="order-date"><?= $order['date'] ?></div>
                </div>
                <div class="order-status" style="background: <?= $order['statusColor'] ?>20; color: <?= $order['statusColor'] ?>;">
                    <?= $order['status'] ?>
                </div>
            </div>
            <div class="order-items">
                <i class="fas fa-shopping-bag me-2"></i><?= $order['items'] ?>
            </div>
            <div class="order-footer">
                <div class="order-total">Rp <?= number_format($order['total'], 0, ',', '.') ?></div>
            </div>
            <button class="btn-reorder" onclick="reorder('<?= $order['id'] ?>')">
                <i class="fas fa-redo me-2"></i>Pesan Lagi
            </button>
        </div>
        <?php endforeach; ?>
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
        const reorder = (orderId) => {
            if (confirm(`Pesan ulang order ${orderId}?`)) {
                alert('Item berhasil ditambahkan ke keranjang!');
                setTimeout(() => window.location.href = 'cart.php', 1000);
            }
        };
    </script>
</body>
</html>


