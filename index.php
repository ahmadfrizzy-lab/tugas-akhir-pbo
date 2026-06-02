<?php
// Landing page menampilkan menu dan form reservasi.
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Menu.php';
require_once __DIR__ . '/classes/Reservation.php';
require_once __DIR__ . '/classes/Review.php';
require_once __DIR__ . '/classes/Setting.php';

$menus = (new Menu())->getAvailable();
$reviewModel = new Review();
$reviews = $reviewModel->getVisible();
$reservationSuccess = '';
$reviewSuccess = '';
$reservationCheckMessage = '';
$reservationResults = [];
$settings = (new Setting())->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Jika form yang dikirim adalah form reservasi.
    if (($_POST['form_type'] ?? '') === 'reservation') {
        (new Reservation())->create(
            $_POST['customer_name'],
            $_POST['email'],
            $_POST['phone'],
            (int)$_POST['guest_count'],
            $_POST['reservation_date'],
            $_POST['reservation_time'],
            $_POST['message']
        );

        $reservationSuccess = 'Reservasi berhasil dikirim.';
    }

    // Jika form yang dikirim adalah form review.
    if (($_POST['form_type'] ?? '') === 'review') {
        $reviewModel->create(
            $_POST['review_name'],
            (int)$_POST['rating'],
            $_POST['review_message']
        );

        $reviewSuccess = 'Terima kasih, review Anda berhasil dikirim.';
        $reviews = $reviewModel->getVisible();
    }


    // Jika form yang dikirim adalah form cek reservasi.
    if (($_POST['form_type'] ?? '') === 'check_reservation') {
        $keyword = trim($_POST['reservation_keyword']);

        if ($keyword !== '') {
            $reservationResults = (new Reservation())->searchByNameOrPhone($keyword);

            if (count($reservationResults) === 0) {
                $reservationCheckMessage = 'Data reservasi tidak ditemukan. Pastikan nama atau nomor HP sudah benar.';
            } else {
                $reservationCheckMessage = 'Data reservasi ditemukan.';
            }
        }
    }

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OLD SKY Restaurant</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css?v=reservation-check-fixed-2">
</head>
<body>
<header class="site-header"><a class="logo" href="#">OLD SKY</a><nav><a href="#menu">Menu</a><a href="#reservation">Reservation</a><a href="#check-reservation">Cek Reservasi</a><a class="nav-btn" href="<?= BASE_URL; ?>/login.php">Login</a></nav></header>
<section class="hero"><div><span class="eyebrow">Premium Fine Dining</span><h1>OLD SKY</h1><p>Luxury Taste Under The Sky</p><a href="#menu" class="primary-btn">Explore Menu</a></div></section>
<section id="menu" class="section"><div class="section-title"><span>Special Menu</span><h2>Our Signature Dishes</h2></div><div class="menu-grid">
<?php foreach($menus as $m): ?>
<article class="menu-card"><div class="menu-img" style="background-image:url('<?= htmlspecialchars($m['image_path']); ?>')"></div><div class="menu-body">
                <span><?= htmlspecialchars($m['category_name']); ?></span>
                <h3><?= htmlspecialchars($m['name']); ?></h3>
                <p><?= htmlspecialchars($m['description']); ?></p>
                <strong>Rp <?= number_format($m['price'],0,',','.'); ?></strong>
            </div>

            <!-- Informasi kecil yang muncul saat menu di-hover -->
            <div class="menu-floating-info">
                <span>Detail Menu</span>
                <h4><?= htmlspecialchars($m['name']); ?></h4>
                <p>Kategori: <?= htmlspecialchars($m['category_name']); ?></p>
                <p>Harga: Rp <?= number_format($m['price'],0,',','.'); ?></p>
                <small>Klik reservation untuk melakukan pemesanan meja.</small>
            </div>
        </article>
