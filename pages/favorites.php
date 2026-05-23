<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

// Sample favorites
$favorites = [
    ['id' => 1, 'name' => 'Ramen Original', 'price' => 35000, 'rating' => 4.8, 'image' => 'ramen1.jpg'],
    ['id' => 2, 'name' => 'Ramen Spicy', 'price' => 38000, 'rating' => 4.9, 'image' => 'ramen2.jpg'],
    ['id' => 5, 'name' => 'Ramen Deluxe', 'price' => 50000, 'rating' => 5.0, 'image' => 'ramen5.jpg'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Favorit - RAMENKU</title>
    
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
        
        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
            padding: 1rem;
        }
        
        .favorite-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            position: relative;
        }
        
        .favorite-image {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            background: #f8f9fa;
        }
        
        .favorite-info {
            padding: 0.75rem;
        }
        
        .favorite-name {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .favorite-rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .favorite-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1rem;
        }
        
        .remove-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e74c3c;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            cursor: pointer;
        }
        
        .add-cart-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            width: 100%;
            margin-top: 0.5rem;
            cursor: pointer;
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
            <i class="fas fa-heart header-icon"></i>
            Menu Favorit
        </h1>
    </header>

    <div class="favorites-grid">
        <?php foreach ($favorites as $item): ?>
        <div class="favorite-card">
            <button class="remove-btn" onclick="removeFavorite(<?= $item['id'] ?>)">
                <i class="fas fa-heart"></i>
            </button>
            <img src="../assets/images/<?= $item['image'] ?>" 
                 alt="<?= $item['name'] ?>"
                 class="favorite-image"
                 onerror="this.src='https://via.placeholder.com/300/740938/FFFFFF?text=<?= urlencode($item['name']) ?>'">
            <div class="favorite-info">
                <div class="favorite-name"><?= $item['name'] ?></div>
                <div class="favorite-rating">
                    <i class="fas fa-star" style="color: #ffc107;"></i>
                    <span><?= $item['rating'] ?></span>
                </div>
                <div class="favorite-price">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                <button class="add-cart-btn" onclick="addToCart(<?= $item['id'] ?>, '<?= $item['name'] ?>', <?= $item['price'] ?>)">
                    <i class="fas fa-cart-plus me-2"></i>Tambah ke Cart
                </button>
            </div>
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
        const removeFavorite = (id) => {
            if (confirm('Hapus dari favorit?')) {
                alert('Item berhasil dihapus dari favorit!');
                location.reload();
            }
        };
        
        const addToCart = (id, name, price) => {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#27ae60;color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${name} ditambahkan!`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        };
    </script>
</body>
</html>


