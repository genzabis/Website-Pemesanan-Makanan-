<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="initial-scale=1, width=device-width">

    <link rel="stylesheet" href="assets/css/halaman2.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=SF Pro Display:wght@600&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JAPAN RAMEN:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Staatliches:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM Sans:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap" />



</head>

<body>

    <div class="halaman-2">
        <img class="abstract-japanese-wave-pattern-icon" alt="" src="assets/image/bg1.png">

        <div class="home-indicatordark">
            <div class="home-indicator">
            </div>
        </div>
        <div class="raamenkuu">RAAMENKUU</div>
        <div class="halaman-2-inner">
            <div class="rectangle-wrapper">
                <div class="group-child">
                </div>
            </div>
        </div>
        <img class="eeb83b-42f5-46d9-b958-353c1aa7-icon" alt="" src="assets/image/ramen2.svg">

        <div class="ramen-pedas-gila-parent">
            <div class="ramen-pedas-gila">RAMEN Pedas</div>
            <div class="detail">detail</div>
            <div class="rp23000">rp.15.000</div>
        </div>
        <div class="rectangle-parent">
            <div class="group-item">
            </div>
            <div class="navigasi">
                <div class="tab-1" id="tab1Container">
                    <a href="halaman1.php">
                        <img class="iconview" alt="" src="assets/image/home.svg">
                    </a>
                    <div class="title">Home</div>
                </div>
                <div class="tab-2" id="tab2Container">
                    <a href="maps.php">
                        <img class="iconview" alt="" src="assets/image/maps.svg">
                    </a>

                    <div class="title">Map</div>
                </div>
                <div class="tab-2" id="tab3Container">
                    <div class="iconview">
                        <a href="pesan.php">
                            <img class="icon" alt="" src="assets/image/pesan.svg">
                        </a>

                        <div class="xmarker">
                            <div class="round">
                            </div>
                        </div>
                    </div>
                    <div class="title">Pesan</div>
                </div>
                <div class="tab-4" id="tab4Container">
                    <div class="iconview">
                        <a href="spesial.php">
                            <img class="icon" alt="" src="assets/image/favorit.svg">
                        </a>
                        <img class="icon" alt="" src="assets/image/favorit.svg">

                        <div class="xmarker1">
                            <div class="div">2</div>
                        </div>
                    </div>
                    <div class="title3">Spesial</div>
                </div>
                <div class="tab-2" id="tab5Container">
                    <a href="profil.php">
                        <img class="iconview" alt="" src="assets/image/profil.svg">
                    </a>

                    <div class="title">Profil</div>
                </div>
            </div>
        </div>
        <img class="stars-icon" alt="" src="assets/image/stars.svg">

        <div class="ramen-adalah-hidangan-mi">Ramen adalah hidangan mi kuah khas Jepang yang berasal dari Tiongkok. Hidangan ini terdiri dari mie yang disajikan dengan kaldu yang kaya rasa, dan berbagai topping seperti daging, telur, dan sayuran</div>
        <div class="ramen-adalah-hidangan-mi1">Ramen adalah hidangan mi kuah khas Jepang yang berasal dari Tiongkok. Hidangan ini terdiri dari mie yang disajikan dengan kaldu yang kaya rasa, dan berbagai topping seperti daging, telur, dan sayuran</div>
        <div class="group-parent" id="groupContainer3">
            <div class="group-wrapper">
                <div class="rectangle-container">
                    <div class="group-inner">
                    </div>
                </div>
            </div>
            <img class="vector-icon" alt="" src="Vector.svg">

        </div>
        <img class="cart-icon" alt="" src="assets/image/cart.svg" id="cartIcon">

    </div>




    <script>
        var tab1Container = document.getElementById("tab1Container");
        if (tab1Container) {
            tab1Container.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var tab2Container = document.getElementById("tab2Container");
        if (tab2Container) {
            tab2Container.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var tab3Container = document.getElementById("tab3Container");
        if (tab3Container) {
            tab3Container.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var tab4Container = document.getElementById("tab4Container");
        if (tab4Container) {
            tab4Container.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var tab5Container = document.getElementById("tab5Container");
        if (tab5Container) {
            tab5Container.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var groupContainer3 = document.getElementById("groupContainer3");
        if (groupContainer3) {
            groupContainer3.addEventListener("click", function(e) {
                // Add your code here
            });
        }

        var cartIcon = document.getElementById("cartIcon");
        if (cartIcon) {
            cartIcon.addEventListener("click", function(e) {
                // Add your code here
            });
        }
    </script>
</body>

</html>