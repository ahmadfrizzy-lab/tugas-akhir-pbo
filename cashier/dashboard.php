<?php
// Dashboard kasir: akses terbatas untuk kasir.
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Menu.php';
require_once __DIR__ . '/../classes/Reservation.php';

Auth::checkLogin();

if ($_SESSION['role'] !== 'kasir') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$menus = (new Menu())->getAll();
$reservations = (new Reservation())->getAll();

$pageTitle = 'Kasir Dashboard';
$currentPage = 'dashboard';
include __DIR__ . '/../views/header_admin.php';
include __DIR__ . '/../views/sidebar_admin.php';
?>
<main class="app-content">
<div class="page-top"><div><span class="page-label">KASIR ACCESS</span><h1>Dashboard Kasir</h1><p>Kasir hanya melihat menu dan konfirmasi reservasi.</p></div></div>
<section class="stats-grid"><div class="stat-card"><small>Total Menu</small><strong><?= count($menus); ?></strong></div><div class="stat-card"><small>Reservasi</small><strong><?= count($reservations); ?></strong></div></section>
<section class="panel"><h2>Batasan Kasir</h2><p>Kasir tidak bisa CRUD menu dan kategori.</p></section>
</main>
<?php include __DIR__ . '/../views/footer_admin.php'; ?>
