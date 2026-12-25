<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit("Not found.");
}

require_once __DIR__ . "/../config/koneksi.php";

$nama = trim(getenv("RASAKITA_ADMIN_NAME") ?: "");
$username = trim(getenv("RASAKITA_ADMIN_USER") ?: "");
$password = getenv("RASAKITA_ADMIN_PASSWORD") ?: "";

if ($nama === "" || $username === "" || strlen($password) < 12) {
    fwrite(STDERR, "Set RASAKITA_ADMIN_NAME, RASAKITA_ADMIN_USER, dan RASAKITA_ADMIN_PASSWORD (minimal 12 karakter).\n");
    exit(1);
}

$cek = $conn->prepare("SELECT id_admin FROM admin WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();

if ($cek->get_result()->num_rows > 0) {
    fwrite(STDERR, "Username admin sudah digunakan.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    "INSERT INTO admin (nama_admin, username, password) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $nama, $username, $hash);
$stmt->execute();

fwrite(STDOUT, "Akun admin berhasil dibuat.\n");
