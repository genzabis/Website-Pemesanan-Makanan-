<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/pesan.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;800&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JAPAN+RAMEN:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Staatliches:wght@400&display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" />
</head>

<body>

    <?php include 'navigasi.php'; ?>
    <div class="chat-container">

        <div class="chat-header">
            <div class="header-title">Chat</div>
            <div class="header-actions">
                <div class="header-icon-wrapper">
                    <div class="header-icon-bg"></div>
                    <img class="header-icon" alt="Search Chat" src="assets/image/Search.svg" />
                </div>
                <div class="header-icon-wrapper">
                    <div class="header-icon-bg"></div>
                    <img class="header-icon" alt="More Options" src="assets/image/more.svg" />
                </div>
            </div>
        </div>

        <div class="chat-filters">
            <div class="filter-item active">Semua</div>
            <div class="filter-item">Belum Dibaca</div>
            <div class="filter-item">Pembeli</div>
            <div class="filter-item">Penjual</div>
        </div>

        <div class="chat-list">
            <div class="chat-item unread">
                <div class="chat-avatar">
                    <img src="assets/image/profil.svg" alt="Avatar Toko Ramen Sejati">
                </div>
                <div class="chat-content">
                    <div class="chat-meta">
                        <div class="chat-name">Toko Ramen Sejati</div>
                        <div class="chat-time">10:30 AM</div>
                    </div>
                    <div class="chat-preview">
                        <p>Halo, pesanan Anda akan segera dikirim!</p>
                        <div class="unread-badge">2</div>
                    </div>
                </div>
            </div>

            <div class="chat-item">
                <div class="chat-avatar">
                    <img src="assets/image/profil.svg" alt="Avatar Naufal (Customer)">
                </div>
                <div class="chat-content">
                    <div class="chat-meta">
                        <div class="chat-name">Naufal</div>
                        <div class="chat-time">Kemarin</div>
                    </div>
                    <div class="chat-preview">
                        <p>Oke, terima kasih banyak ya!</p>
                    </div>
                </div>
            </div>

            <div class="chat-item unread">
                <div class="chat-avatar">
                    <img src="assets/image/profil.svg" alt="Avatar Admin RAAMENKUU">
                </div>
                <div class="chat-content">
                    <div class="chat-meta">
                        <div class="chat-name">Admin RAAMENKUU</div>
                        <div class="chat-time">Selasa</div>
                    </div>
                    <div class="chat-preview">
                        <p>Dapatkan voucher diskon 15% untuk...</p>
                        <div class="unread-badge">1</div>
                    </div>
                </div>
            </div>

            <div class="chat-item">
                <div class="chat-avatar">
                    <img src="assets/image/profil.svg" alt="Avatar Kurir Pengantar">
                </div>
                <div class="chat-content">
                    <div class="chat-meta">
                        <div class="chat-name">Kurir Pengantar</div>
                        <div class="chat-time">22 Juni</div>
                    </div>
                    <div class="chat-preview">
                        <p>Sudah sampai di depan rumah ya kak.</p>
                    </div>
                </div>
            </div>

            <div class="chat-item">
                <div class="chat-avatar">
                    <img src="assets/image/profil.svg" alt="Avatar Customer 2">
                </div>
                <div class="chat-content">
                    <div class="chat-meta">
                        <div class="chat-name">Rizky</div>
                        <div class="chat-time">21 Juni</div>
                    </div>
                    <div class="chat-preview">
                        <p>Apakah ada promo untuk pembelian banyak?</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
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
        // Skrip untuk navigasi bawah (sesuaikan path jika perlu)
        document.getElementById("navHome").addEventListener("click", function(event) {
            event.preventDefault();
            window.location.href = 'index.php';
        });
        document.getElementById("navMap").addEventListener("click", function(event) {
            event.preventDefault();
            window.location.href = 'maps.php';
        });
        document.getElementById("navMessages").addEventListener("click", function(event) {
            event.preventDefault();
            window.location.href = 'pesan.php';
        });
        document.getElementById("navSpecial").addEventListener("click", function(event) {
            event.preventDefault();
            window.location.href = 'spesial.php';
        });
        document.getElementById("navProfile").addEventListener("click", function(event) {
            event.preventDefault();
            window.location.href = 'profil.php';
        });

        // Tambahan: Tambahkan event listener untuk setiap item chat
        document.querySelectorAll('.chat-item').forEach(item => {
            item.addEventListener('click', () => {
                alert('Membuka chat dengan ' + item.querySelector('.chat-name').textContent);
                // Anda bisa mengarahkan ke halaman detail chat di sini
                // window.location.href = 'chat_detail.html?id=' + chatId;
            });
        });
    </script>
</body>

</html>