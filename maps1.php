<?php
// Bagian PHP ini bisa digunakan untuk mengambil data lokasi dari database
// atau untuk menyembunyikan kunci API Anda (direkomendasikan untuk produksi)
// Untuk demo ini, kita akan menempatkan kunci API langsung di JavaScript
// namun ini TIDAK disarankan untuk produksi.
$api_key = 'https://www.google.com/maps/place/Kost+Pria+Purbalingga+rosy/@-7.3845317,109.3489889,17z/data=!3m1!4b1!4m6!3m5!1s0x2e6559fd238f8a61:0xab931e2197266c78!8m2!3d-7.384537!4d109.3515638!16s%2Fg%2F11ghp1vk9y?entry=ttu&g_ep=EgoyMDI1MDYyMy4yIKXMDSoASAFQAw%3D%3D'; // <<< GANTI INI!
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAAMENKUU </title>
    <link rel="stylesheet" href="assets/css/maps1.css" />
    <link rel="stylesheet" href="assets/css/navigasi.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <header class="app-header">
        <button class="back-btn" onclick="history.back()"><i class="fas fa-arrow-left"></i></button>
        <h1>Lokasi Raamenkuu</h1>
        <i class="fas fa-search search-icon"></i>
        <i class="fas fa-filter filter-icon"></i>
    </header>

    <main class="main-content">
        <section class="map-section">
            <div id="map"></div>
            <div class="map-overlay-buttons">
                <button class="my-location-btn" title="Lokasi Saya"><i class="fas fa-crosshairs"></i></button>
                <button class="zoom-in-btn" title="Perbesar"><i class="fas fa-plus"></i></button>
                <button class="zoom-out-btn" title="Perkecil"><i class="fas fa-minus"></i></button>
            </div>
        </section>

        <h2 class="location-list-header">Daftar Lokasi Terdekat</h2>
        <div class="location-list">
            <div class="location-card" data-lat="-6.2088" data-lng="106.8456">
                <div class="location-card-thumbnail">
                    <img src="assets/image/ramen1.png" alt="Ramen Shop 1">
                </div>
                <div class="location-card-info">
                    <h3>Raamenkuu Central (Jakarta Pusat)</h3>
                    <p>Jl. Jend. Sudirman No.10, Jakarta Pusat</p>
                    <p class="distance">2.5 km dari lokasi Anda</p>
                </div>
            </div>

            <div class="location-card" data-lat="-6.2000" data-lng="106.7800">
                <div class="location-card-thumbnail">
                    <img src="assets/image/ramen3.svg" alt="Ramen Shop 2">
                </div>
                <div class="location-card-info">
                    <h3>Raamenkuu Selatan (Jakarta Selatan)</h3>
                    <p>Jl. Gatot Subroto No. 50, Jakarta Selatan</p>
                    <p class="distance">5.8 km dari lokasi Anda</p>
                </div>
            </div>

            <div class="location-card" data-lat="-6.1754" data-lng="106.8270">
                <div class="location-card-thumbnail">
                    <img src="assets/image/ramen4.svg" alt="Ramen Shop 3">
                </div>
                <div class="location-card-info">
                    <h3>Raamenkuu Barat (Jakarta Barat)</h3>
                    <p>Jl. Gajah Mada No. 12, Jakarta Barat</p>
                    <p class="distance">8.1 km dari lokasi Anda</p>
                </div>
            </div>
        </div>
    </main>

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

    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $api_key; ?>&callback=initMap" async defer></script>

    <script>
        let map; // Variabel global untuk peta

        // Data lokasi ramen (bisa diambil dari PHP/database di aplikasi nyata)
        const ramenLocations = [{
                id: 'central',
                name: 'Raamenkuu Central',
                lat: -6.2088,
                lng: 106.8456,
                address: 'Jl. Jend. Sudirman No.10, Jakarta Pusat',
                thumbnail: 'https://via.placeholder.com/80x80?text=Ramen+1'
            },
            {
                id: 'selatan',
                name: 'Raamenkuu Selatan',
                lat: -6.2000,
                lng: 106.7800,
                address: 'Jl. Gatot Subroto No. 50, Jakarta Selatan',
                thumbnail: 'https://via.placeholder.com/80x80?text=Ramen+2'
            },
            {
                id: 'barat',
                name: 'Raamenkuu Barat',
                lat: -6.1754,
                lng: 106.8270,
                address: 'Jl. Gajah Mada No. 12, Jakarta Barat',
                thumbnail: 'https://via.placeholder.com/80x80?text=Ramen+3'
            },
            // Tambahkan lokasi lain di sini
        ];

        // Fungsi inisialisasi peta, dipanggil oleh Google Maps API setelah di-load
        function initMap() {
            // Koordinat pusat peta awal (misalnya, Jakarta)
            const initialLatLng = {
                lat: -6.2000,
                lng: 106.8167
            };

            map = new google.maps.Map(document.getElementById('map'), {
                center: initialLatLng,
                zoom: 12, // Level zoom awal
                mapTypeControl: false, // Sembunyikan kontrol tipe peta
                streetViewControl: false, // Sembunyikan Street View
                fullscreenControl: false // Sembunyikan kontrol fullscreen
            });

            // Tambahkan marker untuk setiap lokasi ramen
            ramenLocations.forEach(location => {
                const marker = new google.maps.Marker({
                    position: {
                        lat: location.lat,
                        lng: location.lng
                    },
                    map: map,
                    title: location.name,
                    // Anda bisa menambahkan ikon kustom di sini
                    // icon: {
                    //     url: 'path/to/your/custom_marker.png', // Ganti dengan path ikon Anda
                    //     scaledSize: new google.maps.Size(30, 30) // Ukuran ikon
                    // }
                });

                // Tambahkan info window (popup saat marker diklik)
                const infoWindow = new google.maps.InfoWindow({
                    content: `
                        <div style="font-family: 'Poppins', sans-serif; padding: 5px; max-width: 200px;">
                            <h4 style="margin: 0 0 5px 0; color: #740938;">${location.name}</h4>
                            <p style="margin: 0 0 5px 0; font-size: 0.9em;">${location.address}</p>
                            <a href="#" style="color: #cc2b52; text-decoration: none; font-size: 0.85em;">Lihat Detail</a>
                        </div>
                    `
                });

                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });
            });

            // Event listener untuk tombol "Lokasi Saya"
            document.querySelector('.my-location-btn').addEventListener('click', () => {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const pos = {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude
                            };
                            map.setCenter(pos);
                            map.setZoom(15); // Zoom lebih dekat ke lokasi pengguna
                            new google.maps.Marker({
                                position: pos,
                                map: map,
                                title: 'Lokasi Anda',
                                icon: { // Contoh ikon lokasi pengguna (bulatan biru)
                                    path: google.maps.SymbolPath.CIRCLE,
                                    scale: 8,
                                    fillColor: '#4285F4',
                                    fillOpacity: 1,
                                    strokeWeight: 0
                                }
                            });
                        },
                        () => {
                            alert('Gagal mendapatkan lokasi Anda. Pastikan izin lokasi diaktifkan.');
                        }
                    );
                } else {
                    alert('Browser/perangkat Anda tidak mendukung geolokasi.');
                }
            });

            // Event listener untuk tombol zoom
            document.querySelector('.zoom-in-btn').addEventListener('click', () => {
                map.setZoom(map.getZoom() + 1);
            });
            document.querySelector('.zoom-out-btn').addEventListener('click', () => {
                map.setZoom(map.getZoom() - 1);
            });

            // Event listener untuk kartu lokasi (klik kartu akan mengarahkan peta)
            document.querySelectorAll('.location-card').forEach(card => {
                card.addEventListener('click', () => {
                    const lat = parseFloat(card.dataset.lat);
                    const lng = parseFloat(card.dataset.lng);
                    map.setCenter({
                        lat,
                        lng
                    });
                    map.setZoom(15); // Zoom lebih dekat ke lokasi yang dipilih
                    // Opsional: Buka info window untuk marker yang sesuai
                });
            });
        }
    </script>
</body>

</html>