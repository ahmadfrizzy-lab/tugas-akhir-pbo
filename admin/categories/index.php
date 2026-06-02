<?php
// Halaman kategori admin.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Category.php';

Auth::onlyAdmin();
$categories = (new Category())->getAll();

$pageTitle='Category Management';
$currentPage='category';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content"><div class="page-top"><div><span class="page-label">ADMIN ONLY</span><h1>Category Management</h1><p>Hanya admin yang dapat mengatur kategori.</p></div><a class="gold-btn" href="create.php">+ Tambah Kategori</a></div>
<section class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($categories as $c): ?><tr><td><?= htmlspecialchars($c['name']); ?></td><td><?= htmlspecialchars($c['description']); ?></td><td><a class="action edit" href="edit.php?id=<?= $c['id']; ?>">Edit</a><a class="action delete" onclick="return confirm('Hapus kategori?')" href="delete.php?id=<?= $c['id']; ?>">Hapus</a></td></tr><?php endforeach; ?>
</tbody></table></div></section></main>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
