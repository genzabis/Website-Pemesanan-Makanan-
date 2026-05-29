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
    <title>Menu Favorit - RAMENKU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root { --primary: #740938; --primary-light: #cc2b52; }
        body { font-family: 'Manrope', sans-serif; background: #f8f9fa; padding-bottom: 80px; }
        .app-header { background: white; padding: 1rem; position: sticky; top: 0; z-index: 999; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 1rem; }
        .back-btn { width: 36px; height: 36px; border-radius: 50%; background: #f8f9fa; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .header-title { font-size: 1.25rem; font-weight: 800; color: #212529; display: flex; align-items: center; gap: 0.5rem; }
        .header-icon { color: var(--primary); }
        .favorites-wrapper { padding: 1rem; }
        .favorites-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .favorite-card { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: relative; }
        .favorite-image { width: 100%; aspect-ratio: 1; object-fit: cover; background: #f8f9fa; }
        .favorite-info { padding: 0.85rem; }
        .favorite-name { font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem; color: #212529; }
        .favorite-rating { display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #6c757d; margin-bottom: 0.5rem; }
        .favorite-price { font-weight: 800; color: var(--primary); font-size: 1rem; }
        .remove-btn { position: absolute; top: 0.6rem; right: 0.6rem; width: 34px; height: 34px; border-radius: 50%; background: white; border: none; display: flex; align-items: center; justify-content: center; color: #e74c3c; box-shadow: 0 2px 8px rgba(0,0,0,0.15); cursor: pointer; }
        .add-cart-btn { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; border: none; padding: 0.65rem; border-radius: 10px; font-size: 0.875rem; font-weight: 700; width: 100%; margin-top: 0.65rem; cursor: pointer; }
        .empty-state { text-align: center; padding: 4rem 1.5rem; }
        .empty-state i { font-size: 4rem; color: #dee2e6; margin-bottom: 1rem; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: white; display: flex; justify-content: space-around; padding: 0.75rem 0; box-shadow: 0 -2px 8px rgba(0,0,0,0.08); z-index: 1000; }
        .nav-item { display: flex; flex-direction: column; align-items: center; gap: 0.25rem; color: #6c757d; text-decoration: none; font-size: 0.7rem; }
        .nav-item.active { color: var(--primary); }
        .nav-item i { font-size: 1.25rem; }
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

    <div class="favorites-wrapper">
        <div class="favorites-grid" id="favoritesGrid"></div>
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

    <script src="../assets/js/app.js"></script>
    <script>
        const { state, products, formatCurrency, showToast } = window.RamenkuApp;
        const favoritesGrid = document.getElementById('favoritesGrid');

        const renderFavorites = () => {
            const favoriteIds = state.getFavorites();
            const favoriteItems = favoriteIds.map(id => products[id]).filter(Boolean);

            if (!favoriteItems.length) {
                favoritesGrid.innerHTML = `
                    <div class="empty-state" style="grid-column:1/-1;">
                        <i class="fas fa-heart-crack"></i>
                        <h3 class="mb-2">Belum ada favorit</h3>
                        <p class="text-muted mb-3">Tambahkan menu yang Anda suka dari halaman Home.</p>
                        <a href="home.php" class="btn btn-primary btn-gradient-primary px-4">Jelajahi Menu</a>
                    </div>
                `;
                return;
            }

            favoritesGrid.innerHTML = favoriteItems.map((item) => `
                <div class="favorite-card">
                    <button class="remove-btn" onclick="removeFavorite(${item.id})">
                        <i class="fas fa-heart"></i>
                    </button>
                    <img src="../assets/images/${item.image}" 
                         alt="${item.name}"
                         class="favorite-image"
                         onerror="this.src='https://via.placeholder.com/300/740938/FFFFFF?text=${encodeURIComponent(item.name)}'">
                    <div class="favorite-info">
                        <div class="favorite-name">${item.name}</div>
                        <div class="favorite-rating">
                            <i class="fas fa-star" style="color:#ffc107;"></i>
                            <span>${item.rating}</span>
                        </div>
                        <div class="favorite-price">${formatCurrency(item.price)}</div>
                        <button class="add-cart-btn" onclick="addFavoriteToCart(${item.id})">
                            <i class="fas fa-cart-plus me-2"></i>Tambah ke Cart
                        </button>
                    </div>
                </div>
            `).join('');
        };

        const removeFavorite = (id) => {
            const result = state.toggleFavorite(id);
            renderFavorites();
            if (!result.isFavorite) {
                showToast('Item dihapus dari favorit');
            }
        };

        const addFavoriteToCart = (id) => {
            const product = products[id];
            if (!product) return;
            state.addToCart(product, 1);
            showToast(`${product.name} ditambahkan ke keranjang!`);
        };

        window.removeFavorite = removeFavorite;
        window.addFavoriteToCart = addFavoriteToCart;

        renderFavorites();
    </script>
</body>
</html>
