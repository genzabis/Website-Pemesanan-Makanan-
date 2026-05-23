<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RAMENKU - Ramen Enak No 1 di Indonesia">
    <title>RAMENKU - Ramen Enak No 1 di Indonesia</title>
    
    <!-- Bootstrap 5.3 (Latest) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --secondary: #ff6b6b;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            overflow-x: hidden;
        }
        
        .landing-hero {
            min-height: 100vh;
            background: linear-gradient(180deg, #de7c7d, #cc2b52 21.9%, #af1740 48.31%, var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
        }
        
        .logo-ramen {
            width: 150px;
            height: 150px;
            animation: float 3s ease-in-out infinite;
            margin-bottom: 2rem;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .brand-title {
            font-size: 4rem;
            font-weight: 800;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }
        
        .brand-underline {
            width: 200px;
            height: 4px;
            background: white;
            margin: 1.5rem auto;
        }
        
        .brand-tagline {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 3rem;
        }
        
        .slider-dots {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin: 2rem 0;
        }
        
        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .dot.active {
            background: white;
            width: 40px;
            border-radius: 6px;
        }
        
        .btn-get-started {
            background: white;
            color: var(--primary);
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: all 0.3s;
        }
        
        .btn-get-started:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            background: #f8f9fa;
        }
        
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
    </style>
</head>
<body>
    <!-- Landing Hero Section -->
    <section class="landing-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Logo -->
                    <img src="assets/images/ramen-logo.png" alt="Ramen Logo" class="logo-ramen" 
                         onerror="this.src='https://via.placeholder.com/150/740938/FFFFFF?text=RAMEN'">
                    
                    <!-- Brand Title -->
                    <h1 class="brand-title">RAMENKU</h1>
                    
                    <!-- Underline -->
                    <div class="brand-underline"></div>
                    
                    <!-- Tagline -->
                    <p class="brand-tagline">Ramen Enak No 1 di Indonesia</p>
                    
                    <!-- Slider Dots -->
                    <div class="slider-dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    
                    <!-- CTA Button -->
                    <a href="login.php" class="btn btn-get-started">
                        Get Started <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down fa-2x text-white opacity-75"></i>
        </div>
    </section>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript ES6+ -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Modern JavaScript ES6+ - Slider Dots Animation
        const dots = document.querySelectorAll('.dot');
        let currentDot = 0;
        
        const rotateDots = () => {
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentDot].classList.add('active');
            currentDot = (currentDot + 1) % dots.length;
        };
        
        // Auto rotate every 3 seconds
        setInterval(rotateDots, 3000);
        
        // Click handler
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                dots.forEach(d => d.classList.remove('active'));
                dot.classList.add('active');
                currentDot = index;
            });
        });
    </script>
</body>
</html>
