<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_produk"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $gambar = trim($_POST["gambar"] ?? "");

    if ($nama === "" || $kategori === "" || $harga <= 0) {
        $pesan = "Nama, kategori, dan harga wajib diisi.";
    } elseif ($gambar === "" && empty($_FILES["file_gambar"]["name"])) {
        $pesan = "Gambar produk wajib diisi.";
    } else {
        if (!empty($_FILES["file_gambar"]["name"])) {
            $folder = "../assets/image/";
            if ($kategori === "Makanan") $folder .= "makanan/";
            elseif ($kategori === "Minuman") $folder .= "minuman/";
            else $folder .= "cemilan/";

            $namaFile = time() . "-" . preg_replace('/[^a-zA-Z0-9._-]/', '-', basename($_FILES["file_gambar"]["name"]));
            if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $folder . $namaFile)) {
                $gambar = ($kategori === "Makanan" ? "makanan/" : ($kategori === "Minuman" ? "minuman/" : "cemilan/")) . $namaFile;
            }
        }

        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, kategori, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $nama, $kategori, $harga, $deskripsi, $gambar);
        if ($stmt->execute()) {
            header("Location: produk.php");
            exit;
        }
        $pesan = "Gagal menyimpan produk.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - RasaKita</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="box">
    <h1>Tambah Produk</h1>
    <?php if ($pesan): ?><p class="error"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Nama Produk</label><input type="text" name="nama_produk" required>
        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            <option>Makanan</option><option>Minuman</option><option>Camilan</option>
        </select>
        <label>Harga</label><input type="number" name="harga" min="1" required>
        <label>Deskripsi</label><textarea name="deskripsi" rows="4"></textarea>
        <label>Nama/path gambar atau unggah file</label>
        <input type="text" name="gambar" placeholder="contoh: makanan/nasi-goreng.jpg">
        <input type="file" name="file_gambar" accept="image/*">
        <button type="submit">Simpan Produk</button>
        <a class="back" href="produk.php">Kembali</a>
    </form>
</div>
</body>
</html>
