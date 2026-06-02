<?php
// Halaman tambah kategori. Hanya admin.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Category.php';

Auth::onlyAdmin();
$model = new Category();
$id = (int)($_GET['id'] ?? 0);
$category = ['name'=>'','description'=>''];

if ('create' === 'edit') {
    $category = $model->getById($id);
    if (!$category) { header('Location: index.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ('create' === 'edit') {
        $model->update($id, $_POST['name'], $_POST['description']);
    } else {
        $model->create($_POST['name'], $_POST['description']);
    }
    header('Location: index.php');
    exit;
}

$pageTitle='Tambah Kategori';
$currentPage='category';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content"><div class="page-top"><div><span class="page-label">ADMIN ONLY</span><h1>Tambah Kategori</h1></div></div>
<section class="form-panel"><form method="POST" class="admin-form">
<label>Nama Kategori</label><input name="name" value="<?= htmlspecialchars($category['name']); ?>" required>
<label>Deskripsi</label><textarea name="description"><?= htmlspecialchars($category['description']); ?></textarea>
<div class="form-actions"><button class="gold-btn">Simpan</button><a class="secondary-btn" href="index.php">Batal</a></div>
</form></section></main>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
