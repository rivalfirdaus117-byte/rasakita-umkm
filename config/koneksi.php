<?php

$localConfigPath = __DIR__ . "/local.php";
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];

if (!is_array($localConfig)) {
    throw new RuntimeException("Konfigurasi lokal database harus berupa array.");
}

$host = $localConfig["host"] ?? (getenv("RASAKITA_DB_HOST") ?: "localhost");
$dbname = $localConfig["dbname"] ?? (getenv("RASAKITA_DB_NAME") ?: "db_rasakita");
$username = $localConfig["username"] ?? (getenv("RASAKITA_DB_USER") ?: "root");
$password = $localConfig["password"] ?? (getenv("RASAKITA_DB_PASSWORD") ?: "");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}