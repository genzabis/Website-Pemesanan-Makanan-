<?php
session_start();
require 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil ID dari parameter URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data produk dari database
$query = $koneksi->prepare("SELECT * FROM products WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$product = $result->fetch_assoc();

// Jika produk tidak ditemukan
if (!$product) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU <?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="assets/css/halaman2.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Staatliches:wght@400&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap">
</head>

<body>
    <!-- Background Pattern -->
    <img class="bg-pattern" src="assets/image/bg1.png" alt="Japanese wave pattern">

    <!-- Header -->
    <header class="header">
        <button class="back-button" id="backButton">
            <img src="assets/image/back.svg" alt="Back" width="20">
        </button>
        <div class="brand-logo">RAAMENKUU</div>
        <button class="cart-button" id="cartButton">
            <img class="cart-icon" src="assets/image/cart.svg" alt="Cart" width="20">
        </button>
    </header>

    <!-- Product Image -->
    <div class="product-image-container">
        <img src="assets/image/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
    </div>

    <!-- Product Info -->
    <section class="product-info">
        <h1 class="product-name"><?= htmlspecialchars($product['name']) ?></h1>
        <div class="product-price">
            Rp <?= number_format($product['discount_price'] ?? $product['original_price'], 0, ',', '.') ?>
            <?php if (!empty($product['discount_price'])): ?>
                <div class="product-price">
                    <del>Rp <?= number_format($product['original_price'], 0, ',', '.') ?></del><br>
                    <strong>Rp <?= number_format($product['discount_price'], 0, ',', '.') ?></strong>
                </div>
            <?php else: ?>
                <div class="product-price">
                    Rp <?= number_format($product['original_price'], 0, ',', '.') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="rating">
            <img class="stars" src="assets/image/stars.svg" alt="Rating">
            <span><?= number_format($product['rating'], 1) ?> (<?= $product['sold'] ?> terjual)</span>
        </div>

        <p class="product-description">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </p>

        <div class="action-buttons">
            <button class="action-btn favorite-btn">
                <img src="assets/image/favorit.svg" alt="Favorite" width="20">
                Favorite
            </button>
            <button class="action-btn add-to-cart-btn" id="addToCartBtn">
                Add to Cart
            </button>
        </div>
    </section>

    <!-- Hidden Form untuk Add to Cart -->
    <form id="addCartForm" action="cart.php" method="post">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <input type="hidden" name="quantity" value="1">
    </form>

    <!-- Bottom Navigation -->
    <div class="rectangle-parent">
        <div class="group-item"></div>
        <div class="navigasi">
            <div class="tab-1"><a href="halaman1.php"><img class="iconview" src="assets/image/home.svg">
                    <div class="title">Home</div>
                </a></div>
            <div class="tab-2"><a href="maps1.php"><img class="iconview" src="assets/image/maps.svg">
                    <div class="title">Map</div>
                </a></div>
            <div class="tab-2">
                <a href="pesan.php">
                    <div class="iconview">
                        <img class="icon" src="assets/image/pesan.svg">
                        <div class="xmarker">
                            <div class="round"></div>
                        </div>
                    </div>
                    <div class="title">Pesan</div>
                </a>
            </div>
            <div class="tab-4">
                <a href="spesial.php">
                    <div class="iconview">
                        <img class="icon" src="assets/image/favorit.svg">
                        <div class="xmarker1">
                            <div class="div">2</div>
                        </div>
                    </div>
                    <div class="title3">Spesial</div>
                </a>
            </div>
            <div class="tab-2"><a href="profil.php"><img class="iconview" src="assets/image/profil.svg">
                    <div class="title">Profil</div>
                </a></div>
        </div>
    </div>

    <script>
        document.getElementById('backButton').addEventListener('click', () => history.back());
        document.getElementById('cartButton').addEventListener('click', () => location.href = 'cart.php');
        document.getElementById('addToCartBtn').addEventListener('click', () => {
            document.getElementById('addCartForm').submit();
        });

        const favoriteBtn = document.querySelector('.favorite-btn');
        favoriteBtn.addEventListener('click', function() {
            this.classList.toggle('active');
            const img = this.querySelector('img');
            if (this.classList.contains('active')) {
                img.src = "assets/image/favorit-filled.svg";
                this.innerHTML = '<img src="assets/image/favorit-filled.svg" alt="Favorite" width="20"> Favorited';
            } else {
                img.src = "assets/image/favorit.svg";
                this.innerHTML = '<img src="assets/image/favorit.svg" alt="Favorite" width="20"> Favorite';
            }
        });
    </script>
</body>

</html>