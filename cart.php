<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Tangani form add to cart dari halaman detail produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Cek apakah produk sudah ada di cart
    $cek = $koneksi->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $cek->bind_param("ii", $user_id, $product_id);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        // Jika sudah ada, update jumlah
        $row = $result->fetch_assoc();
        $new_quantity = $row['quantity'] + $quantity;
        $update = $koneksi->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_quantity, $row['id']);
        $update->execute();
    } else {
        // Jika belum ada, insert baru
        $insert = $koneksi->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
    }

    // Redirect agar tidak menambah item saat refresh
    header("Location: cart.php");
    exit();
}

// Siapkan prepared statement
$stmt = $koneksi->prepare("SELECT 
        c.id AS cart_id, 
        p.id AS product_id, 
        p.name, 
        p.image, 
        p.original_price, 
        p.discount_price, 
        c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?");

if (!$stmt) {
    die("Prepare failed: " . $koneksi->error);
}

// Jalankan statement
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Ambil data cart
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
}

// Hitung subtotal
$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] !== null ? $item['discount_price'] : $item['original_price'];
    $subtotal += $price * $item['quantity'];
}

$shipping = 15000;
$total = $subtotal + $shipping;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU - Cart</title>
    <link rel="stylesheet" href="assets/css/cart.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Staatliches:wght@400&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <img class="bg-pattern" src="assets/image/bg.png" alt="Japanese wave pattern">
    <div class="brand-logo">
        <img src="assets/image/RAAMENKUU.svg" alt="RAAMENKUU Logo">
    </div>
    <header class="header">
        <div class="back-button" onclick="window.location.href='halaman1.php';">
            <img src="assets/image/back.svg" alt="Back">
        </div>
        <h1 class="cart-title">CART</h1>
        <div class="cart-icon">
            <img src="assets/image/cart.svg" alt="Cart">
            <div class="cart-badge"><?php echo array_sum(array_column($cart_items, 'quantity')); ?></div>
        </div>
    </header>

    <div class="main-content">
        <main class="cart-container">
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="assets/image/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                    <div class="item-details">
                        <h3 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <div class="item-price">Rp <?php echo number_format($item['discount_price'] ?? $item['original_price'], 0, ',', '.'); ?></div>
                        <div class="quantity-control">
                            <form action="update_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <input type="hidden" name="action" value="decrease">
                                <button class="quantity-btn minus">-</button>
                            </form>
                            <span class="quantity"><?php echo $item['quantity']; ?></span>
                            <form action="update_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <input type="hidden" name="action" value="increase">
                                <button class="quantity-btn plus">+</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </main>
    </div>

    <section class="checkout-section">
        <div class="price-row">
            <span class="price-label">Subtotal</span>
            <span class="price-value">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
        </div>
        <div class="price-row">
            <span class="price-label">Ongkir</span>
            <span class="price-value">Rp <?php echo number_format($shipping, 0, ',', '.'); ?></span>
        </div>
        <div class="price-row total-row">
            <span class="price-label">Total</span>
            <span class="price-value">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
        </div>
        <button class="checkout-btn" onclick="window.location.href='payment1.php'">CHECK OUT</button>
    </section>
</body>

</html>