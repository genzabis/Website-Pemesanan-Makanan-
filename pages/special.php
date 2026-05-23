<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

// Sample special offers
$specialOffers = [
    ['id' => 1, 'title' => 'Paket Hemat', 'desc' => '2 Ramen + 2 Minuman', 'price' => 65000, 'old_price' => 90000, 'discount' => 28, 'image' => 'promo1.jpg', 'badge' => 'Best Seller'],
    ['id' => 2, 'title' => 'Ramen Spesial', 'desc' => 'Ramen Premium + Topping Extra', 'price' => 55000, 'old_price' => 75000, 'discount' => 27, 'image' => 'promo2.jpg', 'badge' => 'Hot Deal'],
    ['id' => 3, 'title' => 'Family Pack', 'desc' => '4 Ramen + 4 Minuman + Snack', 'price' => 120000, 'old_price' => 170000, 'discount' => 29, 'image' => 'promo3.jpg', 'badge' => 'Family'],
    ['id' => 4, 'title' => 'Combo Hemat', 'desc' => 'Ramen + Gyoza + Minuman', 'price' => 48000, 'old_price' => 65000, 'discount' => 26, 'image' => 'promo4.jpg', 'badge' => 'New'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Offers - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --secondary: #ff6b6b;
            --orange: #ff6b35;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: #f8f9fa;
            padding-bottom: 80px;
        }
        
        /* Header - ShopeeFood Style */
        .app-header {
            background: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .header-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .header-title h5 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
        }
        
        .header-icon {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .cart-badge {
            position: relative;
            font-size: 1.5rem;
            color: var(--primary);
            cursor: pointer;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--secondary);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
        }
        
        /* Flash Sale Banner */
        .flash-sale-banner {
            background: linear-gradient(135deg, #ff6b6b, #ff8e53);
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            margin: 1rem;
            text-align: center;
            box-shadow: 0 4px 16px rgba(255, 107, 107, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .flash-sale-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .flash-sale-banner h2 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        
        .flash-sale-banner p {
            margin-bottom: 1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .countdown {
            display: flex;
            justify-content: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .countdown-item {
            background: rgba(255,255,255,0.2);
            padding: 0.75rem 1rem;
            border-radius: 12px;
            min-width: 70px;
        }
        
        .countdown-value {
            font-size: 1.75rem;
            font-weight: 800;
            display: block;
            line-height: 1;
        }
        
        .countdown-label {
            font-size: 0.75rem;
            opacity: 0.9;
            margin-top: 0.25rem;
            display: block;
        }
        
        /* Special Offers Section */
        .special-section {
            padding: 1rem;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
            margin: 0;
        }
        
        /* Special Card - ShopeeFood Style */
        .special-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .special-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .special-image-wrapper {
            position: relative;
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            overflow: hidden;
        }
        
        .special-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .special-card:hover .special-image {
            transform: scale(1.05);
        }
        
        .discount-badge {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: var(--secondary);
            color: white;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.875rem;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.4);
            z-index: 1;
        }
        
        .offer-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            background: rgba(116, 9, 56, 0.9);
            color: white;
            padding: 0.25rem 0.625rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            z-index: 1;
        }
        
        .special-card-body {
            padding: 1rem;
        }
        
        .special-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.375rem;
        }
        
        .special-desc {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .price-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .price-group {
            display: flex;
            flex-direction: column;
        }
        
        .price-old {
            text-decoration: line-through;
            color: #adb5bd;
            font-size: 0.875rem;
        }
        
        .price-new {
            color: var(--primary);
            font-weight: 800;
            font-size: 1.375rem;
        }
        
        .btn-order {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 0.625rem 1.5rem;
            border-radius: 24px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(116, 9, 56, 0.3);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-order:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.4);
        }
        
        .btn-order:active {
            transform: scale(0.98);
        }
        
        /* Bottom Nav - ShopeeFood Style */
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
            transition: all 0.3s;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-item i {
            font-size: 1.25rem;
        }
        
        /* Responsive Design */
        @media (min-width: 768px) {
            .special-section {
                max-width: 768px;
                margin: 0 auto;
            }
            
            .flash-sale-banner {
                max-width: 768px;
                margin: 1rem auto;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-star header-icon"></i>
                <h5>Special Offers</h5>
            </div>
            <div class="cart-badge" onclick="window.location.href='cart.php'">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
            </div>
        </div>
    </header>

    <!-- Flash Sale Banner -->
    <div class="flash-sale-banner">
        <h2><i class="fas fa-bolt me-2"></i>Flash Sale!</h2>
        <p class="mb-0">Diskon hingga 30% untuk semua paket spesial</p>
        <div class="countdown">
            <div class="countdown-item">
                <span class="countdown-value" id="hours">12</span>
                <span class="countdown-label">Jam</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-value" id="minutes">34</span>
                <span class="countdown-label">Menit</span>
            </div>
            <div class="countdown-item">
                <span class="countdown-value" id="seconds">56</span>
                <span class="countdown-label">Detik</span>
            </div>
        </div>
    </div>

    <!-- Special Offers -->
    <div class="special-section">
        <div class="section-header">
            <i class="fas fa-gift" style="color: var(--secondary); font-size: 1.25rem;"></i>
            <h2 class="section-title">Paket Spesial</h2>
        </div>
        
        <?php foreach ($specialOffers as $offer): ?>
        <div class="special-card">
            <div class="special-image-wrapper">
                <span class="offer-badge"><?= $offer['badge'] ?></span>
                <span class="discount-badge">-<?= $offer['discount'] ?>%</span>
                <img src="../assets/images/<?= $offer['image'] ?>" 
                     alt="<?= $offer['title'] ?>"
                     class="special-image"
                     onerror="this.src='https://via.placeholder.com/400x180/740938/FFFFFF?text=<?= urlencode($offer['title']) ?>'">
            </div>
            <div class="special-card-body">
                <h5 class="special-title"><?= $offer['title'] ?></h5>
                <p class="special-desc"><?= $offer['desc'] ?></p>
                <div class="price-section">
                    <div class="price-group">
                        <div class="price-old">Rp <?= number_format($offer['old_price'], 0, ',', '.') ?></div>
                        <div class="price-new">Rp <?= number_format($offer['price'], 0, ',', '.') ?></div>
                    </div>
                    <button class="btn-order" onclick="orderSpecial(<?= $offer['id'] ?>, '<?= $offer['title'] ?>', <?= $offer['price'] ?>)">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Pesan</span>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="home.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="special.php" class="nav-item active">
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
        <a href="profile.php" class="nav-item">
            <i class="fas fa-user"></i>
            <span>Akun</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Cart Count
        const updateCartCount = () => {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        };
        
        updateCartCount();
        
        // Countdown Timer
        const updateCountdown = () => {
            const now = new Date();
            const endOfDay = new Date();
            endOfDay.setHours(23, 59, 59, 999);
            
            const diff = endOfDay - now;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        };
        
        setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Order Special
        const orderSpecial = (id, title, price) => {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id, name: title, price, quantity: 1 });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            showToast(`${title} ditambahkan ke keranjang!`);
        };
        
        // Toast Notification
        const showToast = (message) => {
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#27ae60;color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        };
    </script>
</body>
</html>
