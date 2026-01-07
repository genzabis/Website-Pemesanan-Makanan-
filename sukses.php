<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    header("Location: halaman1.php");
    exit();
}

$order_id = $_GET['order_id'];

// Ambil data order
$sql = "SELECT orders.id, orders.total, orders.created_at
        FROM orders
        WHERE orders.id = ? AND orders.user_id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    header("Location: halaman1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/sukses.css" />
</head>

<body>
    <main class="app-container">
        <img class="wave-pattern-bg" alt="" src="assets/image/bg.png">

        <div class="app-header">
            <div class="header-icon-wrapper" id="backButton">
                <div class="header-icon-bg"></div>
                <img class="header-icon" alt="Back" src="assets/image/back.svg" />
            </div>
            <div class="app-title-wrapper">
                <div class="app-title">PESANAN BERHASIL</div>
            </div>
            <div class="header-icon-wrapper" id="cartIcon">
                <div class="header-icon-bg"></div>
                <img class="header-icon" alt="Cart" src="assets/image/cart.svg" />
            </div>
        </div>

        <div class="main-content">
            <div class="success-card">
                <img src="assets/image/checkmark.svg" alt="Checkmark Success" class="success-icon">
                <h1 class="success-title">Pembayaran Berhasil!</h1>
                <p class="success-message">
                    Terima kasih! Pesanan Anda berhasil dibuat dan pembayaran telah dikonfirmasi.
                    Silakan tunggu pesanan Anda tiba.
                </p>

                <div class="order-details-summary">
                    <p><strong>Nomor Pesanan:</strong> #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></p>
                    <p><strong>Estimasi Waktu Tiba:</strong> 30 - 45 Menit</p>
                </div>

                <button class="action-button primary-button" onclick="window.location.href='halaman1.php'">
                    Kembali ke Beranda
                </button>
                <button class="action-button secondary-button" onclick="window.location.href='maps.php?order_id=<?= $order['id'] ?>'">
                    Lihat Status Pesanan
                </button>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('backButton').addEventListener('click', function() {
            window.location.href = 'halaman1.php';
        });
    </script>
</body>

</html>