<?php endforeach; ?>
</div></section>
<section id="reservation" class="section"><div class="reservation-card"><div><span class="eyebrow">Reservation</span><h2>Book Your Table</h2></div><form method="POST" class="reservation-form">
<input type="hidden" name="form_type" value="reservation">
<?php if($reservationSuccess): ?><div class="alert success"><?= $reservationSuccess; ?></div><?php endif; ?>
<input name="customer_name" placeholder="Nama" required><input name="email" type="email" placeholder="Email" required><input name="phone" placeholder="No HP"><input name="guest_count" type="number" placeholder="Jumlah tamu" required><input name="reservation_date" type="date" required><input name="reservation_time" type="time" required><textarea name="message" placeholder="Catatan"></textarea><button>Submit Reservation</button></form></div></section>







<!-- Section cek reservasi pelanggan -->
<section id="check-reservation" class="section reservation-check-section-final">
    <div class="reservation-check-box-final">

        <div class="reservation-check-header-final">
            <span>Reservation Status</span>
            <h2>Cek Reservasi Anda</h2>
            <p>
                Masukkan nama atau nomor HP yang digunakan saat reservasi
                untuk memastikan data Anda sudah masuk dan melihat statusnya.
            </p>
        </div>

        <form method="POST" class="reservation-check-form-final">
            <input type="hidden" name="form_type" value="check_reservation">

            <input
                type="text"
                name="reservation_keyword"
                placeholder="Masukkan nama atau nomor HP"
                required>

            <button type="submit">Cek Status Reservasi</button>
        </form>

        <?php if($reservationCheckMessage): ?>
            <div class="reservation-check-alert-final <?= count($reservationResults) > 0 ? 'found' : 'not-found'; ?>">
                <?= $reservationCheckMessage; ?>
            </div>
        <?php endif; ?>

        <?php if(count($reservationResults) > 0): ?>
            <div class="reservation-result-grid-final">
                <?php foreach($reservationResults as $res): ?>
                    <article class="reservation-result-card-final">

                        <div class="reservation-result-item-final">
                            <span>Nama</span>
                            <strong><?= htmlspecialchars($res['customer_name']); ?></strong>
                        </div>

                        <div class="reservation-result-item-final">
                            <span>No HP</span>
                            <strong><?= htmlspecialchars($res['phone']); ?></strong>
                        </div>

                        <div class="reservation-result-item-final">
                            <span>Jumlah Tamu</span>
                            <strong><?= (int)$res['guest_count']; ?> Orang</strong>
                        </div>

                        <div class="reservation-result-item-final">
                            <span>Jadwal</span>
                            <strong><?= htmlspecialchars($res['reservation_date']); ?> - <?= substr($res['reservation_time'],0,5); ?></strong>
                        </div>

                        <div class="reservation-result-item-final">
                            <span>Status</span>
                            <strong class="reservation-status-final <?= strtolower($res['status']); ?>">
                                <?= htmlspecialchars($res['status']); ?>
                            </strong>
                        </div>

                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Section review pelanggan -->
<section id="reviews" class="section review-section-pro">
    <div class="section-title">
        <span>Customer Review</span>
        <h2>What Our Customers Say</h2>
        <p class="review-subtitle">
            Ulasan pelanggan yang pernah menikmati pengalaman makan di OLD SKY Restaurant.
        </p>
    </div>

    <div class="review-container-pro">

        <div class="review-card-grid">
            <?php foreach($reviews as $rv): ?>
                <article class="review-card-pro">
                    <div class="review-head-pro">
                        <div class="review-avatar-pro">
                            <?= strtoupper(substr($rv['customer_name'], 0, 1)); ?>
                        </div>

                        <div>
                            <h3><?= htmlspecialchars($rv['customer_name']); ?></h3>
                            <div class="review-stars-pro">
                                <?= str_repeat('★', (int)$rv['rating']); ?>
                            </div>
                        </div>
                    </div>

                    <p>"<?= htmlspecialchars($rv['message']); ?>"</p>
                </article>
            <?php endforeach; ?>
        </div>

        <form method="POST" class="review-form-pro">
            <input type="hidden" name="form_type" value="review">

            <span>Share Your Experience</span>
            <h3>Berikan Review</h3>
            <p>Bagikan pengalaman Anda setelah menikmati layanan OLD SKY.</p>

            <?php if($reviewSuccess): ?>
                <div class="alert success"><?= $reviewSuccess; ?></div>
            <?php endif; ?>

            <input name="review_name" placeholder="Nama Anda" required>

            <select name="rating" required>
                <option value="5">5 Bintang - Sangat Baik</option>
                <option value="4">4 Bintang - Baik</option>
                <option value="3">3 Bintang - Cukup</option>
                <option value="2">2 Bintang - Kurang</option>
                <option value="1">1 Bintang - Buruk</option>
            </select>

            <textarea name="review_message" placeholder="Tulis review Anda..." required></textarea>

            <button type="submit">Kirim Review</button>
        </form>

    </div>
