<?php
// Tambah menu dengan pilihan gambar upload atau URL.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Menu.php';
require_once __DIR__ . '/../../classes/Category.php';

Auth::onlyAdmin();
$categories = (new Category())->getAll();

function handleImageUpload(): array {
    // Jika memilih upload dari perangkat.
    if ($_POST['image_source'] === 'upload' && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/../../assets/uploads/' . $filename);
        return ['upload', BASE_URL . '/assets/uploads/' . $filename];
    }
    // Jika memilih URL gambar.
    return ['url', trim($_POST['image_url'])];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$source, $path] = handleImageUpload();
    (new Menu())->create((int)$_POST['category_id'], $_POST['name'], (int)$_POST['price'], $_POST['description'], $source, $path, $_POST['status']);
    header('Location: ' . BASE_URL . '/admin/menu/index.php');
    exit;
}

$pageTitle = 'Tambah Menu';
$currentPage = 'menu';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content"><div class="page-top"><div><span class="page-label">ADMIN ONLY</span><h1>Tambah Menu</h1><p>Pilih gambar melalui upload perangkat atau URL.</p></div></div>
<section class="form-panel"><form method="POST" enctype="multipart/form-data" class="admin-form">
<label>Nama Menu</label><input name="name" required>
<label>Kategori</label><select name="category_id"><?php foreach($categories as $c): ?><option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['name']); ?></option><?php endforeach; ?></select>
<label>Harga</label><input type="number" name="price" required>
<label>Deskripsi</label><textarea name="description"></textarea>
<label>Sumber Gambar</label><select name="image_source" id="imageSource" onchange="toggleImageInput()"><option value="upload">Upload dari perangkat</option><option value="url">Melalui URL</option></select>
<div id="uploadInput"><label>Upload Foto</label><input type="file" name="image_file" accept="image/*"></div>
<div id="urlInput" style="display:none"><label>URL Gambar</label><input name="image_url" placeholder="https://..."></div>
<label>Status</label><select name="status"><option>Available</option><option>Unavailable</option></select>
<div class="form-actions"><button class="gold-btn">Simpan</button><a class="secondary-btn" href="index.php">Batal</a></div>
</form></section></main>
<script>
function toggleImageInput(){const s=document.getElementById('imageSource').value;document.getElementById('uploadInput').style.display=s==='upload'?'block':'none';document.getElementById('urlInput').style.display=s==='url'?'block':'none';}
</script>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
