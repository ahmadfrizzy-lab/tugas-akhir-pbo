<?php
// Halaman tambah kasir.
// Fitur ini hanya dapat digunakan oleh admin.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Cashier.php';

Auth::onlyAdmin();

$cashierModel = new Cashier();
$id = (int)($_GET['id'] ?? 0);
$cashier = ['username'=>'','fullname'=>''];

if ('create' === 'edit') {
    $cashier = $cashierModel->getById($id);
    if (!$cashier) {
        header('Location: index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ('create' === 'edit') {
        $cashierModel->update($id, $_POST['username'], $_POST['fullname'], $_POST['password']);
    } else {
        $cashierModel->create($_POST['username'], $_POST['fullname'], $_POST['password']);
    }

    header('Location: index.php');
    exit;
}

$pageTitle = 'Tambah Kasir';
$currentPage = 'cashier';

include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>

<main class="app-content">
    <div class="page-top">
        <div>
            <span class="page-label">ADMIN ONLY</span>
            <h1>Tambah Kasir</h1>
            <p>Admin dapat mengatur akun kasir yang digunakan untuk login.</p>
        </div>
    </div>

    <section class="form-panel">
        <form method="POST" class="admin-form">
            <label>Nama Lengkap Kasir</label>
            <input name="fullname" value="<?= htmlspecialchars($cashier['fullname']); ?>" required>

            <label>Username Kasir</label>
            <input name="username" value="<?= htmlspecialchars($cashier['username']); ?>" required>

            <label>Password <?= 'create' === 'edit' ? '(kosongkan jika tidak diganti)' : ''; ?></label>
            <input type="password" name="password" <?= 'create' === 'create' ? 'required' : ''; ?>>

            <div class="form-actions">
                <button class="gold-btn">Simpan</button>
                <a class="secondary-btn" href="index.php">Batal</a>
            </div>
        </form>
    </section>
</main>

<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
