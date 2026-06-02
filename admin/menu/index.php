<?php
// Daftar menu admin dengan tombol edit dan hapus.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Menu.php';

Auth::onlyAdmin();
$menus = (new Menu())->getAll();

$pageTitle = 'Admin Menu';
$currentPage = 'menu';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content">
<div class="page-top"><div><span class="page-label">CRUD MENU</span><h1>Menu Management</h1><p>Admin dapat tambah, edit, dan hapus menu.</p></div><a class="gold-btn" href="<?= BASE_URL; ?>/admin/menu/create.php">+ Tambah Menu</a></div>
<section class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($menus as $m): ?>
<tr><td><div class="menu-row"><div class="thumb" style="background-image:url('<?= htmlspecialchars($m['image_path']); ?>')"></div><div><strong><?= htmlspecialchars($m['name']); ?></strong><small><?= htmlspecialchars($m['description']); ?></small></div></div></td><td><?= htmlspecialchars($m['category_name']); ?></td><td>Rp <?= number_format($m['price'],0,',','.'); ?></td><td><span class="badge"><?= htmlspecialchars($m['status']); ?></span></td><td><a class="action edit" href="edit.php?id=<?= $m['id']; ?>">Edit</a><a onclick="return confirm('Hapus menu?')" class="action delete" href="delete.php?id=<?= $m['id']; ?>">Hapus</a></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
</main>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
