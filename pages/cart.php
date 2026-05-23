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
    <title>Keranjang - RAMENKU</title>
    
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
            background: #f8f9fa;
            padding-bottom: 180px;
        }
        
        /* Header - ShopeeFood Style */
        .app-header {
            background: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        
        .btn-clear {
            background: transparent;
            border: none;
            color: var(--secondary);
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-clear:hover {
            color: var(--primary);
        }
        
        /* Cart Items */
        .cart-container {
            padding: 1rem;
        }
        
        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            display: flex;
            gap: 1rem;
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            background: #f8f9fa;
        }
        
        .item-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .item-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.25rem;
        }
        
        .item-price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .item-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.5rem;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #dee2e6;
            background: white;
            color: #495057;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        
        .qty-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #f8f9fa;
        }
        
        .qty-btn:active {
            transform: scale(0.9);
        }
        
        .qty-value {
            font-weight: 600;
            min-width: 24px;
            text-align: center;
        }
        
        .btn-delete {
            color: #6c757d;
            font-size: 1.125rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-delete:hover {
            color: var(--secondary);
        }
        
        /* Empty State */
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }
        
        .empty-text {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        
        .btn-shop {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 24px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(116, 9, 56, 0.3);
        }
        
        .btn-shop:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.4);
            color: white;
        }
        
        /* Cart Summary - ShopeeFood Style */
        .cart-summary {
            position: fixed;
            bottom: 60px;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.08);
            z-index: 998;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .summary-row.total {
            font-size: 1rem;
            font-weight: 700;
            padding-top: 0.5rem;
            border-top: 1px solid #e9ecef;
            margin-top: 0.5rem;
        }
        
        .total-price {
            color: var(--primary);
            font-size: 1.25rem;
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            width: 100%;
            padding: 0.875rem;
            border-radius: 12px;
            font-weight: 700;
            margin-top: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(116, 9, 56, 0.3);
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.4);
        }
        
        .btn-checkout:active {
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
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <h1 class="header-title">
            <i class="fas fa-shopping-cart header-icon"></i>
            Keranjang
        </h1>
        <button class="btn-clear" onclick="clearCart()">
            <i class="fas fa-trash-alt me-1"></i>Kosongkan
        </button>
    </header>

    <!-- Cart Items -->
    <div class="cart-container">
        <div id="cartItems"></div>
        <div id="emptyCart" class="empty-cart" style="display: none;">
            <i class="fas fa-shopping-cart empty-icon"></i>
            <div class="empty-title">Keranjang Kosong</div>
            <p class="empty-text">Yuk, mulai belanja dan isi keranjangmu!</p>
            <a href="home.php" class="btn-shop">Mulai Belanja</a>
        </div>
    </div>

    <!-- Cart Summary -->
    <div class="cart-summary" id="cartSummary" style="display: none;">
        <div class="summary-row">
            <span>Subtotal</span>
            <span id="subtotal">Rp 0</span>
        </div>
        <div class="summary-row">
            <span>Ongkir</span>
            <span id="shipping">Rp 10.000</span>
        </div>
        <div class="summary-row total">
            <span>Total</span>
            <span class="total-price" id="total">Rp 0</span>
        </div>
        <button class="btn-checkout" onclick="checkout()">
            Checkout Sekarang
        </button>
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
        <a href="cart.php" class="nav-item active">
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
        const shippingCost = 10000;
        
        const formatCurrency = (amount) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        };
        
        const renderCart = () => {
            const cartItems = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            const cartSummary = document.getElementById('cartSummary');
            
            if (cart.length === 0) {
                cartItems.innerHTML = '';
                emptyCart.style.display = 'block';
                cartSummary.style.display = 'none';
                return;
            }
            
            emptyCart.style.display = 'none';
            cartSummary.style.display = 'block';
            
            cartItems.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <img src="../assets/images/ramen${item.id}.jpg" 
                         onerror="this.src='https://via.placeholder.com/80/740938/FFFFFF?text=R'"
                         alt="${item.name}"
                         class="item-image">
                    <div class="item-info">
                        <div class="item-name">${item.name}</div>
                        <div class="item-price">${formatCurrency(item.price)}</div>
                        <div class="item-actions">
                            <div class="quantity-control">
                                <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="qty-value">${item.quantity}</span>
                                <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <i class="fas fa-trash-alt btn-delete" onclick="removeItem(${item.id})"></i>
                        </div>
                    </div>
                </div>
            `).join('');
            
            updateSummary();
        };
        
        const updateSummary = () => {
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const total = subtotal + shippingCost;
            
            document.getElementById('subtotal').textContent = formatCurrency(subtotal);
            document.getElementById('shipping').textContent = formatCurrency(shippingCost);
            document.getElementById('total').textContent = formatCurrency(total);
        };
        
        const updateQuantity = (id, newQuantity) => {
            if (newQuantity <= 0) {
                removeItem(id);
                return;
            }
            
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity = newQuantity;
                localStorage.setItem('cart', JSON.stringify(cart));
                renderCart();
            }
        };
        
        const removeItem = (id) => {
            cart = cart.filter(item => item.id !== id);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
            showToast('Item dihapus');
        };
        
        const clearCart = () => {
            if (cart.length === 0) return;
            
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                localStorage.setItem('cart', JSON.stringify(cart));
                renderCart();
                showToast('Keranjang dikosongkan');
            }
        };
        
        const checkout = () => {
            if (cart.length === 0) return;
            
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) + shippingCost;
            alert(`Checkout berhasil!\nTotal: ${formatCurrency(total)}\n\nFitur pembayaran akan segera hadir.`);
            
            cart = [];
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        };
        
        const showToast = (message) => {
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:#27ae60;color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        };
        
        renderCart();
    </script>
</body>
</html>


