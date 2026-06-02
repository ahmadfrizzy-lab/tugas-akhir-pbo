<?php
// Logout menghapus session lalu kembali ke login.
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Auth.php';

Auth::logout();

header('Location: ' . BASE_URL . '/login.php');
exit;
?>
