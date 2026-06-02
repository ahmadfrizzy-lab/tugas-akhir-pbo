<?php
// Halaman data kasir.
// Admin dapat melihat, menambah, edit, dan hapus akun kasir.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Cashier.php';

Auth::onlyAdmin();

$cashiers = (new Cashier())->getAll();

$pageTitle = 'Cashier Staff';
$currentPage = 'cashier';

include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>

<main class="app-content">
    <div class="page-top">
        <div>
            <span class="page-label">ADMIN ONLY</span>
            <h1>Cashier Staff</h1>
            <p>Kelola akun kasir, mulai dari menambahkan, mengedit, hingga menghapus data kasir.</p>
        </div>

        <a class="gold-btn" href="create.php">+ Tambah Kasir</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Kasir</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($cashiers as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['fullname']); ?></strong></td>
                        <td><?= htmlspecialchars($c['username']); ?></td>
                        <td><span class="badge">Kasir</span></td>
                        <td><?= htmlspecialchars($c['created_at']); ?></td>
                        <td>
                            <a class="action edit" href="edit.php?id=<?= $c['id']; ?>">Edit</a>
                            <a class="action delete" onclick="return confirm('Hapus kasir ini?')" href="delete.php?id=<?= $c['id']; ?>">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
