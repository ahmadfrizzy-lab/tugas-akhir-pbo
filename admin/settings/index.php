<?php
// Halaman Restaurant Info.
// Admin dapat mengatur jam buka, Instagram, WhatsApp, Google Maps, alamat, email, dan telepon.

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Setting.php';

Auth::onlyAdmin();

$settingModel = new Setting();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Semua input disimpan ke tabel settings.
    $settingModel->updateMany([
        'restaurant_address' => $_POST['restaurant_address'],
        'restaurant_phone' => $_POST['restaurant_phone'],
        'restaurant_email' => $_POST['restaurant_email'],
        'instagram_url' => $_POST['instagram_url'],
        'whatsapp_url' => $_POST['whatsapp_url'],
        'maps_url' => $_POST['maps_url'],
        'maps_embed' => $_POST['maps_embed'],
        'weekday_label' => $_POST['weekday_label'],
        'weekday_hours' => $_POST['weekday_hours'],
        'weekend_label' => $_POST['weekend_label'],
        'weekend_hours' => $_POST['weekend_hours']
    ]);

    $success = 'Informasi restoran berhasil diperbarui.';
}

$settings = $settingModel->getAll();

$pageTitle = 'Restaurant Info';
$currentPage = 'settings';

include __DIR__ . '/../../views/header_admin.php';
include __DIR__ . '/../../views/sidebar_admin.php';
?>

<main class="app-content">
    <div class="page-top">
        <div>
            <span class="page-label">ADMIN ONLY</span>
            <h1>Restaurant Info</h1>
            <p>Atur informasi jam buka, kontak, sosial media, dan Google Maps pada footer website.</p>
        </div>
    </div>

    <?php if($success): ?>
        <section class="panel success-panel"><?= $success; ?></section>
    <?php endif; ?>

    <section class="form-panel">
        <form method="POST" class="admin-form settings-form">

            <div class="form-section-title">
                <h3>Contact Information</h3>
                <p>Informasi ini akan tampil pada bagian footer website.</p>
            </div>

            <label>Alamat Restoran</label>
            <textarea name="restaurant_address" required><?= htmlspecialchars($settings['restaurant_address'] ?? ''); ?></textarea>

            <label>Nomor Telepon / WhatsApp</label>
            <input name="restaurant_phone" value="<?= htmlspecialchars($settings['restaurant_phone'] ?? ''); ?>" required>

            <label>Email Restoran</label>
            <input name="restaurant_email" value="<?= htmlspecialchars($settings['restaurant_email'] ?? ''); ?>" required>

            <div class="form-section-title">
                <h3>Social Media & Map</h3>
                <p>Masukkan link Instagram, WhatsApp, dan Google Maps.</p>
            </div>

            <label>Instagram URL</label>
            <input name="instagram_url" value="<?= htmlspecialchars($settings['instagram_url'] ?? ''); ?>">

            <label>WhatsApp URL</label>
            <input name="whatsapp_url" value="<?= htmlspecialchars($settings['whatsapp_url'] ?? ''); ?>">

            <label>Google Maps URL</label>
            <input name="maps_url" value="<?= htmlspecialchars($settings['maps_url'] ?? ''); ?>">

            <label>Google Maps Embed URL</label>
            <input name="maps_embed" value="<?= htmlspecialchars($settings['maps_embed'] ?? ''); ?>">

            <div class="form-section-title">
                <h3>Opening Hours</h3>
                <p>Atur informasi hari dan jam buka restoran.</p>
            </div>

            <label>Label Hari Kerja</label>
            <input name="weekday_label" value="<?= htmlspecialchars($settings['weekday_label'] ?? ''); ?>">

            <label>Jam Hari Kerja</label>
            <input name="weekday_hours" value="<?= htmlspecialchars($settings['weekday_hours'] ?? ''); ?>">

            <label>Label Akhir Pekan</label>
            <input name="weekend_label" value="<?= htmlspecialchars($settings['weekend_label'] ?? ''); ?>">

            <label>Jam Akhir Pekan</label>
            <input name="weekend_hours" value="<?= htmlspecialchars($settings['weekend_hours'] ?? ''); ?>">

            <div class="form-actions">
                <button class="gold-btn">Simpan Pengaturan</button>
            </div>
        </form>
    </section>
</main>

<?php include __DIR__ . '/../../views/footer_admin.php'; ?>
