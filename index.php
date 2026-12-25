<?php
// =====================================
// DATA MENU MAKANAN RASAKITA
// =====================================

// Data sementara sebelum menggunakan database.
$menus = [
    ["nama" => "Nasi Goreng", "kategori" => "Makanan", "harga" => 18000, "gambar" => "assets/image/makanan/nasi-goreng.jpg", "deskripsi" => "Nasi goreng dengan telur dan sayuran."],
    ["nama" => "Mie Ayam", "kategori" => "Makanan", "harga" => 15000, "gambar" => "assets/image/makanan/mie-ayam.jpg", "deskripsi" => "Mie ayam dengan topping ayam pilihan."],
    ["nama" => "Ayam Geprek", "kategori" => "Makanan", "harga" => 20000, "gambar" => "assets/image/makanan/ayam-geprek.jpg", "deskripsi" => "Ayam crispy dengan sambal pedas."],
    ["nama" => "Bakso Kuah", "kategori" => "Makanan", "harga" => 18000, "gambar" => "assets/image/makanan/bakso-kuah.jpg", "deskripsi" => "Bakso kuah hangat dengan mie."],
    ["nama" => "Soto Ayam", "kategori" => "Makanan", "harga" => 17000, "gambar" => "assets/image/makanan/soto-ayam.jpg", "deskripsi" => "Soto ayam gurih dengan telur."],
    ["nama" => "Es Coklat", "kategori" => "Minuman", "harga" => 12000, "gambar" => "assets/image/minuman/es-coklat.jpg", "deskripsi" => "Minuman coklat dingin yang creamy."],
    ["nama" => "Es Kopi Susu", "kategori" => "Minuman", "harga" => 12000, "gambar" => "assets/image/minuman/es-kopi-susu.jpg", "deskripsi" => "Kopi susu dingin dengan rasa creamy."],
    ["nama" => "Es Teh Manis", "kategori" => "Minuman", "harga" => 7000, "gambar" => "assets/image/minuman/es-teh-manis.jpg", "deskripsi" => "Es teh manis yang segar."],
    ["nama" => "Jus Jeruk", "kategori" => "Minuman", "harga" => 10000, "gambar" => "assets/image/minuman/jus-jeruk.jpg", "deskripsi" => "Jus jeruk segar pilihan."],
    ["nama" => "Matcha Latte", "kategori" => "Minuman", "harga" => 15000, "gambar" => "assets/image/minuman/matcha-latte.jpg", "deskripsi" => "Matcha latte dingin yang lembut."],
    ["nama" => "Kentang Goreng", "kategori" => "Camilan", "harga" => 12000, "gambar" => "assets/image/cemilan/kentang-goreng.jpg", "deskripsi" => "Kentang goreng renyah dan gurih."],
    ["nama" => "Pisang Goreng", "kategori" => "Camilan", "harga" => 8000, "gambar" => "assets/image/cemilan/pisang-goreng.jpg", "deskripsi" => "Pisang goreng renyah hangat."],
    ["nama" => "Risol Mayo", "kategori" => "Camilan", "harga" => 9000, "gambar" => "assets/image/cemilan/risol-mayo.jpg", "deskripsi" => "Risol isi mayones yang gurih."],
    ["nama" => "Tahu Isi", "kategori" => "Camilan", "harga" => 8000, "gambar" => "assets/image/cemilan/tahu-isi.jpg", "deskripsi" => "Tahu isi sayuran yang renyah."],
    ["nama" => "Tempe Mendoan", "kategori" => "Camilan", "harga" => 8000, "gambar" => "assets/image/cemilan/tempe-mendoan.jpg", "deskripsi" => "Tempe mendoan hangat dan gurih."]
];

