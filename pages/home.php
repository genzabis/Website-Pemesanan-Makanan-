<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$flash = getFlashMessage();

// Sample products
$products = [
    ['id' => 1, 'name' => 'Ramen Original', 'price' => 35000, 'old_price' => 45000, 'image' => 'ramen1.jpg', 'rating' => 4.8, 'sold' => 120],
    ['id' => 2, 'name' => 'Ramen Spicy', 'price' => 38000, 'old_price' => 48000, 'image' => 'ramen2.jpg', 'rating' => 4.9, 'sold' => 95],
    ['id' => 3, 'name' => 'Ramen Seafood', 'price' => 42000, 'old_price' => 52000, 'image' => 'ramen3.jpg', 'rating' => 4.7, 'sold' => 150],
    ['id' => 4, 'name' => 'Ramen Vegetarian', 'price' => 33000, 'old_price' => 43000, 'image' => 'ramen4.jpg', 'rating' => 4.6, 'sold' => 80],
    ['id' => 5, 'name' => 'Ramen Deluxe', 'price' => 50000, 'old_price' => 60000, 'image' => 'ramen5.jpg', 'rating' => 5.0, 'sold' => 200],
    ['id' => 6, 'name' => 'Ramen Chicken', 'price' => 36000, 'old_price' => 46000, 'image' => 'ramen6.jpg', 'rating' => 4.8, 'sold' => 110],
];

