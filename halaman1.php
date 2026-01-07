<?php
session_start();
require 'config.php';

// Ambil semua produk dari database
$query = "SELECT * FROM products ORDER BY id DESC";
$result = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/halaman1.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="assets/css/global.css" />
    <!-- Tambahkan ini di <head> -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include 'navigasi.php'; ?>
    <!-- Header Section -->
    <header class="header">
        <img class="header-pattern" src="assets/image/bg.png" alt="Japanese wave pattern">
        <div class="header-content">
            <div class="user-bar">
                <div class="user-greeting">Hai, Niam</div>
                <div class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <div class="cart-badge">3</div>
                </div>
            </div>
            <div class="search-bar">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Cari Ramen...">
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Promo Banner Section -->
        <section class="promo-section">
            <h2 class="section-title">Promo Spesial</h2>
            <div class="promo-slider">
                <div class="promo-card">
                    <div class="promo-content">
                        <div class="promo-text">Get</div>
                        <div class="promo-highlight">50% OFF</div>
                        <div class="promo-text">On first 03 order</div>
                    </div>
                    <img class="promo-image" src="assets/image/ramen1.png" alt="Special Ramen">
                </div>
                <div class="promo-card secondary">
                    <div class="promo-content">
                        <div class="promo-text">Special</div>
                        <div class="promo-highlight">BUY 1 GET 1</div>
                        <div class="promo-text">Weekend special</div>
                    </div>
                    <img class="promo-image" src="assets/image/ramen2.svg" alt="Special Ramen">
                </div>
                <div class="promo-card">
                    <div class="promo-content">
                        <div class="promo-text">New User</div>
                        <div class="promo-highlight">FREE TOPPING</div>
                        <div class="promo-text">First order only</div>
                    </div>
                    <img class="promo-image" src="assets/image/ramen3.svg" alt="Special Ramen">
                </div>
            </div>
        </section>

        <!-- Menu Section -->
        <div class="menu-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="menu-card">
                    <a href="halaman2.php?id=<?= $row['id'] ?>">
                        <img class="menu-image" src="assets/image/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    </a>
                    <h3 class="menu-name"><?= htmlspecialchars($row['name']) ?></h3>
                    <div class="menu-price">
                        <span class="price">
                            <?php if ($row['discount_price']): ?>
                                <s style="color: gray; font-size: 12px;">Rp<?= number_format($row['original_price'], 0, ',', '.') ?></s><br>
                                <b>Rp<?= number_format($row['discount_price'], 0, ',', '.') ?></b>
                            <?php else: ?>
                                Rp<?= number_format($row['original_price'], 0, ',', '.') ?>
                            <?php endif; ?>
                        </span>

                        <!-- Tombol tambah ke cart -->
                        <form action="add_to_cart.php" method="post">
                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="add-button">
                                <i class="fas fa-plus" style="color: white;"></i>
                            </button>
                        </form>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </main>

    <!-- Bottom Navigation -->
    <!-- Navigasi baru (mengganti bottom-navigation) -->
    <div class="rectangle-parent">
        <div class="group-item"></div>
        <div class="navigasi">
            <div class="tab-1" id="tab1Container">
                <a href="halaman1.php">
                    <img class="iconview" alt="Home" src="assets/image/home.svg">
                </a>
                <div class="title">Home</div>
            </div>
            <div class="tab-2" id="tab2Container">
                <a href="maps1.php">
                    <img class="iconview" alt="Map" src="assets/image/maps.svg">
                </a>
                <div class="title">Map</div>
            </div>
            <div class="tab-2" id="tab3Container">
                <div class="iconview">
                    <a href="pesan.php">
                        <img class="icon" alt="Messages" src="assets/image/pesan.svg">
                    </a>
                    <div class="xmarker">
                        <div class="round"></div>
                    </div>
                </div>
                <div class="title">Pesan</div>
            </div>
            <div class="tab-4" id="tab4Container">
                <div class="iconview">
                    <a href="spesial.php">
                        <img class="icon" alt="Special" src="assets/image/favorit.svg">
                    </a>
                    <div class="xmarker1">
                        <div class="div">2</div>
                    </div>
                </div>
                <div class="title3">Spesial</div>
            </div>
            <div class="tab-2" id="tab5Container">
                <a href="profil.php">
                    <img class="iconview" alt="Profile" src="assets/image/profil.svg">
                </a>
                <div class="title">Profil</div>
            </div>
        </div>
    </div>

    <script>
        // Simple script for navigation
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Remove active class from all items
                document.querySelectorAll('.nav-item').forEach(navItem => {
                    navItem.classList.remove('active');
                });
                // Add active class to clicked item
                this.classList.add('active');
            });
        });

        // Cart icon click handler
        document.querySelector('.cart-icon').addEventListener('click', function() {
            window.location.href = 'cart.php';
        });
    </script>
</body>

</html>