<?php
// Halaman Review Management.
// Admin dapat melihat, edit, hapus, dan mengatur status review pelanggan.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Review.php';

Auth::onlyAdmin();

$reviews = (new Review())->getAll();

$pageTitle = 'Review Management';
$currentPage = 'review';

include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>

<main class="app-content">
    <div class="page-top">
        <div>
            <span class="page-label">ADMIN ONLY</span>
            <h1>Review Management</h1>
            <p>Kelola review pelanggan yang masuk dari landing page.</p>
        </div>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($reviews as $r): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['customer_name']); ?></strong></td>
                        <td><?= str_repeat('★', (int)$r['rating']); ?></td>
                        <td><?= htmlspecialchars($r['message']); ?></td>
                        <td><span class="badge"><?= htmlspecialchars($r['status']); ?></span></td>
                        <td><?= htmlspecialchars($r['created_at']); ?></td>
                        <td>
                            <a class="action edit" href="edit.php?id=<?= $r['id']; ?>">Edit</a>
                            <a class="action delete" onclick="return confirm('Hapus review ini?')" href="delete.php?id=<?= $r['id']; ?>">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
