<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $koneksi->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: halaman1.php");
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/login.css" />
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

    <div class="login-card">
        <h1 class="login-title">Sign In</h1>

        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>

        <div class="register-link">
            <span>Pengguna Baru? </span>
            <a href="daftar.php">Buat Akun</a>
        </div>

        <form method="POST">
            <div class="input-group">
                <input type="email" name="email" class="form-input" placeholder=" " required>
                <label class="input-label">Email</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" class="form-input" placeholder=" " required>
                <label class="input-label">Kata Sandi</label>
            </div>

            <button type="submit" class="submit-button">Sign In</button>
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