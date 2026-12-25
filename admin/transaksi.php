<?php

session_start();

require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

$query = $conn->query(
    "SELECT * FROM transaksi ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Transaksi - RasaKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<aside class="sidebar">
    <h2>RasaKita</h2>
    <p>Administrator</p>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="produk.php">Kelola Produk</a>
    <a class="active" href="transaksi.php">Data Transaksi</a>
    <a href="logout.php">Logout</a>
</aside>

<main class="admin-content">
<div class="page-header">
    <h1>Data Transaksi RasaKita</h1>
</div>

<div class="table-wrap">
<table>

    <thead>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Total Harga</th>
            <th>Pembayaran</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($query && $query->num_rows > 0): ?>

        <?php $no = 1; ?>

        <?php while ($row = $query->fetch_assoc()): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <a href="detail-transaksi.php?id=<?= (int)$row["id_transaksi"] ?>">
                        <?= htmlspecialchars($row["kode_transaksi"]) ?>
                    </a>
                </td>

                <td>
                    <?= htmlspecialchars($row["nama_pelanggan"]) ?>
                </td>

                <td>
                    Rp<?= number_format($row["total_harga"], 0, ',', '.') ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["metode_pembayaran"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["status"]) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row["created_at"]) ?>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="7" style="text-align:center">
                Belum ada transaksi.
            </td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>
</div>
</main>

</body>
</html>