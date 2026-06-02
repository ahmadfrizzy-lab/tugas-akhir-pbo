<?php
// Halaman reservasi. Admin dan kasir bisa confirm.
// Hapus hanya muncul untuk admin.
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Reservation.php';

Auth::checkLogin();
$model = new Reservation();

if (isset($_GET['id'], $_GET['status'])) {
    $model->updateStatus((int)$_GET['id'], $_GET['status']);
    header('Location: index.php');
    exit;
}

if (isset($_GET['delete'])) {
    if ($_SESSION['role'] === 'admin') {
        $model->delete((int)$_GET['delete']);
    }
    header('Location: index.php');
    exit;
}

$reservations = $model->getAll();
$pageTitle='Reservation';
$currentPage='reservation';
include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>
<main class="app-content"><div class="page-top"><div><span class="page-label">RESERVATION</span><h1>Data Reservasi</h1><p>Admin dan kasir dapat mengonfirmasi reservasi.</p></div></div>
<section class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>Nama</th><th>Kontak</th><th>Tamu</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($reservations as $r): ?>
<tr><td><?= htmlspecialchars($r['customer_name']); ?></td><td><?= htmlspecialchars($r['email']); ?><br><small><?= htmlspecialchars($r['phone']); ?></small></td><td><?= $r['guest_count']; ?></td><td><?= $r['reservation_date']; ?> <?= substr($r['reservation_time'],0,5); ?></td><td><span class="badge"><?= $r['status']; ?></span></td><td><a class="action edit" href="?id=<?= $r['id']; ?>&status=Confirmed">Confirm</a><?php if($_SESSION['role']==='admin'): ?><a class="action delete" href="?delete=<?= $r['id']; ?>" onclick="return confirm('Hapus reservasi?')">Hapus</a><?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></section></main>
<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
