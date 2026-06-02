<?php
// Menghapus menu. Hanya admin.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Menu.php';

Auth::onlyAdmin();
(new Menu())->delete((int)$_GET['id']);

header('Location: index.php');
exit;
?>
