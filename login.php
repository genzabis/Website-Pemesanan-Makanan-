<?php
require_once 'config/config.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    header('Location: pages/home.php');
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = "Email dan password harus diisi!";
    } else {
        try {
            // Connect to database
            $database = new Database();
            $db = $database->getConnection();
            
            // Query user by email
            $query = "SELECT id, username, email, password, role FROM users WHERE email = :email LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch();
                
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    
                    setFlashMessage('success', 'Login berhasil! Selamat datang, ' . $user['username'] . '.');
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        $_SESSION['admin_id'] = $user['id'];
                        $_SESSION['admin_name'] = $user['username'];
                        header('Location: admin/index.php');
                    } else {
                        header('Location: pages/home.php');
                    }
                    exit();
                } else {
                    $error = "Email atau password salah!";
                }
            } else {
                $error = "Email atau password salah!";
            }
        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RAMENKU</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        @font-face {
            font-family: 'Japan Ramen';
            src: url('assets/fonts/JAPAN RAMEN.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }
        
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --secondary: #ff6b6b;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }
        
        .auth-container {
            max-width: 450px;
            width: 100%;
            padding: 1rem;
            max-height: 100vh;
            overflow-y: auto;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .brand-name {
            font-family: 'Japan Ramen', cursive;
            font-size: 3rem;
            font-weight: normal;
            color: var(--primary);
            margin: 0.5rem 0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .auth-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(116, 9, 56, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            padding: 0.75rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(116, 9, 56, 0.3);
        }
        
        .divider {
            text-align: center;
            margin: 1rem 0;
            position: relative;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #dee2e6;
        }
        
        .divider::before { left: 0; }
        .divider::after { right: 0; }
        
        .btn-social {
            border: 2px solid #e9ecef;
            padding: 0.75rem;
            border-radius: 12px;
            transition: all 0.3s;
            background: white;
        }
        
        .btn-social:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Header -->
        <div class="auth-header">
            <p class="text-muted mb-2">SELAMAT DATANG DI</p>
            <h1 class="brand-name">RAMENKU</h1>
            <p class="text-muted">Ramen Enak No 1 di Indonesia</p>
        </div>
        
        <!-- Auth Card -->
        <div class="auth-card">
            <h3 class="mb-3">Sign In</h3>
            <p class="text-muted mb-4">
                Pengguna Baru? <a href="register.php" class="text-decoration-none fw-semibold" style="color: var(--primary);">Buat Akun</a>
            </p>
            
            <!-- Error Alert -->
            <?php if (isset($error)): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div><?= $error ?></div>
            </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" id="loginForm">
                <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Kata Sandi" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Sign In
                </button>
            </form>
            
            <!-- Divider -->
            <div class="divider">
                <span class="bg-white px-3 text-muted">Atau</span>
            </div>
            
            <!-- Social Login -->
            <div class="row g-2">
                <div class="col-6">
                    <button class="btn btn-social w-100">
                        <i class="fab fa-google text-danger"></i> Google
                    </button>
                </div>
                <div class="col-6">
                    <button class="btn btn-social w-100">
                        <i class="fab fa-facebook text-primary"></i> Facebook
                    </button>
                </div>
            </div>
            
            <!-- Demo Credentials -->
            <div class="alert alert-info mt-3" role="alert">
                <small>
                    <strong>Demo Login:</strong><br>
                    User: user@gmail.com / user<br>
                    Admin: admin@ramenku.com / admin
                </small>
            </div>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center mt-3">
            <a href="index.php" class="text-decoration-none text-muted">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Modern JavaScript ES6+ -->
    <script>
        // Form validation with modern JS
        const loginForm = document.getElementById('loginForm');
        
        loginForm.addEventListener('submit', (e) => {
            const email = loginForm.querySelector('[name="email"]').value;
            const password = loginForm.querySelector('[name="password"]').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('Semua field harus diisi!');
            }
        });
        
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
    </script>
</body>
</html>
