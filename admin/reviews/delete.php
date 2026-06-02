<?php
// File delete review.
// Admin dapat menghapus review pelanggan.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Review.php';

Auth::onlyAdmin();

(new Review())->delete((int)$_GET['id']);

header('Location: index.php');
exit;
?>
