<?php
include 'config.php';

if (!isset($_GET['id'])) {
    echo "ID produk tidak ditemukan.";
    exit;
}

$id = $_GET['id'];

// Ambil data produk
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Produk tidak ditemukan.";
    exit;
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $original_price = $_POST['original_price'];
    $discount_price = $_POST['discount_price'];
    $rating = $_POST['rating'];
    $sold = $_POST['sold'];

    // Update tanpa gambar
    if ($_FILES['image']['error'] == 4) {
        $sql = "UPDATE products SET name=?, description=?, original_price=?, discount_price=?, rating=?, sold=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssdddii", $name, $description, $original_price, $discount_price, $rating, $sold, $id);
    } else {
        // Update dengan gambar baru
        $image_name = basename($_FILES['image']['name']);
        $target_dir = "assets/image/";
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

        $sql = "UPDATE products SET name=?, description=?, image=?, original_price=?, discount_price=?, rating=?, sold=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssdddii", $name, $description, $image_name, $original_price, $discount_price, $rating, $sold, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Produk berhasil diupdate'); window.location.href='daftar_produk.php';</script>";
        exit;
    } else {
        echo "Gagal update produk.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
</head>

<body>
    <h2>Edit Produk</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nama Produk:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>

        <label>Harga Asli:</label><br>
        <input type="number" name="original_price" value="<?= $product['original_price'] ?>" required><br><br>

        <label>Harga Diskon:</label><br>
        <input type="number" name="discount_price" value="<?= $product['discount_price'] ?>" required><br><br>

        <label>Rating:</label><br>
        <input type="number" step="0.1" name="rating" value="<?= $product['rating'] ?>" required><br><br>

        <label>Terjual:</label><br>
        <input type="number" name="sold" value="<?= $product['sold'] ?>" required><br><br>

        <label>Gambar (biarkan kosong jika tidak ingin diubah):</label><br>
        <input type="file" name="image"><br><br>
        <img src="assets/image/<?= $product['image'] ?>" width="120"><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>

</html>