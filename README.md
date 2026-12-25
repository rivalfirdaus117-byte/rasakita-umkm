# RasaKita

Katalog makanan dan panel admin berbasis PHP dan MySQL.

## Konfigurasi lokal

Salin `config/local.php.example` menjadi `config/local.php`, lalu sesuaikan nilai database. File konfigurasi lokal tidak akan diunggah ke Git.

## Membuat akun admin

Buat akun admin lewat CLI agar password tidak disimpan di source code. Atur variabel lingkungan `RASAKITA_ADMIN_NAME`, `RASAKITA_ADMIN_USER`, dan `RASAKITA_ADMIN_PASSWORD` (minimal 12 karakter), lalu jalankan:

```powershell
php admin\buat-akun.php
```
