<?php
// Halaman Edit Review.
// Admin dapat mengubah nama, rating, isi review, dan status tampil review.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Review.php';

Auth::onlyAdmin();

$reviewModel = new Review();
$id = (int)($_GET['id'] ?? 0);
$review = $reviewModel->getById($id);

if (!$review) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reviewModel->update(
        $id,
        $_POST['customer_name'],
        (int)$_POST['rating'],
        $_POST['message'],
        $_POST['status']
    );

    header('Location: index.php');
    exit;
}

$pageTitle = 'Edit Review';
$currentPage = 'review';

include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>

<main class="app-content">
    <div class="page-top">
        <div>
            <span class="page-label">ADMIN ONLY</span>
            <h1>Edit Review</h1>
            <p>Ubah atau sembunyikan review pelanggan.</p>
        </div>
    </div>

    <section class="form-panel">
        <form method="POST" class="admin-form">
            <label>Nama Pelanggan</label>
            <input name="customer_name" value="<?= htmlspecialchars($review['customer_name']); ?>" required>

            <label>Rating</label>
            <select name="rating">
                <?php for($i=1; $i<=5; $i++): ?>
                    <option value="<?= $i; ?>" <?= (int)$review['rating']===$i?'selected':''; ?>>
                        <?= $i; ?> Bintang
                    </option>
                <?php endfor; ?>
            </select>

            <label>Isi Review</label>
            <textarea name="message" required><?= htmlspecialchars($review['message']); ?></textarea>

            <label>Status</label>
            <select name="status">
                <option <?= $review['status']==='Show'?'selected':''; ?>>Show</option>
                <option <?= $review['status']==='Hide'?'selected':''; ?>>Hide</option>
            </select>

            <div class="form-actions">
                <button class="gold-btn">Update Review</button>
                <a class="secondary-btn" href="index.php">Batal</a>
            </div>
        </form>
    </section>
</main>

<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
