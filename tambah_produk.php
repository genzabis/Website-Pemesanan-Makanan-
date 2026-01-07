<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $original_price = intval($_POST['original_price']);
    $discount_price = $_POST['discount_price'] !== '' ? intval($_POST['discount_price']) : null;
    $rating = floatval($_POST['rating']);
    $sold = intval($_POST['sold']);

    // Proses upload gambar
    $targetDir = "assets/image/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowTypes = ['jpg', 'jpeg', 'png', 'svg'];
    if (in_array($imageFileType, $allowTypes)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Simpan data ke database
            $stmt = $koneksi->prepare("INSERT INTO products (name, description, image, original_price, discount_price, rating, sold) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssiddi", $name, $description, $imageName, $original_price, $discount_price, $rating, $sold);
            if ($stmt->execute()) {
                $success = "Produk berhasil ditambahkan!";
            } else {
                $error = "Gagal menyimpan produk.";
            }
        } else {
            $error = "Upload gambar gagal.";
        }
    } else {
        $error = "Format file tidak didukung (hanya JPG, PNG, SVG).";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #ff4b2b;
        }

        form label {
            display: block;
            margin-top: 12px;
            font-weight: 500;
        }

        form input,
        form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        form button {
            margin-top: 20px;
            background-color: #ff4b2b;
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }

        .msg {
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Tambah Produk</h2>
        <?php if (isset($success)) echo "<p class='msg' style='color:green;'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='msg' style='color:red;'>$error</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <label>Nama Produk</label>
            <input type="text" name="name" required>

            <label>Deskripsi</label>
            <textarea name="description" rows="3"></textarea>

            <label>Gambar (JPG/PNG/SVG)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.svg" required>

            <label>Harga Asli (Rp)</label>
            <input type="number" name="original_price" required>

            <label>Harga Diskon (Opsional)</label>
            <input type="number" name="discount_price">

            <label>Rating (0 - 5)</label>
            <input type="number" step="0.1" name="rating" value="0">

            <label>Jumlah Terjual</label>
            <input type="number" name="sold" value="0">

            <button type="submit">Tambah Produk</button>
        </form>
    </div>
</body>

</html>