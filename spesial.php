<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/spesial.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="assets/css/global.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <!-- Header -->
        <div class="header">
            <button class="back-btn" onclick="goBack()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="title">SPESIAL</div>
            <button class="cart-btn" onclick="openCart()">
                <i class="fas fa-shopping-cart"></i>
                <div class="cart-badge">3</div>
            </button>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Banner -->
            <div class="banner">
                <h2>DISKON SPESIAL!</h2>
                <p>Dapatkan diskon hingga 30% untuk ramen pilihan</p>
            </div>

            <!-- Section Title -->
            <div class="section-title">Ramen Spesial Minggu Ini</div>

            <!-- Product Grid -->
            <div class="product-grid">
                <div class="product-card" onclick="openProduct('Ramen Pedas Super')">
                    <div class="product-image">
                        <img src="assets/image/ramen1.png" alt="Ramen Pedas Super">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Ramen Pedas</div>
                        <div class="price-row">
                            <span class="original-price">Rp 40.000</span>
                            <span class="discount-price">Rp 10.000</span>
                            <span class="discount-badge">-75%%</span>
                        </div>
                        <div class="rating">
                            <span class="stars">★★★★★</span>
                            <span>120 Terjual</span>
                        </div>
                    </div>
                </div>

                <div class="product-card" onclick="openProduct('Ramen Fusion Keju')">
                    <div class="product-image">
                        <img src="assets/image/ramen2.svg" alt="Ramen Pedas Super">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Ramen Pedas</div>
                        <div class="price-row">
                            <span class="original-price">Rp 40.000</span>
                            <span class="discount-price">Rp 10.000</span>
                            <span class="discount-badge">-75%%</span>
                        </div>
                        <div class="rating">
                            <span class="stars">★★★★☆</span>
                            <span>95 Terjual</span>
                        </div>
                    </div>
                </div>

                <div class="product-card" onclick="openProduct('Ramen Seafood Deluxe')">
                    <div class="product-image">
                        <img src="assets/image/ramen3.svg" alt="Ramen Pedas Super">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Ramen Pedas</div>
                        <div class="price-row">
                            <span class="original-price">Rp 40.000</span>
                            <span class="discount-price">Rp 10.000</span>
                            <span class="discount-badge">-75%%</span>
                        </div>
                        <div class="rating">
                            <span class="stars">★★★★★</span>
                            <span>78 Terjual</span>
                        </div>
                    </div>
                </div>

                <div class="product-card" onclick="openProduct('Ramen Vegan Sehat')">
                    <div class="product-image">
                        <img src="assets/image/ramen4.svg" alt="Ramen Pedas Super">
                    </div>
                    <div class="product-info">
                        <div class="product-name">Ramen Pedas</div>
                        <div class="price-row">
                            <span class="original-price">Rp 40.000</span>
                            <span class="discount-price">Rp 10.000</span>
                            <span class="discount-badge">-75%%</span>
                        </div>
                        <div class="rating">
                            <span class="stars">★★★★☆</span>
                            <span>50 Terjual</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <div class="rectangle-parent">
            <div class="group-item"></div>
            <div class="navigasi">
                <div class="tab-1" id="tab1Container">
                    <a href="halaman1.php">
                        <img class="iconview" alt="Home" src="assets/image/home.svg">
                    </a>
                    <div class="title">Home</div>
                </div>
                <div class="tab-2" id="tab2Container">
                    <a href="maps1.php">
                        <img class="iconview" alt="Map" src="assets/image/maps.svg">
                    </a>
                    <div class="title">Map</div>
                </div>
                <div class="tab-2" id="tab3Container">
                    <div class="iconview">
                        <a href="pesan.php">
                            <img class="icon" alt="Messages" src="assets/image/pesan.svg">
                        </a>
                        <div class="xmarker">
                            <div class="round"></div>
                        </div>
                    </div>
                    <div class="title">Pesan</div>
                </div>
                <div class="tab-4" id="tab4Container">
                    <div class="iconview">
                        <a href="spesial.php">
                            <img class="icon" alt="Special" src="assets/image/favorit.svg">
                        </a>
                        <div class="xmarker1">
                            <div class="div">2</div>
                        </div>
                    </div>
                    <div class="title3">Spesial</div>
                </div>
                <div class="tab-2" id="tab5Container">
                    <a href="profil.php">
                        <img class="iconview" alt="Profile" src="assets/image/profil.svg">
                    </a>
                    <div class="title">Profil</div>
                </div>
            </div>
        </div>

        <script>
            function goBack() {
                alert('Kembali ke halaman sebelumnya');
            }

            function openCart() {
                alert('Membuka keranjang belanja');
            }

            function openProduct(productName) {
                alert('Membuka detail produk: ' + productName);
            }

            function navigate(page) {
                if (page !== 'Spesial') {
                    alert('Navigasi ke: ' + page);
                }
            }
        </script>
    </div>
</body>

</html>