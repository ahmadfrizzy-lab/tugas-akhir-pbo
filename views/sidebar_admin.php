<?php
// Sidebar digunakan oleh admin dan kasir.
// Menu sidebar berubah sesuai role user.

$role = $_SESSION['role'] ?? '';
$current = $currentPage ?? '';

$dashUrl = $role === 'admin' ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/cashier/dashboard.php';
$menuUrl = $role === 'admin' ? BASE_URL . '/admin/menu/index.php' : BASE_URL . '/cashier/menu/index.php';
$resUrl = $role === 'admin' ? BASE_URL . '/admin/reservations/index.php' : BASE_URL . '/cashier/reservations/index.php';
?>
<aside class="app-sidebar">
    <div>
        <a class="sidebar-brand" href="<?= $dashUrl; ?>">
            <span class="brand-icon">OS</span>
            <span class="brand-text">OLD SKY</span>
        </a>

        <nav class="sidebar-nav">
            <a class="nav-item <?= $current==='dashboard'?'active':''; ?>" href="<?= $dashUrl; ?>">▣ Dashboard</a>
            <a class="nav-item <?= $current==='menu'?'active':''; ?>" href="<?= $menuUrl; ?>">🍽 Menu</a>
            <a class="nav-item <?= $current==='reservation'?'active':''; ?>" href="<?= $resUrl; ?>">🗓 Reservation</a>

            <?php if($role === 'admin'): ?>
                <a class="nav-item <?= $current==='category'?'active':''; ?>" href="<?= BASE_URL; ?>/admin/categories/index.php">🏷 Category</a>
                <a class="nav-item <?= $current==='cashier'?'active':''; ?>" href="<?= BASE_URL; ?>/admin/cashiers/index.php">👥 Cashier Staff</a>
                <a class="nav-item <?= $current==='review'?'active':''; ?>" href="<?= BASE_URL; ?>/admin/reviews/index.php">⭐ Reviews</a>
                <a class="nav-item <?= $current==='settings'?'active':''; ?>" href="<?= BASE_URL; ?>/admin/settings/index.php">⚙ Restaurant Info</a>
            <?php endif; ?>

            <a class="nav-item" href="<?= BASE_URL; ?>/index.php" target="_blank">↗ Lihat Website</a>
        </nav>
    </div>

    <div class="sidebar-user">
        <small><?= strtoupper($role); ?></small>
        <strong><?= $_SESSION['fullname'] ?? 'User'; ?></strong>
        <a class="logout-btn" href="<?= BASE_URL; ?>/logout.php">Logout</a>
    </div>
</aside>
