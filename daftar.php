<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $cek = $koneksi->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $cek->bind_param("ss", $username, $email);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        $error = "Username atau email sudah digunakan.";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed);
        if ($stmt->execute()) {
            $success = "Pendaftaran berhasil. Silakan <a href='login.php'>login</a>.";
        } else {
            $error = "Gagal mendaftar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/daftar.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JAPAN RAMEN:wght@400&display=swap">
</head>

<body>
    <div class="background-pattern"></div>

    <div class="welcome-section">
        <div class="welcome-text">SELAMAT DATANG DI</div>
        <div class="brand-name">RAAMENKUU</div>
        <img class="brand-logo" src="assets/image/vektorhitam.svg" alt="Logo" style="width: 200px; margin: 10px 0;">
        <div class="brand-tagline">Ramen Enak No 1 di Indonesia</div>
    </div>

    <div class="register-card">
        <h1 class="register-title">Buat Akun Baru</h1>

        <?php if (isset($error)): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="success-message"><?= $success ?></div>
        <?php endif; ?>

        <div class="login-link">
            <span>Sudah punya akun? </span>
            <a href="login.php">Masuk di sini</a>
        </div>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" class="form-input" placeholder=" " required>
                <label class="input-label">Username</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" class="form-input" placeholder=" " required>
                <label class="input-label">Email</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" class="form-input" placeholder=" " required>
                <label class="input-label">Kata Sandi</label>
            </div>

            <button type="submit" class="submit-button">Daftar Sekarang</button>
        </form>

        <div class="divider">
            <span>Atau</span>
        </div>

        <div class="social-buttons">
            <button type="button" class="social-button">
                <img src="assets/image/google.svg" alt="Google">
                <span>Google</span>
            </button>

            <button type="button" class="social-button">
                <img src="assets/image/facebook.svg" alt="Facebook">
                <span>Facebook</span>
            </button>
        </div>
    </div>
</body>

</html>