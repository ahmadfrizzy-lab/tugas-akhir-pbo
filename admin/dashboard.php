<?php
// Dashboard admin: hanya admin yang bisa akses.
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Menu.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/Reservation.php';

Auth::onlyAdmin();

$menus = (new Menu())->getAll();
$categories = (new Category())->getAll();
$reservations = (new Reservation())->getAll();

$pageTitle = 'Admin Dashboard';
$currentPage = 'dashboard';
include __DIR__ . '/../views/header_admin.php';
include __DIR__ . '/../views/sidebar_admin.php';
?>
<main class="app-content">
<div class="page-top"><div><span class="page-label">ADMIN ACCESS</span><h1>Dashboard Admin</h1><p>Admin memiliki akses penuh.</p></div><a class="gold-btn" href="<?= BASE_URL; ?>/admin/menu/create.php">+ Tambah Menu</a></div>
<section class="stats-grid"><div class="stat-card"><small>Total Menu</small><strong><?= count($menus); ?></strong></div><div class="stat-card"><small>Kategori</small><strong><?= count($categories); ?></strong></div><div class="stat-card"><small>Reservasi</small><strong><?= count($reservations); ?></strong></div></section>
<section class="panel"><h2>Hak Akses Admin</h2><p>Admin dapat CRUD menu, CRUD kategori, upload gambar, dan kelola reservasi.</p></section>
</main>
<?php include __DIR__ . '/../views/footer_admin.php'; ?>