</section>

<!-- Footer profesional dengan card informasi dan map kecil -->
<footer class="footer-pro">

    <div class="footer-pro-container">

        <div class="footer-main-card">

            <div class="footer-brand-area">
                <span class="footer-label">Luxury Restaurant</span>
                <h2>OLD SKY</h2>
                <p>
                    OLD SKY Restaurant menghadirkan pengalaman makan yang elegant,
                    nyaman, dan premium dengan pilihan menu terbaik untuk pelanggan.
                </p>

                <div class="footer-social">
                    <a href="<?= htmlspecialchars($settings['instagram_url'] ?? '#'); ?>" target="_blank">Instagram</a>
                    <a href="<?= htmlspecialchars($settings['whatsapp_url'] ?? '#'); ?>" target="_blank">WhatsApp</a>
                    <a href="<?= htmlspecialchars($settings['maps_url'] ?? '#'); ?>" target="_blank">Google Maps</a>
                </div>
            </div>

            <div class="footer-info-card">
                <h3>Contact Info</h3>

                <div class="footer-mini-item">
                    <span>📍</span>
                    <p><?= htmlspecialchars($settings['restaurant_address'] ?? 'Jl. Mastrip No. 21, Jember, Jawa Timur'); ?></p>
                </div>

                <div class="footer-mini-item">
                    <span>☎</span>
                    <p><?= htmlspecialchars($settings['restaurant_phone'] ?? '0812-3456-7890'); ?></p>
                </div>

                <div class="footer-mini-item">
                    <span>✉</span>
                    <p><?= htmlspecialchars($settings['restaurant_email'] ?? 'oldskyrestaurant@gmail.com'); ?></p>
                </div>
            </div>

            <div class="footer-info-card">
                <h3>Opening Hours</h3>

                <div class="footer-hours">
                    <p><?= htmlspecialchars($settings['weekday_label'] ?? 'Senin - Jumat'); ?></p>
                    <strong><?= htmlspecialchars($settings['weekday_hours'] ?? '10.00 - 22.00'); ?></strong>
                </div>

                <div class="footer-hours">
                    <p><?= htmlspecialchars($settings['weekend_label'] ?? 'Sabtu - Minggu'); ?></p>
                    <strong><?= htmlspecialchars($settings['weekend_hours'] ?? '09.00 - 23.00'); ?></strong>
                </div>

                <a href="#reservation" class="footer-reservation-btn">
                    Open for Reservation
                </a>
            </div>

            <div class="footer-map-card">
                <h3>Location</h3>

                <iframe
                    src="<?= htmlspecialchars($settings['maps_embed'] ?? 'https://www.google.com/maps?q=Politeknik%20Negeri%20Jember&output=embed'); ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>

                <p>Temukan lokasi OLD SKY Restaurant melalui map di atas.</p>
            </div>

        </div>

        <div class="footer-bottom-pro">
            <p>© 2026 OLD SKY Restaurant. All Rights Reserved.</p>
        </div>

    </div>

</footer>


</body></html>
