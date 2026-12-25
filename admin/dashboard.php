<?php

session_start();

require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

// Menghitung total produk
$queryProduk = $conn->query(
    "SELECT COUNT(*) AS total FROM produk"
);

$totalProduk = $queryProduk->fetch_assoc()["total"];

// Menghitung total transaksi
$queryTransaksi = $conn->query(
    "SELECT COUNT(*) AS total FROM transaksi"
);

$totalTransaksi = $queryTransaksi->fetch_assoc()["total"];

// Menghitung transaksi menunggu
$queryMenunggu = $conn->query(
    "SELECT COUNT(*) AS total
     FROM transaksi
     WHERE status = 'Menunggu'"
);

$totalMenunggu = $queryMenunggu->fetch_assoc()["total"];

// Menghitung pendapatan dari transaksi selesai
$queryPendapatan = $conn->query(
    "SELECT COALESCE(SUM(total_harga), 0) AS total
     FROM transaksi
     WHERE status = 'Selesai'"
);

$totalPendapatan = $queryPendapatan->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin RasaKita</title>
    <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>

<div class="sidebar">

    <h2>RasaKita</h2>

    <p>Administrator</p>

    <hr>

    <a class="active" href="dashboard.php">Dashboard</a>

    <a href="produk.php">Kelola Produk</a>

    <a href="transaksi.php">Data Transaksi</a>

    <a href="logout.php">Logout</a>

</div>

<div class="content">

    <h1>Dashboard Admin</h1>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION["nama_admin"]) ?>!
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Produk</h3>
            <h2><?= $totalProduk ?></h2>
        </div>

        <div class="card">
            <h3>Total Transaksi</h3>
            <h2><?= $totalTransaksi ?></h2>
        </div>

        <div class="card">
            <h3>Pesanan Menunggu</h3>
            <h2><?= $totalMenunggu ?></h2>
        </div>

        <div class="card">
            <h3>Total Pendapatan</h3>
            <h2>
                Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
            </h2>
        </div>

    </div>

</div>

</body>
</html>