// Fungsi untuk mengubah angka menjadi format Rupiah.
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RasaKita - Katalog Makanan</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container navbar">

            <a href="index.php" class="logo">
                Rasa<span>Kita.</span>
            </a>

            <nav>
                <a href="#beranda">Beranda</a>
                <a href="#menu">Menu Makanan</a>
                <a href="#tentang">Tentang</a>
            </nav>

            <a href="#menu" class="btn-header">
                Lihat Menu
            </a>

        </div>
    </header>


    <!-- HERO / BERANDA -->
    <section class="hero" id="beranda">

        <div class="container hero-content">

            <div class="hero-text">

                <span class="subtitle">
                    SELAMAT DATANG DI RASAKITA
                </span>

                <h1>
                    Temukan Rasa,
                    <span>Nikmati Cerita.</span>
                </h1>

                <p>
                    Pilihan makanan dan minuman favorit
                    dengan rasa istimewa untuk menemani
                    setiap momen kamu.
                </p>

                <a href="#menu" class="btn-primary">
                    Jelajahi Menu
                </a>

            </div>

            <div class="hero-image">
                <img
                    src="assets/image/makanan/nasi-goreng.jpg"
                    alt="Hidangan makanan RasaKita">
            </div>

        </div>

    </section>


    <!-- KATALOG MAKANAN -->
    <section class="menu-section" id="menu">

        <div class="container">

            <div class="section-heading">

                <span class="subtitle">MENU PILIHAN</span>

                <h2>Jelajahi Menu Kami</h2>

                <p>
                    Temukan berbagai pilihan makanan
                    dan minuman favoritmu.
                </p>

            </div>


            <!-- PENCARIAN -->
            <div class="menu-controls">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari makanan favoritmu...">

                <div class="category-buttons">

                    <button class="category-btn active" data-category="Semua">
                        Semua
                    </button>

                    <button class="category-btn" data-category="Makanan">
                        Makanan
                    </button>

                    <button class="category-btn" data-category="Minuman">
                        Minuman
                    </button>

                    <button class="category-btn" data-category="Camilan">
                        Camilan
                    </button>

                </div>

            </div>


            <!-- DAFTAR PRODUK -->
            <div class="menu-grid" id="menuGrid">

                <?php foreach ($menus as $menu): ?>

                    <div class="menu-card"
                        data-category="<?= htmlspecialchars($menu['kategori']) ?>"
                        data-name="<?= htmlspecialchars($menu['nama']) ?>">

                        <div class="menu-image">

                            <img
                                src="<?= htmlspecialchars($menu['gambar']) ?>"
                                alt="<?= htmlspecialchars($menu['nama']) ?>">

                            <span class="category-label">
                                <?= htmlspecialchars($menu['kategori']) ?>
                            </span>

                        </div>

                        <div class="menu-info">

                            <h3>
                                <?= htmlspecialchars($menu['nama']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($menu['deskripsi']) ?>
                            </p>

                            <div class="menu-footer">

                                <strong>
                                    <?= rupiah($menu['harga']) ?>
                                </strong>

                                <a
                                    href="https://wa.me/6281234567890?text=Halo%20RasaKita,%20saya%20ingin%20memesan%20<?= rawurlencode($menu['nama']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn-order">

                                    Pesan

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <p id="emptyMessage" class="empty-message" hidden>
                Menu yang kamu cari tidak ditemukan.
            </p>

        </div>

    </section>


    <!-- TENTANG -->
    <section class="about-section" id="tentang">

        <div class="container about-content">

            <span class="subtitle">TENTANG KAMI</span>

            <h2>Rasa Enak, Pilihan Tepat.</h2>

            <p>
                RasaKita merupakan katalog makanan digital
                yang memudahkan pelanggan menemukan berbagai
                pilihan makanan dan minuman dalam satu tempat.
            </p>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="container">

            <h3>Rasa<span>Kita.</span></h3>

            <p>
                Temukan makanan favoritmu bersama RasaKita.
            </p>

            <small>
                &copy; <?= date("Y") ?> RasaKita. All Rights Reserved.
            </small>

        </div>

    </footer>


    <script src="assets/js/script.js"></script>

</body>
</html>