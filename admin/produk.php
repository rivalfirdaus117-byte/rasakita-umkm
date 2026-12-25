<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

$query = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - RasaKita</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<aside class="sidebar">
    <h2>RasaKita</h2><hr>
    <a href="dashboard.php">Dashboard</a>
    <a class="active" href="produk.php">Kelola Produk</a>
    <a href="transaksi.php">Data Transaksi</a>
    <a href="logout.php">Logout</a>
</aside>
<main class="content">
    <div class="toolbar">
        <h1>Kelola Produk</h1>
        <a class="btn" href="tambah-produk.php">+ Tambah Produk</a>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($query && $query->num_rows > 0): ?>
            <?php $no = 1; while ($row = $query->fetch_assoc()):
                $gambar = $row["gambar"];
                $src = preg_match('#^https?://#', $gambar) ? $gambar : "../assets/image/" . $gambar;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($row["nama_produk"]) ?>"></td>
                <td><?= htmlspecialchars($row["nama_produk"]) ?></td>
                <td><?= htmlspecialchars($row["kategori"]) ?></td>
                <td>Rp<?= number_format($row["harga"], 0, ',', '.') ?></td>
                <td>
                    <a class="edit" href="edit-produk.php?id=<?= (int)$row["id_produk"] ?>">Edit</a> |
                    <a class="hapus" href="hapus-produk.php?id=<?= (int)$row["id_produk"] ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center">Belum ada produk.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</main>
</body>
</html>
