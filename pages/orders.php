<?php
require_once '../config/config.php';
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
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root { --primary: #740938; --primary-light: #cc2b52; }
        body { font-family: 'Manrope', sans-serif; background: #f8f9fa; padding-bottom: 80px; }
        .app-header { background: white; padding: 1rem; position: sticky; top: 0; z-index: 999; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 1rem; }
        .back-btn { width: 36px; height: 36px; border-radius: 50%; background: #f8f9fa; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .header-title { font-size: 1.25rem; font-weight: 800; color: #212529; display: flex; align-items: center; gap: 0.5rem; }
        .header-icon { color: var(--primary); }
        .orders-container { padding: 1rem; }
        .order-card { background: white; border-radius: 16px; padding: 1rem; margin-bottom: 0.9rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .order-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e9ecef; }
        .order-id { font-weight: 800; color: #212529; }
        .order-date { font-size: 0.78rem; color: #6c757d; margin-top: 0.25rem; }
        .order-items { font-size: 0.875rem; color: #495057; margin-bottom: 0.75rem; line-height: 1.5; }
        .order-meta { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 0.75rem; }
        .order-total { font-weight: 800; color: var(--primary); font-size: 1rem; }
        .order-status { padding: 0.35rem 0.85rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .order-actions { display: flex; gap: 0.75rem; }
        .btn-reorder, .btn-detail { border: none; padding: 0.65rem 1rem; border-radius: 10px; font-size: 0.875rem; font-weight: 700; width: 100%; }
        .btn-reorder { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; }
        .btn-detail { background: #f1f3f5; color: #495057; }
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
            <i class="fas fa-shopping-bag header-icon"></i>
            Riwayat Pesanan
        </h1>
    </header>

    <div class="orders-container" id="ordersContainer"></div>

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
        const { state, formatCurrency, showToast } = window.RamenkuApp;
        const ordersContainer = document.getElementById('ordersContainer');

        const statusStyle = (status) => {
            switch ((status || '').toLowerCase()) {
                case 'selesai':
                    return { bg: 'rgba(39, 174, 96, 0.12)', color: '#27ae60' };
                case 'dikirim':
                    return { bg: 'rgba(52, 152, 219, 0.12)', color: '#3498db' };
                case 'diproses':
                default:
                    return { bg: 'rgba(243, 156, 18, 0.12)', color: '#f39c12' };
            }
        };

        const renderOrders = () => {
            const orders = state.getOrders();

            if (!orders.length) {
                ordersContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h3 class="mb-2">Belum ada pesanan</h3>
                        <p class="text-muted mb-3">Pesanan Anda akan muncul di sini setelah checkout.</p>
                        <a href="home.php" class="btn btn-primary btn-gradient-primary px-4">Mulai Pesan</a>
                    </div>
                `;
                return;
            }

            ordersContainer.innerHTML = orders.map((order) => {
                const style = statusStyle(order.status);
                return `
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">${order.id}</div>
                                <div class="order-date">${order.date} • ${order.totalItems} item</div>
                            </div>
                            <div class="order-status" style="background:${style.bg};color:${style.color};">${order.status}</div>
                        </div>
                        <div class="order-items"><i class="fas fa-utensils me-2"></i>${order.itemsText}</div>
                        <div class="order-meta">
                            <div class="order-total">${formatCurrency(order.total)}</div>
                            <small class="text-muted">Subtotal ${formatCurrency(order.subtotal)} + Ongkir ${formatCurrency(order.shippingCost)}</small>
                        </div>
                        <div class="order-actions">
                            <button class="btn-detail" onclick="viewDetail('${order.id}')"><i class="fas fa-receipt me-2"></i>Detail</button>
                            <button class="btn-reorder" onclick="reorder('${order.id}')"><i class="fas fa-redo me-2"></i>Pesan Lagi</button>
                        </div>
                    </div>
                `;
            }).join('');
        };

        const viewDetail = (orderId) => {
            const order = state.getOrders().find(item => item.id === orderId);
            if (!order) return;
            alert(`${order.id}\n\n${order.itemsText}\n\nTotal: ${formatCurrency(order.total)}\nStatus: ${order.status}`);
        };

        const reorder = (orderId) => {
            const order = state.getOrders().find(item => item.id === orderId);
            if (!order) return;
            order.items.forEach((item) => state.addToCart(item, item.quantity));
            showToast(`Item dari ${order.id} ditambahkan ke keranjang!`);
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 900);
        };

        window.viewDetail = viewDetail;
        window.reorder = reorder;
 
        renderOrders();
    </script>
</body>
</html>
