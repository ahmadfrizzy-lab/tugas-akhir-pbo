<?php
// currentPage dipakai untuk memberi class active pada sidebar.
$current = $currentPage ?? '';
?>
<aside class="sidebar">
<div>
<a href="<?= BASE_URL; ?>/admin/dashboard.php" class="brand"><span class="brand-mark">OS</span><span>OLD SKY</span></a>
<nav class="sidebar-menu">
<a class="<?= $current === 'dashboard' ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/admin/dashboard.php"><span>▣</span> Dashboard</a>
<a class="<?= $current === 'menu' ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/admin/menu/index.php"><span>🍽</span> Menu</a>
<a class="<?= $current === 'reservation' ? 'active' : ''; ?>" href="<?= BASE_URL; ?>/admin/reservations/index.php"><span>🗓</span> Reservation</a>
<a href="<?= BASE_URL; ?>/index.php" target="_blank"><span>↗</span> Lihat Website</a>
</nav>
</div>
<div class="sidebar-footer"><p>Login sebagai</p><strong><?= $_SESSION['admin_name'] ?? 'Admin'; ?></strong><a class="logout" href="<?= BASE_URL; ?>/logout.php">Logout</a></div>
</aside>
