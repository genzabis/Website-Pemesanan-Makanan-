<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil order terbaru user
$order_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $koneksi->prepare($order_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    echo "<script>alert('Belum ada pesanan.'); window.location.href='halaman1.php';</script>";
    exit();
}

$order_id = $order['id'];
$status = $order['status'];
$shipping = $order['shipping'];
$total = $order['total'];

$item_sql = "SELECT oi.quantity, oi.price, p.name, p.image, p.description FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
$stmt = $koneksi->prepare($item_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();
$order_items = [];
while ($row = $items_result->fetch_assoc()) {
    $order_items[] = $row;
}

$status_progress = [
    'dipesan' => 25,
    'disiapkan' => 50,
    'dikirim' => 75,
    'sampai' => 100
];
$progress = $status_progress[$status] ?? 25;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/maps.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="brand-container">
            <img src="assets/image/RAAMENKUU.svg" alt="RAAMENKUU" class="brand-logo" />
        </div>

        <div class="map-box">
            <div id="map">PETA LOKASI PENGANTARAN</div>
            <div class="map-overlay"></div>
        </div>

        <div class="info-box">
            <div class="info-header">
                <div class="info-left">
                    <div class="profile-circle pulse">S</div>
                    <div>
                        <div class="courier-name">SUPRIANTO</div>
                        <div class="star">★★★★☆</div>
                    </div>
                </div>
                <div class="icons">
                    <i class="fas fa-phone-alt"></i>
                    <i class="fas fa-comment-dots"></i>
                </div>
            </div>

            <div class="eta">
                <div class="eta-time">ESTIMASI 30 - 45 MENIT</div>
                <div class="eta-desc">
                    <span><i class="fas fa-clock"></i> 30 MENIT</span>
                    <span><i class="fas fa-map-marker-alt"></i> 5KM</span>
                </div>
            </div>
        </div>

        <div class="progress-container">
            <div class="progress-title">
                <span>Status Pengantaran</span>
                <span><?= $progress ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $progress ?>%"></div>
            </div>
            <div class="progress-steps">
                <?php
                $steps = ['dipesan', 'disiapkan', 'dikirim', 'sampai'];
                foreach ($steps as $step):
                    $step_done = $status_progress[$step] <= $progress;
                    $is_active = $status === $step;
                ?>
                    <div class="step">
                        <div class="step-icon-wrapper">
                            <div class="step-icon <?= $step_done ? 'completed' : '' ?> <?= $is_active ? 'active' : '' ?>">
                                <?= $step_done ? '&#10003;' : '' ?>
                            </div>
                        </div>
                        <div class="step-label <?= $is_active ? 'active' : '' ?>"><?= ucfirst($step) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="order-details">
            <div class="order-title">Detail Pesanan</div>
            <?php foreach ($order_items as $item): ?>
                <div class="order-item">
                    <div class="item-info">
                        <img src="assets/image/<?= $item['image'] ?>" class="item-image">
                        <div>
                            <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="item-desc"><?= htmlspecialchars($item['description']) ?></div>
                        </div>
                    </div>
                    <div class="item-price">Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></div>
                </div>
            <?php endforeach; ?>
            <div class="order-total">
                <span>Total</span>
                <span>Rp<?= number_format($total, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</body>

</html>