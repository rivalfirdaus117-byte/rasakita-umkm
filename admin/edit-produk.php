<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
if (!$produk) {
    header("Location: produk.php");
    exit;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_produk"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $gambar = trim($_POST["gambar"] ?? $produk["gambar"]);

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

    $update = $conn->prepare("UPDATE produk SET nama_produk=?, kategori=?, harga=?, deskripsi=?, gambar=? WHERE id_produk=?");
    $update->bind_param("ssissi", $nama, $kategori, $harga, $deskripsi, $gambar, $id);
    if ($update->execute()) {
        header("Location: produk.php");
        exit;
    }
    $pesan = "Gagal memperbarui produk.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Produk</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body><div class="box">
<h1>Edit Produk</h1>
<?php if ($pesan): ?><p class="error"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<label>Nama Produk</label><input type="text" name="nama_produk" value="<?= htmlspecialchars($produk["nama_produk"]) ?>" required>
<label>Kategori</label><select name="kategori" required>
<?php foreach (["Makanan","Minuman","Camilan"] as $kategori): ?>
<option <?= $produk["kategori"] === $kategori ? "selected" : "" ?>><?= $kategori ?></option>
<?php endforeach; ?>
</select>
<label>Harga</label><input type="number" name="harga" min="1" value="<?= (int)$produk["harga"] ?>" required>
<label>Deskripsi</label><textarea name="deskripsi" rows="4"><?= htmlspecialchars($produk["deskripsi"]) ?></textarea>
<label>Gambar saat ini/path baru</label><input type="text" name="gambar" value="<?= htmlspecialchars($produk["gambar"]) ?>">
<input type="file" name="file_gambar" accept="image/*">
<button type="submit">Simpan Perubahan</button><a class="back" href="produk.php">Kembali</a>
</form></div></body></html>
