<?php
// Menghapus kategori. Hanya admin.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Category.php';

Auth::onlyAdmin();
(new Category())->delete((int)$_GET['id']);

header('Location: index.php');
exit;
?>
