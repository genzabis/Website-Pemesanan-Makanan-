<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$shipping = 15000;
$cart_items = [];
$subtotal = 0;

// Ambil item dari cart
$sql = "SELECT c.product_id, c.quantity, p.name, p.image, p.original_price, p.discount_price 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $row['price'] = $row['discount_price'] ?? $row['original_price'];
    $row['total'] = $row['price'] * $row['quantity'];
    $subtotal += $row['total'];
    $cart_items[] = $row;
}

$total = $subtotal + $shipping;

// Simpan order saat tombol ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];

    $order_sql = "INSERT INTO orders (user_id, total, shipping, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $koneksi->prepare($order_sql);
    $stmt->bind_param("iii", $user_id, $total, $shipping);
    $stmt->execute();
    $order_id = $koneksi->insert_id;

    $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt_item = $koneksi->prepare($item_sql);
    foreach ($cart_items as $item) {
        $stmt_item->bind_param("iiii", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt_item->execute();
    }

    $koneksi->query("DELETE FROM cart WHERE user_id = $user_id");

    header("Location: sukses.php?order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, width=device-width">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/payment1.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="assets/css/global.css" />
</head>

<body>
    <?php include 'navigasi.php'; ?>
    <main class="app-container">
        <img class="wave-pattern-bg" alt="" src="assets/image/bg.png">

        <div class="app-header">
            <div class="header-icon-wrapper" id="backButton">
                <div class="header-icon-bg"></div>
                <img class="header-icon" alt="Back" src="assets/image/back.svg" />
            </div>
            <div class="app-title-wrapper">
                <div class="app-title">PEMBAYARAN</div>
            </div>
            <div class="header-icon-wrapper" id="cartIcon">
                <div class="header-icon-bg"></div>
                <img class="header-icon" alt="Cart" src="assets/image/cart.svg" />
            </div>
        </div>

        <form method="POST" class="main-content">
            <div class="payment-section order-summary-section">
                <div class="section-title">Detail Pesanan</div>
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <img src="assets/image/<?= htmlspecialchars($item['image']) ?>" class="item-thumbnail" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="item-info">
                            <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="item-quantity">x<?= $item['quantity'] ?></div>
                        </div>
                        <div class="item-price">Rp <?= number_format($item['total'], 0, ',', '.') ?></div>
                    </div>
                <?php endforeach; ?>
                <div class="price-row"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
                <div class="price-row"><span>Ongkir</span><span>Rp <?= number_format($shipping, 0, ',', '.') ?></span></div>
                <div class="order-total">
                    <div>Total Pembayaran</div>
                    <div class="total-amount">Rp <?= number_format($total, 0, ',', '.') ?></div>
                </div>
            </div>

            <div class="payment-section payment-method-section">
                <div class="section-title">Metode Pembayaran</div>

                <?php
                $payment_methods = [
                    'Transfer Bank' => [
                        'bca' => 'BCA',
                        'bri' => 'BRI',
                        'mandiri' => 'Mandiri'
                    ],
                    'E-Wallet' => [
                        'shopeepay' => 'ShopeePay',
                        'dana' => 'Dana',
                        'ovo' => 'OVO',
                        'gopay' => 'GoPay'
                    ],
                    'Lainnya' => [
                        'credit_card' => 'Kartu Kredit/Debit',
                        'indomaret' => 'Indomaret',
                        'alfamart' => 'Alfamart'
                    ]
                ];

                foreach ($payment_methods as $group => $methods): ?>
                    <div class="payment-option-group">
                        <div class="group-header"><?= $group ?></div>
                        <?php foreach ($methods as $value => $label): ?>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="<?= $value ?>">
                                <img src="assets/image/<?= $value ?>.png" alt="<?= $label ?>" class="method-icon">
                                <span class="method-name"><?= $label ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" name="submit" class="confirm-payment-button">Konfirmasi Pembayaran</button>

        </form>
    </main>

    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            if (!selected) {
                e.preventDefault();
                alert("Mohon pilih metode pembayaran terlebih dahulu.");
            }
        });
    </script>

</body>

</html>