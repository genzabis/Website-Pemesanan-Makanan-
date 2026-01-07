<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "ramenjos");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        // --- PROSES LOGIN ---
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
    } elseif (isset($_POST['register'])) {
        // --- PROSES DAFTAR ---
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $cek = $koneksi->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $cek->bind_param("ss", $username, $email);
        $cek->execute();
        $result = $cek->get_result();

        if ($result->num_rows > 0) {
            $error = "Username atau email sudah terdaftar.";
        } else {
            $stmt = $koneksi->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                $success = "Pendaftaran berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth - Raamenkuu</title>
    <link rel="stylesheet" href="assets/css/login.css" />
</head>

<body>
    <div class="login-content">
        <?php if (isset($error)): ?>
            <div style="color: red; text-align:center;"><?= $error ?></div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <div style="color: green; text-align:center;"><?= $success ?></div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <h2>Login</h2>
        <form method="post" class="form-login">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <hr />

        <!-- REGISTER FORM -->
        <h2>Daftar</h2>
        <form method="post" class="form-login">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="register">Daftar</button>
        </form>
    </div>
</body>

</html>