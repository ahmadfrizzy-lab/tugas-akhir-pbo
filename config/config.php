<?php
// File konfigurasi utama project untuk Laragon/XAMPP.
// Simpan folder project di: D:\laragon\www\oldsky-laragon-fixed

define('DB_HOST', 'localhost'); // Host database
define('DB_NAME', 'oldsky_db'); // Nama database
define('DB_USER', 'root'); // Username MySQL Laragon
define('DB_PASS', ''); // Password MySQL Laragon biasanya kosong

// BASE_URL otomatis mengambil nama folder project setelah localhost.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$parts = explode('/', trim($scriptName, '/'));
$baseFolder = isset($parts[0]) ? '/' . $parts[0] : '';
define('BASE_URL', $baseFolder);
?>
