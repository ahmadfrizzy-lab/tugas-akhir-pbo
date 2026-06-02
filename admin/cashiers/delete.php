<?php
// File delete kasir.
// Hanya admin yang dapat menghapus akun kasir.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Cashier.php';

Auth::onlyAdmin();

(new Cashier())->delete((int)$_GET['id']);

header('Location: index.php');
exit;
?>
