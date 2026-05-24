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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            overflow-x: hidden;
            margin: 0;
        }
        
        .landing-hero {
            min-height: 100vh;
            height: 100vh;
            background: linear-gradient(180deg, #de7c7d, #cc2b52 21.9%, #af1740 48.31%, var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
            padding: 2rem 1rem;
            overflow: hidden;
        }
        
        .logo-ramen {
            width: 120px;
            height: 120px;
            animation: float 3s ease-in-out infinite;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .brand-title {
            font-family: 'Japan Ramen', cursive;
            font-size: 3.5rem;
            font-weight: normal;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            margin-bottom: 0.5rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        
        .brand-underline {
            width: 150px;
            height: 3px;
            background: white;
            margin: 1rem auto;
            border-radius: 2px;
        }
        
        .brand-tagline {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            font-weight: 400;
        }
        
        .slider-dots {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            margin: 1.5rem 0;
        }
        
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .dot:hover {
            background: rgba(255,255,255,0.6);
        }
        
        .dot.active {
            background: white;
            width: 32px;
            border-radius: 5px;
        }
        
        .btn-get-started {
            background: white;
            color: var(--primary);
            padding: 0.875rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 50px;
            border: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
        }
        
        .btn-get-started:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.4);
            background: #f8f9fa;
            color: var(--primary);
        }
        
        .btn-get-started:active {
            transform: translateY(-1px);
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
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .brand-title {
                font-size: 2.5rem;
                letter-spacing: 2px;
            }
            
            .logo-ramen {
                width: 100px;
                height: 100px;
            }
            
            .brand-tagline {
                font-size: 1rem;
            }
            
            .btn-get-started {
                padding: 0.75rem 2rem;
                font-size: 1rem;
            }
            
            .brand-underline {
                width: 120px;
            }
        }
        
        @media (max-width: 480px) {
            .brand-title {
                font-size: 2rem;
                letter-spacing: 1px;
            }
            
            .logo-ramen {
                width: 80px;
                height: 80px;
                margin-bottom: 1rem;
            }
            
            .brand-tagline {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }
            
            .btn-get-started {
                padding: 0.625rem 1.75rem;
                font-size: 0.95rem;
            }
            
            .scroll-indicator {
                bottom: 20px;
            }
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
