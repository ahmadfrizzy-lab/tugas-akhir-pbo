<?php
// Edit menu dan mengganti gambar.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Menu.php';
require_once __DIR__ . '/../../classes/Category.php';

Auth::onlyAdmin();
$menuModel = new Menu();
$id = (int)($_GET['id'] ?? 0);
$menu = $menuModel->getById($id);
$categories = (new Category())->getAll();

if (!$menu) { header('Location: index.php'); exit; }

function handleImageUpdate($oldPath, $oldSource): array {
    // Jika upload gambar baru.
    if ($_POST['image_source'] === 'upload' && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/../../assets/uploads/' . $filename);
        return ['upload', BASE_URL . '/assets/uploads/' . $filename];
    }
    // Jika mengganti menggunakan URL.
    if ($_POST['image_source'] === 'url' && trim($_POST['image_url']) !== '') {
        return ['url', trim($_POST['image_url'])];
    }
    // Jika tidak mengganti gambar.
    return [$oldSource, $oldPath];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$source, $path] = handleImageUpdate($menu['image_path'], $menu['image_source']);
    $menuModel->update($id,(int)$_POST['category_id'],$_POST['name'],(int)$_POST['price'],$_POST['description'],$source,$path,$_POST['status']);
    header('Location: index.php');
    exit;
}

$pageTitle = 'Edit Menu';
$currentPage = 'menu';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content"><div class="page-top"><div><span class="page-label">ADMIN ONLY</span><h1>Edit Menu</h1><p>Admin dapat mengganti data dan gambar menu.</p></div></div>
<section class="form-panel"><form method="POST" enctype="multipart/form-data" class="admin-form">
<label>Nama Menu</label><input name="name" value="<?= htmlspecialchars($menu['name']); ?>" required>
<label>Kategori</label><select name="category_id"><?php foreach($categories as $c): ?><option value="<?= $c['id']; ?>" <?= $menu['category_id']==$c['id']?'selected':''; ?>><?= htmlspecialchars($c['name']); ?></option><?php endforeach; ?></select>
<label>Harga</label><input type="number" name="price" value="<?= $menu['price']; ?>" required>
<label>Deskripsi</label><textarea name="description"><?= htmlspecialchars($menu['description']); ?></textarea>
<label>Gambar Saat Ini</label><img class="preview-img" src="<?= htmlspecialchars($menu['image_path']); ?>">
<label>Sumber Gambar Baru</label><select name="image_source" id="imageSource" onchange="toggleImageInput()"><option value="keep">Tetap gunakan gambar lama</option><option value="upload">Upload dari perangkat</option><option value="url">Melalui URL</option></select>
<div id="uploadInput" style="display:none"><label>Upload Foto Baru</label><input type="file" name="image_file" accept="image/*"></div>
<div id="urlInput" style="display:none"><label>URL Gambar Baru</label><input name="image_url" placeholder="https://..."></div>
<label>Status</label><select name="status"><option <?= $menu['status']=='Available'?'selected':''; ?>>Available</option><option <?= $menu['status']=='Unavailable'?'selected':''; ?>>Unavailable</option></select>
<div class="form-actions"><button class="gold-btn">Update</button><a class="secondary-btn" href="index.php">Batal</a></div>
</form></section></main>
<script>
function toggleImageInput(){const s=document.getElementById('imageSource').value;document.getElementById('uploadInput').style.display=s==='upload'?'block':'none';document.getElementById('urlInput').style.display=s==='url'?'block':'none';}
</script>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