$categories = ['Semua', 'Original', 'Spicy', 'Seafood', 'Vegetarian', 'Premium'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        @font-face {
            font-family: 'Japan Ramen';
            src: url('../assets/fonts/JAPAN RAMEN.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }
        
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
        
        .header-top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .brand-logo {
            font-family: 'Japan Ramen', cursive;
            font-size: 1.8rem;
            font-weight: normal;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            white-space: nowrap;
            letter-spacing: 1px;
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
        
        /* Search Bar - ShopeeFood Style */
        .search-container {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: none;
            background: #f1f3f5;
            border-radius: 12px;
            font-size: 0.9rem;
        }
        
        .search-input:focus {
            outline: none;
            background: #e9ecef;
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        /* Category Chips - ShopeeFood Style */
        .category-section {
            background: white;
            padding: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .category-scroll {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        
        .category-scroll::-webkit-scrollbar {
            display: none;
        }
        
        .category-chip {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background: #f8f9fa;
            color: #495057;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .category-chip.active {
            background: var(--primary);
            color: white;
        }
        
        .category-chip:hover {
            border-color: var(--primary);
        }
        
        /* Promo Carousel - Scroll Snap */
        .promo-carousel-container {
            margin: 1rem 0;
            position: relative;
            padding: 0 1rem;
        }
        
        .promo-carousel {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            gap: 1rem;
        }
        
        .promo-carousel::-webkit-scrollbar {
            display: none;
        }
        
        .promo-banner {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-width: calc(100% - 2rem);
            max-width: calc(100% - 2rem);
            flex-shrink: 0;
            scroll-snap-align: center;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
        }
        
        .promo-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .promo-content {
            flex: 1;
            padding-right: 1rem;
            min-width: 0;
            position: relative;
            z-index: 1;
        }
        
        .promo-content h4 {
            font-weight: 800;
            margin-bottom: 0.375rem;
            font-size: 1.25rem;
            line-height: 1.2;
        }
        
        .promo-content p {
            font-size: 0.875rem;
            opacity: 0.95;
            margin: 0;
            line-height: 1.5;
        }
        
        .promo-icon-wrapper {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }
        
        .promo-icon {
            font-size: 2rem;
            color: white;
        }
        
        .promo-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }
        
        .promo-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #dee2e6;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .promo-dot.active {
            background: var(--primary);
            width: 24px;
            border-radius: 4px;
        }
        
        /* Product Grid - ShopeeFood Style */
        .products-section {
            padding: 1rem;
            background: #f8f9fa;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
            margin: 0;
        }
        
        .view-all {
            color: var(--primary);
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.875rem;
        }
        
        /* Product Card - ShopeeFood Style */
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .product-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .product-card:active {
            transform: scale(0.98);
        }
        
        .product-image-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            overflow: hidden;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            background: var(--secondary);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            z-index: 1;
        }
        
        .product-info {
            padding: 0.875rem;
        }
        
        .product-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
            min-height: 2.5rem;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .rating-star {
            color: #ffc107;
        }
        
        .product-sold {
            color: #6c757d;
            margin-left: 0.5rem;
        }
        
        .product-price-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .price-group {
            display: flex;
            flex-direction: column;
        }
        
        .product-price {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary);
        }
        
        .product-old-price {
            font-size: 0.75rem;
            color: #adb5bd;
            text-decoration: line-through;
            margin-top: 0.125rem;
        }
        
        .discount-badge {
            display: inline-block;
            background: #fff3e0;
            color: #f57c00;
            padding: 0.125rem 0.375rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: 0.25rem;
        }
        
        .add-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(116, 9, 56, 0.3);
        }
        
        .add-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.4);
        }
        
        .add-btn:active {
            transform: scale(0.95);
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
        @media (min-width: 576px) {
            .promo-banner {
                min-width: calc(90% - 2rem);
                max-width: calc(90% - 2rem);
                padding: 1.5rem;
            }
            
            .promo-content h4 {
                font-size: 1.25rem;
            }
            
            .promo-content p {
                font-size: 0.875rem;
            }
        }
        
        @media (min-width: 768px) {
            .product-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .promo-banner {
                min-width: calc(70% - 2rem);
                max-width: calc(70% - 2rem);
            }
        }
        
        @media (min-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .promo-banner {
                min-width: calc(50% - 2rem);
                max-width: calc(50% - 2rem);
            }
        }
        
        @media (min-width: 1200px) {
            .promo-carousel-container {
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .products-section {
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <div class="header-top">
            <div class="brand-logo">RAMENKU</div>
            <div class="search-container flex-grow-1">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Cari ramen favorit..." id="searchInput">
            </div>
            <div class="cart-badge" onclick="window.location.href='cart.php'">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
            </div>
        </div>
    </header>

    <!-- Categories -->
    <div class="category-section">
        <div class="category-scroll">
            <?php foreach ($categories as $index => $category): ?>
            <div class="category-chip <?= $index === 0 ? 'active' : '' ?>" onclick="filterCategory('<?= $category ?>')">
                <?= $category ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Promo Banner Carousel -->
    <div class="promo-carousel-container">
        <div class="promo-carousel" id="promoCarousel">
            <div class="promo-banner">
                <div class="promo-content">
                    <h4>Diskon 30%</h4>
                    <p>Member baru & min. pembelian 50K</p>
                </div>
                <div class="promo-icon-wrapper">
                    <i class="fas fa-percent promo-icon"></i>
                </div>
            </div>
            <div class="promo-banner" style="background: linear-gradient(135deg, #27ae60, #2ecc71);">
                <div class="promo-content">
                    <h4>Gratis Ongkir</h4>
                    <p>Untuk semua pesanan hari ini!</p>
                </div>
                <div class="promo-icon-wrapper">
                    <i class="fas fa-shipping-fast promo-icon"></i>
                </div>
            </div>
            <div class="promo-banner" style="background: linear-gradient(135deg, #f39c12, #f1c40f);">
                <div class="promo-content">
                    <h4>Paket Hemat</h4>
                    <p>Beli 2 gratis 1 menu pilihan</p>
                </div>
                <div class="promo-icon-wrapper">
                    <i class="fas fa-tags promo-icon"></i>
                </div>
            </div>
            <div class="promo-banner" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                <div class="promo-content">
                    <h4>Cashback 50%</h4>
                    <p>Khusus member baru transaksi pertama</p>
                </div>
                <div class="promo-icon-wrapper">
                    <i class="fas fa-coins promo-icon"></i>
                </div>
            </div>
        </div>
        <div class="promo-dots" id="promoDots"></div>
    </div>

    <!-- Products -->
    <div class="products-section">
        <h2 class="section-title">Menu Ramen</h2>
        <div class="product-grid" id="productGrid">
            <?php foreach ($products as $product): 
                $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
            ?>
            <div class="product-card" data-name="<?= strtolower($product['name']) ?>">
                <div class="product-image-wrapper">
                    <?php if ($discount > 0): ?>
                    <div class="product-badge">-<?= $discount ?>%</div>
                    <?php endif; ?>
                    <img src="../assets/images/<?= $product['image'] ?>" 
                         alt="<?= $product['name'] ?>"
                         class="product-image"
                         onerror="this.src='https://via.placeholder.com/300/740938/FFFFFF?text=<?= urlencode($product['name']) ?>'">
                </div>
                <div class="product-info">
                    <div class="product-name"><?= $product['name'] ?></div>
                    <div class="product-rating">
                        <i class="fas fa-star rating-star"></i>
                        <span><?= $product['rating'] ?></span>
                        <span class="product-sold">| <?= $product['sold'] ?> terjual</span>
                    </div>
                    <div class="product-price-section">
                        <div class="price-group">
                            <div class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>
                            <div class="product-old-price">Rp <?= number_format($product['old_price'], 0, ',', '.') ?></div>
                        </div>
                        <button class="add-btn" onclick="addToCart(<?= $product['id'] ?>, '<?= $product['name'] ?>', <?= $product['price'] ?>)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="home.php" class="nav-item active">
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
        <a href="profile.php" class="nav-item">
            <i class="fas fa-user"></i>
            <span>Akun</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        const updateCartCount = () => {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        };
        
        const addToCart = (id, name, price) => {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            showToast(`${name} ditambahkan!`);
        };
        
        const showToast = (message) => {
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#27ae60;color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        };
        
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                const productName = product.getAttribute('data-name');
                product.style.display = productName.includes(searchTerm) ? 'block' : 'none';
            });
        });
        
        const filterCategory = (category) => {
            const chips = document.querySelectorAll('.category-chip');
            chips.forEach(chip => {
                chip.classList.toggle('active', chip.textContent === category);
            });
            
            // Filter logic here (for demo, just show all)
            console.log('Filter:', category);
        };
        
        updateCartCount();
        
        // Promo Carousel Auto-Scroll
        const carousel = document.getElementById('promoCarousel');
        const dotsContainer = document.getElementById('promoDots');
        const banners = carousel.querySelectorAll('.promo-banner');
        let currentIndex = 0;
        let autoScrollInterval;
        
        // Generate dots
        banners.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'promo-dot' + (index === 0 ? ' active' : '');
            dot.onclick = () => goToSlide(index);
            dotsContainer.appendChild(dot);
        });
        
        const dots = dotsContainer.querySelectorAll('.promo-dot');
        
        // Go to specific slide
        const goToSlide = (index) => {
            currentIndex = index;
            const banner = banners[index];
            carousel.scrollTo({
                left: banner.offsetLeft - parseInt(getComputedStyle(carousel).paddingLeft),
                behavior: 'smooth'
            });
            
            // Update dots
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        };
        
        // Next slide
        const nextSlide = () => {
            currentIndex = (currentIndex + 1) % banners.length;
            goToSlide(currentIndex);
        };
        
        // Auto scroll every 2 seconds
        const startAutoScroll = () => {
            autoScrollInterval = setInterval(nextSlide, 2000);
        };
        
        const stopAutoScroll = () => {
            clearInterval(autoScrollInterval);
        };
        
        // Start auto-scroll
        startAutoScroll();
        
        // Pause on hover
        carousel.addEventListener('mouseenter', stopAutoScroll);
        carousel.addEventListener('mouseleave', startAutoScroll);
        
        // Touch/Swipe functionality
        let touchStartX = 0;
        let touchEndX = 0;
        
        carousel.addEventListener('touchstart', (e) => {
            stopAutoScroll();
            touchStartX = e.changedTouches[0].screenX;
        });
        
        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
            setTimeout(startAutoScroll, 3000);
        });
        
        const handleSwipe = () => {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left - next slide
                    nextSlide();
                } else {
                    // Swipe right - previous slide
                    currentIndex = (currentIndex - 1 + banners.length) % banners.length;
                    goToSlide(currentIndex);
                }
            }
        };
    </script>
</body>
</html>
