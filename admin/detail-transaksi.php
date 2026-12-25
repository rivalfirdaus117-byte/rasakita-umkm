<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $status = $_POST["status"] ?? "";
    $allowed = ["Menunggu", "Diproses", "Selesai", "Dibatalkan"];
    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE transaksi SET status=? WHERE id_transaksi=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();
if (!$transaksi) {
    header("Location: transaksi.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - RasaKita</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="box">
    <p><a href="transaksi.php">← Kembali ke Data Transaksi</a></p>
    <h1>Detail Transaksi</h1>
    <table class="detail-table">
        <tr><th>Kode</th><td><?= htmlspecialchars($transaksi["kode_transaksi"]) ?></td></tr>
        <tr><th>Pelanggan</th><td><?= htmlspecialchars($transaksi["nama_pelanggan"]) ?></td></tr>
        <tr><th>No. WhatsApp</th><td><?= htmlspecialchars($transaksi["no_whatsapp"]) ?></td></tr>
        <tr><th>Alamat</th><td><?= htmlspecialchars($transaksi["alamat"]) ?></td></tr>
        <tr><th>Metode Pembayaran</th><td><?= htmlspecialchars($transaksi["metode_pembayaran"]) ?></td></tr>
        <tr><th>Total</th><td>Rp<?= number_format($transaksi["total_harga"], 0, ',', '.') ?></td></tr>
        <tr><th>Tanggal</th><td><?= htmlspecialchars($transaksi["created_at"]) ?></td></tr>
    </table>
    <form method="post" style="margin-top:20px">
        <label><strong>Status:</strong></label>
        <select name="status">
            <?php foreach (["Menunggu","Diproses","Selesai","Dibatalkan"] as $status): ?>
                <option <?= $transaksi["status"] === $status ? "selected" : "" ?>><?= $status ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Perbarui Status</button>
    </form>
</div>
</body>
</html>
