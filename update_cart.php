<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cek data POST
if (isset($_POST['cart_id'], $_POST['action'])) {
    $cart_id = (int)$_POST['cart_id'];
    $action = $_POST['action'];

    // Ambil jumlah sekarang
    $stmt = $koneksi->prepare("SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $quantity = $row['quantity'];

        // Tambah atau kurang
        if ($action === 'increase') {
            $quantity++;
        } elseif ($action === 'decrease' && $quantity > 1) {
            $quantity--;
        }

        // Update database
        $update = $koneksi->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $update->bind_param("iii", $quantity, $cart_id, $user_id);
        $update->execute();
    }
}

header("Location: cart.php");
exit();
